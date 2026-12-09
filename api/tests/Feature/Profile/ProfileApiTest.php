<?php

namespace Tests\Feature\Profile;

use App\Models\Profile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class ProfileApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_on_lit_son_profil(): void
    {
        $profile = Profile::factory()->create(['goal' => 'strength', 'height_cm' => 182]);
        Sanctum::actingAs($profile->user);

        $this->getJson('/api/v1/profile')
            ->assertOk()
            ->assertJsonPath('data.goal', 'strength')
            ->assertJsonPath('data.height_cm', 182);
    }

    public function test_sans_onboarding_le_profil_est_introuvable(): void
    {
        Sanctum::actingAs(User::factory()->create());

        $this->getJson('/api/v1/profile')
            ->assertNotFound()
            ->assertJson(['message' => "Profil introuvable. Terminez d'abord l'onboarding."]);
    }

    public function test_on_modifie_seulement_les_champs_envoyes(): void
    {
        $profile = Profile::factory()->create(['level' => 'beginner', 'weight_kg' => 80, 'height_cm' => 175]);
        Sanctum::actingAs($profile->user);

        $this->patchJson('/api/v1/profile', ['level' => 'intermediate', 'weight_kg' => 77.4])
            ->assertOk()
            ->assertJsonPath('data.level', 'intermediate')
            ->assertJsonPath('data.weight_kg', 77.4)
            ->assertJsonPath('data.height_cm', 175);
    }

    public function test_la_modification_est_aussi_validee(): void
    {
        $profile = Profile::factory()->create();
        Sanctum::actingAs($profile->user);

        $this->patchJson('/api/v1/profile', ['sessions_per_week' => 0])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['sessions_per_week']);
    }

    public function test_on_ne_peut_pas_modifier_le_profil_d_un_autre(): void
    {
        $lina = Profile::factory()->create(['weight_kg' => 60]);
        $karim = Profile::factory()->create(['weight_kg' => 90]);
        Sanctum::actingAs($karim->user);

        $this->patchJson('/api/v1/profile', ['weight_kg' => 100, 'user_id' => $lina->user_id])->assertOk();

        $this->assertEquals(60, $lina->fresh()->weight_kg);
        $this->assertEquals(100, $karim->fresh()->weight_kg);
    }
}
