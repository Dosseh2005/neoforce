<?php

namespace App\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

#[Signature('exercises:fetch-wger {--limit=100} {--output=database/data/exercises.json}')]
#[Description("Télécharge les exercices de wger.de dans un fichier JSON versionné")]
class FetchWgerExercises extends Command
{
    private const API = 'https://wger.de/api/v2';

    private const FRENCH = 12;

    private const ENGLISH = 2;

    private const MUSCLES = [
        1 => 'biceps',
        2 => 'shoulders',
        4 => 'chest',
        5 => 'triceps',
        6 => 'abs',
        7 => 'calves',
        8 => 'glutes',
        9 => 'traps',
        10 => 'quadriceps',
        11 => 'hamstrings',
        12 => 'back',
        13 => 'biceps',
        14 => 'abs',
        15 => 'calves',
    ];

    private const EQUIPMENT = [
        1 => 'barbell',
        2 => 'barbell',
        3 => 'dumbbells',
        6 => 'pull_up_bar',
        7 => 'bodyweight',
        8 => 'bench',
        9 => 'bench',
        10 => 'kettlebell',
        11 => 'resistance_bands',
        12 => 'cable_machine',
    ];

    private const NAME_KEYWORDS = [
        'machines' => ['machine', 'presse à cuisses', 'leg press', 'leg curl', 'leg extension', 'smith', 't-bar', 'butterfly', 'pec deck', 'tirage vertical', 'pulldown', 'rowing assis', 'seated row'],
        'barbell' => ['soulevé de terre', 'deadlift', 'push press'],
    ];

    private const ZONES = [
        'chest' => ['shoulders'],
        'shoulders' => ['shoulders'],
        'triceps' => ['elbows'],
        'biceps' => ['elbows'],
        'back' => ['shoulders', 'upper_back'],
        'traps' => ['neck', 'upper_back'],
        'abs' => ['lower_back'],
        'quadriceps' => ['knees'],
        'hamstrings' => ['hips', 'lower_back'],
        'glutes' => ['hips'],
        'calves' => ['ankles'],
    ];

    public function handle(): int
    {
        $limit = (int) $this->option('limit');
        $licenses = $this->licenses();
        $candidates = [];
        $url = self::API.'/exerciseinfo/?limit=100';

        while ($url) {
            $this->info("Lecture de {$url}");
            $page = Http::timeout(60)->retry(3, 2000)->get($url)->throw()->json();

            foreach ($page['results'] as $raw) {
                $exercise = $this->convert($raw, $licenses);

                if ($exercise) {
                    $candidates[] = $exercise;
                }
            }

            $url = $page['next'];
        }

        usort($candidates, fn ($a, $b) => [$b['language'] === 'fr', $a['source_id']] <=> [$a['language'] === 'fr', $b['source_id']]);

        $selected = $this->uniqueSlugs(array_slice($candidates, 0, $limit));

        $path = base_path($this->option('output'));
        @mkdir(dirname($path), 0755, true);
        file_put_contents($path, json_encode($selected, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)."\n");

        $french = count(array_filter($selected, fn ($e) => $e['language'] === 'fr'));
        $this->info(count($selected)." exercices enregistrés dans {$this->option('output')} ({$french} en français).");

        return self::SUCCESS;
    }

    private function licenses(): array
    {
        $results = Http::timeout(60)->retry(3, 2000)->get(self::API.'/license/?limit=50')->throw()->json('results');

        return collect($results)->mapWithKeys(fn ($l) => [$l['id'] => $l['short_name']])->all();
    }

