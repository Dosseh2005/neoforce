<?php

namespace Tests\Feature\Exercise;

use App\Enums\Level;
use App\Models\Equipment;
use App\Models\Exercise;
use App\Models\Muscle;
use App\Models\User;
use Database\Seeders\BodyZoneSeeder;
use Database\Seeders\EquipmentSeeder;
use Database\Seeders\MuscleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class ExerciseApiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed([MuscleSeeder::class, EquipmentSeeder::class, BodyZoneSeeder::class]);
        Sanctum::actingAs(User::factory()->create());
    }

    private function exercise(string $name, string $slug, array $primary, array $equipment, Level $level = Level::Beginner, array $secondary = []): Exercise
    {
        $exercise = Exercise::factory()->create([
            'name' => $name,
            'slug' => $slug,
            'difficulty' => $level,
            'image_url' => "https://wger.de/media/{$slug}.png",
            'image_author' => 'Everkinetic',
            'image_license' => 'CC-BY-SA 3',
        ]);

        $links = [];
        foreach ($primary as $muscle) {
            $links[Muscle::where('slug', $muscle)->value('id')] = ['is_primary' => true];
        }
        foreach ($secondary as $muscle) {
            $links[Muscle::where('slug', $muscle)->value('id')] = ['is_primary' => false];
        }
        $exercise->muscles()->attach($links);
        $exercise->equipment()->attach(Equipment::whereIn('slug', $equipment)->pluck('id'));

        return $exercise;
    }

    private function catalogue(): void
    {
        $this->exercise('Développé couché', 'developpe-couche', ['chest'], ['barbell', 'bench'], Level::Intermediate, ['triceps']);
        $this->exercise('Pompes', 'pompes', ['chest'], ['bodyweight'], Level::Beginner, ['triceps']);
        $this->exercise('Curl biceps avec haltères', 'curl-biceps-avec-halteres', ['biceps'], ['dumbbells']);
        $this->exercise('Dips', 'dips', ['triceps'], ['bodyweight'], Level::Intermediate, ['chest']);
    }

    private function slugs($response): array
    {
        return array_column($response->json('data'), 'slug');
    }

    public function test_la_liste_des_muscles_pour_les_filtres(): void
    {
        $this->getJson('/api/v1/muscles')
            ->assertOk()
            ->assertJsonCount(count(MuscleSeeder::MUSCLES), 'data')
            ->assertJsonPath('data.0', ['slug' => 'chest', 'name' => 'Pectoraux']);
    }

    public function test_la_liste_est_triee_par_nom_et_paginee(): void
    {
        $this->catalogue();

        $response = $this->getJson('/api/v1/exercises?per_page=2')
            ->assertOk()
            ->assertJsonPath('meta.total', 4)
            ->assertJsonPath('meta.last_page', 2)
            ->assertJsonStructure(['data' => [['slug', 'name', 'difficulty', 'image' => ['url', 'author', 'license'], 'primary_muscles', 'equipment']], 'links', 'meta']);

        $this->assertCount(2, $response->json('data'));
        $this->assertSame('curl-biceps-avec-halteres', $response->json('data.0.slug'));
    }

    public function test_la_liste_ne_contient_pas_le_detail(): void
    {
        $this->catalogue();

        $this->getJson('/api/v1/exercises')->assertJsonMissingPath('data.0.steps');
    }

    public function test_recherche_sans_tenir_compte_des_majuscules_ni_des_accents(): void
    {
        $this->catalogue();

        $this->assertSame(['developpe-couche'], $this->slugs($this->getJson('/api/v1/exercises?search=DÉVELOPPÉ')));
        $this->assertSame(['developpe-couche'], $this->slugs($this->getJson('/api/v1/exercises?search=developpe')));
        $this->assertSame(['curl-biceps-avec-halteres'], $this->slugs($this->getJson('/api/v1/exercises?search=haltere')));
    }

    public function test_filtre_par_muscle_principal(): void
    {
        $this->catalogue();

        $response = $this->getJson('/api/v1/exercises?muscle=chest');

        $this->assertSame(['developpe-couche', 'pompes'], $this->slugs($response));
    }

    public function test_filtre_par_materiel(): void
    {
        $this->catalogue();

        $this->assertSame(['dips', 'pompes'], $this->slugs($this->getJson('/api/v1/exercises?equipment=bodyweight')));
    }

    public function test_les_filtres_se_combinent(): void
    {
        $this->catalogue();

        $response = $this->getJson('/api/v1/exercises?muscle=chest&equipment=bodyweight&difficulty=beginner');

        $this->assertSame(['pompes'], $this->slugs($response));
    }

    public function test_un_filtre_inconnu_est_refuse(): void
    {
        $this->getJson('/api/v1/exercises?muscle=oreilles&difficulty=legendaire')
            ->assertStatus(422)
            ->assertJsonValidationErrors([
                'muscle' => "Ce muscle n'existe pas.",
                'difficulty' => "Ce niveau de difficulté n'existe pas.",
            ]);
    }

    public function test_le_detail_d_un_exercice(): void
    {
        $this->catalogue();
        Exercise::where('slug', 'developpe-couche')->first()->update([
            'steps' => ['Allongez-vous sur le banc', 'Descendez la barre', 'Poussez'],
            'tips' => null,
        ]);

        $this->getJson('/api/v1/exercises/developpe-couche')
            ->assertOk()
            ->assertJsonPath('data.name', 'Développé couché')
            ->assertJsonPath('data.difficulty', 'intermediate')
            ->assertJsonPath('data.primary_muscles.0.slug', 'chest')
            ->assertJsonPath('data.secondary_muscles.0.slug', 'triceps')
            ->assertJsonPath('data.steps.1', 'Descendez la barre')
            ->assertJsonPath('data.tips', [])
            ->assertJsonPath('data.image.license', 'CC-BY-SA 3')
            ->assertJsonStructure(['data' => ['equipment', 'body_zones', 'description', 'common_mistakes']]);
    }

    public function test_un_exercice_inconnu_donne_404(): void
    {
        $this->getJson('/api/v1/exercises/vol-plane')->assertNotFound();
    }

    public function test_sans_jeton_on_recoit_401(): void
    {
        $this->refreshApplication();

        $this->getJson('/api/v1/exercises')->assertUnauthorized();
    }
}
