<?php

namespace Tests\Feature\Exercise;

use App\Enums\Level;
use App\Models\BodyZone;
use App\Models\Equipment;
use App\Models\Exercise;
use App\Models\Muscle;
use Database\Seeders\BodyZoneSeeder;
use Database\Seeders\EquipmentSeeder;
use Database\Seeders\MuscleSeeder;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExerciseModelTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed([MuscleSeeder::class, EquipmentSeeder::class, BodyZoneSeeder::class]);
    }

    private function id(string $model, string $slug): int
    {
        return $model::where('slug', $slug)->value('id');
    }

    public function test_les_muscles_sont_crees_par_le_seeder(): void
    {
        $this->assertSame(count(MuscleSeeder::MUSCLES), Muscle::count());
        $this->assertSame('Pectoraux', Muscle::where('slug', 'chest')->value('name'));
    }

    public function test_un_exercice_garde_ses_textes_en_liste(): void
    {
        $exercise = Exercise::factory()->create([
            'difficulty' => Level::Beginner,
            'steps' => ['Allongez-vous sur le banc', 'Descendez la barre', 'Poussez'],
        ]);

        $exercise = $exercise->fresh();

        $this->assertSame(Level::Beginner, $exercise->difficulty);
        $this->assertCount(3, $exercise->steps);
        $this->assertSame('Descendez la barre', $exercise->steps[1]);
    }

    public function test_muscles_principaux_et_secondaires(): void
    {
        $exercise = Exercise::factory()->create(['name' => 'Développé couché']);
        $exercise->muscles()->attach([
            $this->id(Muscle::class, 'chest') => ['is_primary' => true],
            $this->id(Muscle::class, 'triceps') => ['is_primary' => false],
            $this->id(Muscle::class, 'shoulders') => ['is_primary' => false],
        ]);

        $this->assertSame(['chest'], $exercise->primaryMuscles()->pluck('slug')->all());
        $this->assertEqualsCanonicalizing(['triceps', 'shoulders'], $exercise->secondaryMuscles()->pluck('slug')->all());
    }

    public function test_materiel_et_zones_sollicitees(): void
    {
        $squat = Exercise::factory()->create(['name' => 'Squat']);
        $squat->equipment()->attach($this->id(Equipment::class, 'barbell'));
        $squat->bodyZones()->attach([$this->id(BodyZone::class, 'knees'), $this->id(BodyZone::class, 'lower_back')]);

        $this->assertSame(['barbell'], $squat->equipment()->pluck('slug')->all());
        $this->assertEqualsCanonicalizing(['knees', 'lower_back'], $squat->bodyZones()->pluck('slug')->all());
    }

    public function test_on_trouve_les_exercices_d_un_muscle(): void
    {
        $pompes = Exercise::factory()->create();
        Exercise::factory()->create();
        $pompes->muscles()->attach($this->id(Muscle::class, 'chest'));

        $chest = Muscle::where('slug', 'chest')->first();

        $this->assertTrue($chest->exercises->first()->is($pompes));
        $this->assertCount(1, $chest->exercises);
    }

    public function test_un_exercice_wger_n_est_pas_importe_deux_fois(): void
    {
        Exercise::factory()->create(['source' => 'wger', 'source_id' => 192]);

        $this->expectException(QueryException::class);

        Exercise::factory()->create(['source' => 'wger', 'source_id' => 192]);
    }

    public function test_supprimer_un_exercice_supprime_ses_liens_mais_pas_les_muscles(): void
    {
        $exercise = Exercise::factory()->create();
        $exercise->muscles()->attach($this->id(Muscle::class, 'chest'));

        $exercise->delete();

        $this->assertDatabaseMissing('exercise_muscle', ['exercise_id' => $exercise->id]);
        $this->assertDatabaseHas('muscles', ['slug' => 'chest']);
    }
}
