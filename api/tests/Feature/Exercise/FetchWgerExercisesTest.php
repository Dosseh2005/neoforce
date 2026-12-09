<?php

namespace Tests\Feature\Exercise;

use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class FetchWgerExercisesTest extends TestCase
{
    private string $output = 'storage/framework/testing/exercises-test.json';

    protected function tearDown(): void
    {
        @unlink(base_path($this->output));

        parent::tearDown();
    }

    private function wgerExercise(int $id, array $changes = []): array
    {
        return array_merge([
            'id' => $id,
            'license_author' => 'auteur-exercice',
            'muscles' => [['id' => 4]],
            'muscles_secondary' => [['id' => 5], ['id' => 4]],
            'equipment' => [['id' => 1], ['id' => 8]],
            'images' => [['image' => "https://wger.de/media/{$id}.png", 'is_main' => true, 'license' => 2, 'license_author' => 'photographe']],
            'translations' => [
                ['language' => 2, 'name' => 'Bench press', 'description' => '<p>Classic.</p>'],
                ['language' => 12, 'name' => 'Développé couché', 'description' => '<p>Le classique.</p><ol><li>Allongez-vous</li><li>Poussez&nbsp;la barre</li></ol>'],
            ],
        ], $changes);
    }

    private function fakeWger(array $exercises): void
    {
        Http::fake([
            'wger.de/api/v2/license/*' => Http::response(['results' => [['id' => 2, 'short_name' => 'CC-BY-SA 4']]]),
            'wger.de/api/v2/exerciseinfo/*' => Http::response(['next' => null, 'results' => $exercises]),
        ]);
    }

    private function run_and_read(): array
    {
        $this->artisan('exercises:fetch-wger', ['--output' => $this->output])->assertSuccessful();

        return json_decode(file_get_contents(base_path($this->output)), true);
    }

    public function test_un_exercice_wger_est_converti_au_format_neoforce(): void
    {
        $this->fakeWger([$this->wgerExercise(73)]);

        $exercise = $this->run_and_read()[0];

        $this->assertSame('Développé couché', $exercise['name']);
        $this->assertSame('developpe-couche', $exercise['slug']);
        $this->assertSame('fr', $exercise['language']);
        $this->assertSame('Le classique.', $exercise['description']);
        $this->assertSame(['Allongez-vous', 'Poussez la barre'], $exercise['steps']);
        $this->assertSame(['primary' => ['chest'], 'secondary' => ['triceps']], $exercise['muscles']);
        $this->assertSame(['barbell', 'bench'], $exercise['equipment']);
        $this->assertSame('intermediate', $exercise['difficulty']);
        $this->assertSame(['shoulders'], $exercise['body_zones']);
        $this->assertSame('photographe', $exercise['image_author']);
        $this->assertSame('CC-BY-SA 4', $exercise['image_license']);
    }

    public function test_les_exercices_sans_image_ou_sans_muscle_sont_ignores(): void
    {
        $this->fakeWger([
            $this->wgerExercise(1, ['images' => []]),
            $this->wgerExercise(2, ['muscles' => [['id' => 3]]]),
            $this->wgerExercise(3),
        ]);

        $this->assertSame([3], array_column($this->run_and_read(), 'source_id'));
    }

    public function test_une_machine_est_detectee_par_son_nom(): void
    {
        $this->fakeWger([$this->wgerExercise(371, [
            'muscles' => [['id' => 10]],
            'equipment' => [],
            'translations' => [['language' => 12, 'name' => 'Presse à cuisses', 'description' => '']],
        ])]);

        $exercise = $this->run_and_read()[0];

        $this->assertSame(['machines'], $exercise['equipment']);
        $this->assertSame('beginner', $exercise['difficulty']);
        $this->assertSame(['knees'], $exercise['body_zones']);
    }
}
