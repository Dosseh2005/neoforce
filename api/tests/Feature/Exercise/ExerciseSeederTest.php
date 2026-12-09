<?php

namespace Tests\Feature\Exercise;

use App\Models\Exercise;
use Database\Seeders\BodyZoneSeeder;
use Database\Seeders\EquipmentSeeder;
use Database\Seeders\ExerciseSeeder;
use Database\Seeders\MuscleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExerciseSeederTest extends TestCase
{
    use RefreshDatabase;

    private array $data;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed([MuscleSeeder::class, EquipmentSeeder::class, BodyZoneSeeder::class, ExerciseSeeder::class]);
        $this->data = json_decode(file_get_contents(database_path(ExerciseSeeder::FILE)), true);
    }

    public function test_tous_les_exercices_du_fichier_sont_importes(): void
    {
        $this->assertGreaterThanOrEqual(80, count($this->data));
        $this->assertSame(count($this->data), Exercise::count());
    }

    public function test_relancer_le_seeder_ne_cree_pas_de_doublons(): void
    {
        $this->seed(ExerciseSeeder::class);

        $this->assertSame(count($this->data), Exercise::count());
    }

    public function test_chaque_exercice_a_un_muscle_principal_et_du_materiel(): void
    {
        $sansMuscle = Exercise::whereDoesntHave('primaryMuscles')->pluck('name');
        $sansMateriel = Exercise::whereDoesntHave('equipment')->pluck('name');

        $this->assertEmpty($sansMuscle, 'Sans muscle principal : '.$sansMuscle->implode(', '));
        $this->assertEmpty($sansMateriel, 'Sans matériel : '.$sansMateriel->implode(', '));
    }

    public function test_chaque_image_a_un_auteur_et_une_licence(): void
    {
        $exercises = Exercise::whereNotNull('image_url')->get();

        $this->assertNotEmpty($exercises);
        foreach ($exercises as $exercise) {
            $this->assertNotEmpty($exercise->image_author, "Auteur manquant : {$exercise->name}");
            $this->assertNotEmpty($exercise->image_license, "Licence manquante : {$exercise->name}");
        }
    }

    public function test_le_developpe_couche_est_bien_relie(): void
    {
        $bench = Exercise::where('source', 'wger')->where('source_id', 73)->firstOrFail();

        $this->assertSame('Développé couché', $bench->name);
        $this->assertContains('chest', $bench->primaryMuscles()->pluck('slug')->all());
        $this->assertContains('barbell', $bench->equipment()->pluck('slug')->all());
        $this->assertContains('shoulders', $bench->bodyZones()->pluck('slug')->all());
    }

    public function test_les_corrections_sont_appliquees_par_dessus_wger(): void
    {
        $bench = Exercise::where('source', 'wger')->where('source_id', 73)->firstOrFail();

        $this->assertCount(4, $bench->steps);
        $this->assertNotEmpty($bench->tips);
        $this->assertNotEmpty($bench->common_mistakes);
        $this->assertEqualsCanonicalizing(['shoulders', 'elbows', 'wrists'], $bench->bodyZones()->pluck('slug')->all());
    }

    public function test_le_fichier_de_corrections_est_coherent(): void
    {
        $overrides = json_decode(file_get_contents(database_path(ExerciseSeeder::OVERRIDES)), true);
        $ids = array_column($this->data, 'source_id');
        $zones = array_keys(BodyZoneSeeder::ZONES);
        $allowed = ['difficulty', 'description', 'steps', 'tips', 'common_mistakes', 'body_zones'];

        foreach ($overrides as $id => $override) {
            $this->assertContains((int) $id, $ids, "La correction {$id} ne correspond à aucun exercice.");
            $this->assertEmpty(array_diff(array_keys($override), $allowed), "Champ inconnu dans la correction {$id}.");

            if (isset($override['difficulty'])) {
                $this->assertContains($override['difficulty'], ['beginner', 'intermediate', 'advanced'], "Difficulté invalide : {$id}.");
            }

            $this->assertEmpty(array_diff($override['body_zones'] ?? [], $zones), "Zone inconnue dans la correction {$id}.");
        }
    }

    public function test_les_machines_ne_sont_pas_classees_poids_du_corps(): void
    {
        $presse = Exercise::where('source', 'wger')->where('source_id', 371)->firstOrFail();

        $this->assertSame(['machines'], $presse->equipment()->pluck('slug')->all());
    }
}
