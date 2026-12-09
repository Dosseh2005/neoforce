<?php

namespace Tests\Feature\Profile;

use App\Models\User;
use Database\Seeders\EquipmentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class EquipmentTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(EquipmentSeeder::class);
    }

    public function test_l_app_recupere_la_liste_du_materiel(): void
    {
        Sanctum::actingAs(User::factory()->create());

        $this->getJson('/api/v1/equipment')
            ->assertOk()
            ->assertJsonCount(count(EquipmentSeeder::EQUIPMENT), 'data')
            ->assertJsonPath('data.0', ['slug' => 'bodyweight', 'name' => 'Poids du corps']);
    }

    public function test_un_nouvel_utilisateur_n_a_aucun_materiel(): void
    {
        Sanctum::actingAs(User::factory()->create());

        $this->getJson('/api/v1/profile/equipment')
            ->assertOk()
            ->assertJsonCount(0, 'data');
    }

    public function test_on_choisit_son_materiel(): void
    {
        $user = User::factory()->create();
        Sanctum::actingAs($user);

        $this->putJson('/api/v1/profile/equipment', ['equipment' => ['dumbbells', 'bench']])
            ->assertOk()
            ->assertJsonCount(2, 'data')
            ->assertJsonPath('data.0.slug', 'dumbbells')
            ->assertJsonPath('data.1.slug', 'bench');

        $this->assertSame(['dumbbells', 'bench'], $user->equipment()->orderBy('equipment.id')->pluck('slug')->all());
    }

    public function test_la_nouvelle_liste_remplace_l_ancienne(): void
    {
        $user = User::factory()->create();
        Sanctum::actingAs($user);

        $this->putJson('/api/v1/profile/equipment', ['equipment' => ['dumbbells', 'bench']])->assertOk();
        $this->putJson('/api/v1/profile/equipment', ['equipment' => ['pull_up_bar']])->assertOk();

        $this->assertSame(['pull_up_bar'], $user->equipment()->pluck('slug')->all());
    }

    public function test_une_liste_vide_est_acceptee(): void
    {
        $user = User::factory()->create();
        Sanctum::actingAs($user);

        $this->putJson('/api/v1/profile/equipment', ['equipment' => ['dumbbells']])->assertOk();
        $this->putJson('/api/v1/profile/equipment', ['equipment' => []])
            ->assertOk()
            ->assertJsonCount(0, 'data');
    }

    public function test_un_materiel_inconnu_est_refuse(): void
    {
        $user = User::factory()->create();
        Sanctum::actingAs($user);

        $this->putJson('/api/v1/profile/equipment', ['equipment' => ['dumbbells', 'fusee']])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['equipment.1' => "Ce matériel n'existe pas."]);

        $this->assertSame(0, $user->equipment()->count());
    }

    public function test_la_liste_est_obligatoire(): void
    {
        Sanctum::actingAs(User::factory()->create());

        $this->putJson('/api/v1/profile/equipment', [])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['equipment']);
    }

    public function test_un_coach_ne_choisit_pas_de_materiel(): void
    {
        Sanctum::actingAs(User::factory()->coach()->create());

        $this->putJson('/api/v1/profile/equipment', ['equipment' => ['dumbbells']])->assertForbidden();
    }

    public function test_supprimer_le_compte_efface_son_materiel(): void
    {
        $user = User::factory()->create();
        Sanctum::actingAs($user);
        $this->putJson('/api/v1/profile/equipment', ['equipment' => ['dumbbells']])->assertOk();

        $user->delete();

        $this->assertDatabaseMissing('user_equipment', ['user_id' => $user->id]);
        $this->assertDatabaseHas('equipment', ['slug' => 'dumbbells']);
    }
}
