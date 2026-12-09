<?php

namespace Tests\Feature\Account;

use App\Models\BodyZone;
use App\Models\Equipment;
use App\Models\Profile;
use App\Models\User;
use Database\Seeders\BodyZoneSeeder;
use Database\Seeders\EquipmentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class AccountTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed([EquipmentSeeder::class, BodyZoneSeeder::class]);
    }

    private function linaComplete(): User
    {
        $user = User::factory()->create(['first_name' => 'Lina', 'email' => 'lina@neoforce.test']);
        Profile::factory()->for($user)->create(['goal' => 'strength']);
        $user->equipment()->attach(Equipment::where('slug', 'dumbbells')->value('id'));
        $user->sensitiveZones()->attach(BodyZone::where('slug', 'knees')->value('id'));

        return $user;
    }

    public function test_on_exporte_toutes_ses_donnees(): void
    {
        Sanctum::actingAs($this->linaComplete());

        $this->getJson('/api/v1/account/export')
            ->assertOk()
            ->assertHeader('Content-Disposition', 'attachment; filename="neoforce-mes-donnees.json"')
            ->assertJsonPath('account.email', 'lina@neoforce.test')
            ->assertJsonPath('profile.goal', 'strength')
            ->assertJsonPath('equipment.0.slug', 'dumbbells')
            ->assertJsonPath('sensitive_zones.0.slug', 'knees')
            ->assertJsonStructure(['exported_at'])
            ->assertJsonMissingPath('account.password');
    }

    public function test_l_export_fonctionne_sans_onboarding(): void
    {
        Sanctum::actingAs(User::factory()->coach()->create());

        $this->getJson('/api/v1/account/export')
            ->assertOk()
            ->assertJsonPath('profile', null)
            ->assertJsonPath('equipment', []);
    }

    public function test_on_supprime_son_compte_et_tout_disparait(): void
    {
        $user = $this->linaComplete();
        $user->createToken('telephone');
        DB::table('password_reset_tokens')->insert(['email' => $user->email, 'token' => 'x', 'created_at' => now()]);
        Sanctum::actingAs($user);

        $this->deleteJson('/api/v1/account', ['password' => 'password'])->assertNoContent();

        $this->assertDatabaseMissing('users', ['id' => $user->id]);
        $this->assertDatabaseMissing('profiles', ['user_id' => $user->id]);
        $this->assertDatabaseMissing('user_equipment', ['user_id' => $user->id]);
        $this->assertDatabaseMissing('user_sensitive_zones', ['user_id' => $user->id]);
        $this->assertDatabaseMissing('personal_access_tokens', ['tokenable_id' => $user->id]);
        $this->assertDatabaseMissing('password_reset_tokens', ['email' => $user->email]);
    }

    public function test_apres_suppression_on_ne_peut_plus_se_connecter(): void
    {
        $user = User::factory()->create(['email' => 'lina@neoforce.test']);
        Sanctum::actingAs($user);

        $this->deleteJson('/api/v1/account', ['password' => 'password'])->assertNoContent();

        $this->postJson('/api/v1/login', ['email' => 'lina@neoforce.test', 'password' => 'password'])
            ->assertStatus(422);
    }

    public function test_un_mauvais_mot_de_passe_ne_supprime_rien(): void
    {
        $user = $this->linaComplete();
        Sanctum::actingAs($user);

        $this->deleteJson('/api/v1/account', ['password' => 'pas-le-bon'])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['password' => 'Mot de passe incorrect.']);

        $this->assertDatabaseHas('users', ['id' => $user->id]);
        $this->assertDatabaseHas('profiles', ['user_id' => $user->id]);
    }

    public function test_le_mot_de_passe_est_obligatoire(): void
    {
        Sanctum::actingAs(User::factory()->create());

        $this->deleteJson('/api/v1/account', [])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['password' => 'Confirmez avec votre mot de passe.']);
    }

    public function test_un_coach_peut_supprimer_son_compte(): void
    {
        $coach = User::factory()->coach()->create();
        Sanctum::actingAs($coach);

        $this->deleteJson('/api/v1/account', ['password' => 'password'])->assertNoContent();

        $this->assertDatabaseMissing('users', ['id' => $coach->id]);
    }

    public function test_un_admin_ne_peut_pas_se_supprimer_depuis_l_app(): void
    {
        $admin = User::factory()->admin()->create();
        Sanctum::actingAs($admin);

        $this->deleteJson('/api/v1/account', ['password' => 'password'])->assertForbidden();

        $this->assertDatabaseHas('users', ['id' => $admin->id]);
    }

    public function test_sans_jeton_on_recoit_401(): void
    {
        $this->getJson('/api/v1/account/export')->assertUnauthorized();
        $this->deleteJson('/api/v1/account', ['password' => 'password'])->assertUnauthorized();
    }
}
