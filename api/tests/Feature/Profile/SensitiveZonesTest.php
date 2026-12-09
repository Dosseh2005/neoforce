<?php

namespace Tests\Feature\Profile;

use App\Models\User;
use Database\Seeders\BodyZoneSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class SensitiveZonesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(BodyZoneSeeder::class);
    }

    public function test_l_app_recupere_la_liste_des_zones(): void
    {
        Sanctum::actingAs(User::factory()->create());

        $this->getJson('/api/v1/body-zones')
            ->assertOk()
            ->assertJsonCount(count(BodyZoneSeeder::ZONES), 'data')
            ->assertJsonPath('data.1', ['slug' => 'shoulders', 'name' => 'Épaules']);
    }

    public function test_un_nouvel_utilisateur_n_a_aucune_zone_sensible(): void
    {
        Sanctum::actingAs(User::factory()->create());

        $this->getJson('/api/v1/profile/sensitive-zones')
            ->assertOk()
            ->assertJsonCount(0, 'data');
    }

    public function test_on_indique_ses_zones_sensibles(): void
    {
        $user = User::factory()->create();
        Sanctum::actingAs($user);

        $this->putJson('/api/v1/profile/sensitive-zones', ['zones' => ['knees', 'lower_back']])
            ->assertOk()
            ->assertJsonCount(2, 'data')
            ->assertJsonPath('data.0.slug', 'lower_back')
            ->assertJsonPath('data.1.slug', 'knees');

        $this->getJson('/api/v1/profile/sensitive-zones')->assertJsonCount(2, 'data');
    }

    public function test_la_nouvelle_liste_remplace_l_ancienne(): void
    {
        $user = User::factory()->create();
        Sanctum::actingAs($user);

        $this->putJson('/api/v1/profile/sensitive-zones', ['zones' => ['knees', 'shoulders']])->assertOk();
        $this->putJson('/api/v1/profile/sensitive-zones', ['zones' => []])->assertOk();

        $this->assertSame(0, $user->sensitiveZones()->count());
    }

    public function test_une_zone_inconnue_est_refusee(): void
    {
        Sanctum::actingAs(User::factory()->create());

        $this->putJson('/api/v1/profile/sensitive-zones', ['zones' => ['knees', 'oreilles']])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['zones.1' => "Cette zone n'existe pas."]);
    }

    public function test_une_zone_en_double_est_refusee(): void
    {
        Sanctum::actingAs(User::factory()->create());

        $this->putJson('/api/v1/profile/sensitive-zones', ['zones' => ['knees', 'knees']])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['zones.0' => 'Cette zone est en double.']);
    }

    public function test_un_coach_n_indique_pas_de_zones(): void
    {
        Sanctum::actingAs(User::factory()->coach()->create());

        $this->putJson('/api/v1/profile/sensitive-zones', ['zones' => ['knees']])->assertForbidden();
    }

    public function test_supprimer_le_compte_efface_ses_zones(): void
    {
        $user = User::factory()->create();
        Sanctum::actingAs($user);
        $this->putJson('/api/v1/profile/sensitive-zones', ['zones' => ['knees']])->assertOk();

        $user->delete();

        $this->assertDatabaseMissing('user_sensitive_zones', ['user_id' => $user->id]);
        $this->assertDatabaseHas('body_zones', ['slug' => 'knees']);
    }
}
