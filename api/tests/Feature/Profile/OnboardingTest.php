<?php

namespace Tests\Feature\Profile;

use App\Models\Profile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class OnboardingTest extends TestCase
{
    use RefreshDatabase;

    private function reponses(array $changes = []): array
    {
        return array_merge([
            'goal' => 'muscle_gain',
            'level' => 'beginner',
            'sessions_per_week' => 3,
            'session_duration_minutes' => 60,
            'birth_date' => '2000-05-15',
            'weight_kg' => 72.5,
            'height_cm' => 178,
        ], $changes);
    }

    public function test_un_utilisateur_termine_son_onboarding(): void
    {
        $user = User::factory()->create();
        Sanctum::actingAs($user);

        $this->postJson('/api/v1/onboarding', $this->reponses())
            ->assertCreated()
            ->assertJsonPath('data.goal', 'muscle_gain')
            ->assertJsonPath('data.level', 'beginner')
            ->assertJsonPath('data.weight_kg', 72.5)
            ->assertJsonPath('data.birth_date', '2000-05-15')
            ->assertJsonStructure(['data' => ['age']]);

        $this->assertDatabaseHas('profiles', ['user_id' => $user->id, 'height_cm' => 178]);
    }

    public function test_me_indique_si_l_onboarding_est_fait(): void
    {
        $user = User::factory()->create();
        Sanctum::actingAs($user);

        $this->getJson('/api/v1/me')->assertJsonPath('data.has_profile', false);

        $this->postJson('/api/v1/onboarding', $this->reponses())->assertCreated();

        $this->getJson('/api/v1/me')->assertJsonPath('data.has_profile', true);
    }

    public function test_on_ne_peut_pas_faire_l_onboarding_deux_fois(): void
    {
        $user = User::factory()->create();
        Profile::factory()->for($user)->create();
        Sanctum::actingAs($user);

        $this->postJson('/api/v1/onboarding', $this->reponses())->assertStatus(409);

        $this->assertSame(1, Profile::where('user_id', $user->id)->count());
    }

    public function test_tous_les_champs_sont_obligatoires(): void
    {
        Sanctum::actingAs(User::factory()->create());

        $this->postJson('/api/v1/onboarding', [])
            ->assertStatus(422)
            ->assertJsonValidationErrors([
                'goal', 'level', 'sessions_per_week', 'session_duration_minutes',
                'birth_date', 'weight_kg', 'height_cm',
            ])
            ->assertJsonPath('errors.goal.0', 'Ce champ est obligatoire.');
    }

    public function test_les_valeurs_incoherentes_sont_refusees(): void
    {
        Sanctum::actingAs(User::factory()->create());

        $this->postJson('/api/v1/onboarding', $this->reponses([
            'goal' => 'devenir_superman',
            'level' => 'expert',
            'sessions_per_week' => 9,
            'session_duration_minutes' => 5,
            'weight_kg' => 10,
            'height_cm' => 400,
        ]))
            ->assertStatus(422)
            ->assertJsonValidationErrors([
                'goal' => "Cet objectif n'existe pas.",
                'level' => "Ce niveau n'existe pas.",
                'sessions_per_week' => 'Choisissez entre 1 et 7 séances par semaine.',
                'session_duration_minutes', 'weight_kg', 'height_cm',
            ]);
    }

    public function test_il_faut_avoir_au_moins_16_ans(): void
    {
        Sanctum::actingAs(User::factory()->create());

        $this->postJson('/api/v1/onboarding', $this->reponses([
            'birth_date' => now()->subYears(12)->format('Y-m-d'),
        ]))
            ->assertStatus(422)
            ->assertJsonValidationErrors(['birth_date' => 'Vous devez avoir au moins 16 ans.']);
    }

    public function test_un_coach_n_a_pas_d_onboarding(): void
    {
        Sanctum::actingAs(User::factory()->coach()->create());

        $this->postJson('/api/v1/onboarding', $this->reponses())->assertForbidden();
    }

    public function test_sans_jeton_on_recoit_401(): void
    {
        $this->postJson('/api/v1/onboarding', $this->reponses())->assertUnauthorized();
    }
}