    private function convert(array $raw, array $licenses): ?array
    {
        $translation = $this->translation($raw['translations'] ?? []);
        $image = collect($raw['images'] ?? [])->sortByDesc('is_main')->first();
        $primary = $this->mapMuscles($raw['muscles'] ?? []);

        if (! $translation || ! $image || $primary === []) {
            return null;
        }

        $secondary = array_values(array_diff($this->mapMuscles($raw['muscles_secondary'] ?? []), $primary));
        $equipment = array_values(array_unique(array_filter(array_map(
            fn ($e) => self::EQUIPMENT[$e['id']] ?? null,
            $raw['equipment'] ?? [],
        ))));
        $equipment = $this->detectFromName($equipment, $raw['translations'] ?? []);

        [$description, $steps] = $this->splitDescription($translation['description'] ?? '');

        return [
            'source' => 'wger',
            'source_id' => $raw['id'],
            'language' => $translation['language'] === self::FRENCH ? 'fr' : 'en',
            'slug' => Str::slug($translation['name']),
            'name' => trim($translation['name']),
            'difficulty' => $this->difficulty($equipment),
            'description' => $description,
            'steps' => $steps,
            'tips' => null,
            'common_mistakes' => null,
            'image_url' => $image['image'],
            'image_author' => ($image['license_author'] ?? '') ?: (($raw['license_author'] ?? '') ?: 'wger.de'),
            'image_license' => $licenses[$image['license']] ?? 'CC-BY-SA 4',
            'muscles' => ['primary' => $primary, 'secondary' => $secondary],
            'equipment' => $equipment,
            'body_zones' => $this->zones($primary, $equipment),
        ];
    }

    private function translation(array $translations): ?array
    {
        $byLanguage = collect($translations)->keyBy('language');

        return $byLanguage->get(self::FRENCH) ?? $byLanguage->get(self::ENGLISH);
    }

    private function detectFromName(array $equipment, array $translations): array
    {
        if (array_diff($equipment, ['bodyweight']) !== []) {
            return $equipment;
        }

        $names = Str::lower(collect($translations)
            ->whereIn('language', [self::FRENCH, self::ENGLISH])
            ->pluck('name')
            ->implode(' | '));

        foreach (self::NAME_KEYWORDS as $slug => $keywords) {
            if (Str::contains($names, $keywords)) {
                return [$slug];
            }
        }

        return ['bodyweight'];
    }

    private function mapMuscles(array $muscles): array
    {
        return array_values(array_unique(array_filter(array_map(
            fn ($m) => self::MUSCLES[$m['id']] ?? null,
            $muscles,
        ))));
    }

    private function splitDescription(string $html): array
    {
        preg_match_all('/<li>(.*?)<\/li>/s', $html, $matches);
        $steps = array_values(array_filter(array_map(fn ($s) => $this->text($s), $matches[1])));

        $rest = $this->text(preg_replace('/<(ol|ul)>.*?<\/\1>/s', '', $html));

        return [$rest ?: null, $steps ?: null];
    }

    private function text(string $html): string
    {
        $text = html_entity_decode(strip_tags($html), ENT_QUOTES | ENT_HTML5, 'UTF-8');

        return trim(preg_replace('/\s+/u', ' ', $text));
    }

    private function difficulty(array $equipment): string
    {
        return array_intersect($equipment, ['barbell', 'pull_up_bar']) ? 'intermediate' : 'beginner';
    }

    private function zones(array $primary, array $equipment): array
    {
        $zones = [];

        foreach ($primary as $muscle) {
            $zones = array_merge($zones, self::ZONES[$muscle] ?? []);
        }

        if (in_array('barbell', $equipment, true) && array_intersect($primary, ['quadriceps', 'hamstrings', 'glutes'])) {
            $zones[] = 'lower_back';
        }

        return array_values(array_unique($zones));
    }

    private function uniqueSlugs(array $exercises): array
    {
        $seen = [];

        foreach ($exercises as &$exercise) {
            if (isset($seen[$exercise['slug']]) || $exercise['slug'] === '') {
                $exercise['slug'] = trim($exercise['slug'].'-'.$exercise['source_id'], '-');
            }

            $seen[$exercise['slug']] = true;
        }

        return $exercises;
    }
}
