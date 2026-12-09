<?php

namespace Tests\Feature\Exercise;

use App\Models\BodyZone;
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

class ExerciseAlternativesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed([MuscleSeeder::class, EquipmentSeeder::class, BodyZoneSeeder::class]);

        $this->exercise('developpe-couche', ['chest'], ['barbell', 'bench'], ['shoulders'], ['triceps']);
        $this->exercise('pompes', ['chest'], ['bodyweight'], ['shoulders', 'wrists']);
        $this->exercise('developpe-halteres', ['chest'], ['dumbbells', 'bench'], ['shoulders']);
        $this->exercise('ecarte-poulie', ['chest'], ['cable_machine'], ['shoulders']);
        $this->exercise('dips', ['chest', 'triceps'], ['bodyweight'], ['shoulders', 'elbows']);
        $this->exercise('squat', ['quadriceps'], ['bodyweight'], ['knees']);
    }

    private function exercise(string $slug, array $primary, array $equipment, array $zones, array $secondary = []): void
    {
        $exercise = Exercise::factory()->create(['slug' => $slug, 'name' => ucfirst(str_replace('-', ' ', $slug))]);

        $links = [];
        foreach ($primary as $muscle) {
            $links[Muscle::where('slug', $muscle)->value('id')] = ['is_primary' => true];
        }
        foreach ($secondary as $muscle) {
            $links[Muscle::where('slug', $muscle)->value('id')] = ['is_primary' => false];
        }
        $exercise->muscles()->attach($links);
        $exercise->equipment()->attach(Equipment::whereIn('slug', $equipment)->pluck('id'));
        $exercise->bodyZones()->attach(BodyZone::whereIn('slug', $zones)->pluck('id'));
    }

    private function user(array $equipment = [], array $zones = []): User
    {
        $user = User::factory()->create();
        $user->equipment()->attach(Equipment::whereIn('slug', $equipment)->pluck('id'));
        $user->sensitiveZones()->attach(BodyZone::whereIn('slug', $zones)->pluck('id'));
        Sanctum::actingAs($user);

        return $user;
    }

    private function alternatives(string $slug): array
    {
        $response = $this->getJson("/api/v1/exercises/{$slug}/alternatives")->assertOk();

        return array_column($response->json('data'), 'slug');
    }

    public function test_les_alternatives_travaillent_les_memes_muscles(): void
    {
        $this->user(['barbell', 'bench', 'dumbbells', 'cable_machine']);

        $slugs = $this->alternatives('developpe-couche');

        $this->assertEqualsCanonicalizing(['pompes', 'developpe-halteres', 'ecarte-poulie', 'dips'], $slugs);
        $this->assertNotContains('developpe-couche', $slugs);
        $this->assertNotContains('squat', $slugs);
    }

    public function test_seulement_avec_mon_materiel(): void
    {
        $this->user(['dumbbells', 'bench']);

        $this->assertEqualsCanonicalizing(['pompes', 'developpe-halteres', 'dips'], $this->alternatives('developpe-couche'));
    }

    public function test_sans_materiel_seulement_le_poids_du_corps(): void
    {
        $this->user();

        $this->assertEqualsCanonicalizing(['pompes', 'dips'], $this->alternatives('developpe-couche'));
    }

    public function test_les_zones_sensibles_sont_evitees(): void
    {
        $this->user([], ['elbows']);

        $this->assertSame(['pompes'], $this->alternatives('developpe-couche'));
    }

    public function test_l_exercice_qui_partage_le_plus_de_muscles_vient_en_premier(): void
    {
        $this->exercise('pompes-diamant', ['chest', 'triceps'], ['bodyweight'], []);
        $this->exercise('developpe-serre', ['chest', 'triceps'], ['barbell', 'bench'], ['shoulders']);
        $this->user(['barbell', 'bench']);

        $slugs = $this->alternatives('developpe-serre');

        $this->assertSame(['dips', 'pompes-diamant'], array_slice($slugs, 0, 2));
    }

    public function test_aucune_alternative_donne_une_liste_vide(): void
    {
        $this->user([], ['knees']);

        $this->assertSame([], $this->alternatives('squat'));
    }

    public function test_cinq_alternatives_maximum(): void
    {
        foreach (range(1, 7) as $i) {
            $this->exercise("pompes-variante-{$i}", ['chest'], ['bodyweight'], []);
        }
        $this->user();

        $this->assertCount(5, $this->alternatives('developpe-couche'));
    }

    public function test_un_exercice_inconnu_donne_404(): void
    {
        $this->user();

        $this->getJson('/api/v1/exercises/vol-plane/alternatives')->assertNotFound();
    }

    public function test_sans_jeton_on_recoit_401(): void
    {
        $this->getJson('/api/v1/exercises/pompes/alternatives')->assertUnauthorized();
    }
}
