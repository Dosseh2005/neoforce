<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegisterTest extends TestCase
{
    use RefreshDatabase;

    private function donneesValides(array $changements = []): array
    {
        return array_merge([
            'first_name' => 'Lina',
            'last_name' => 'Martin',
            'email' => 'lina@exemple.fr',
            'password' => 'MotDePasse123',
            'password_confirmation' => 'MotDePasse123',
        ], $changements);
    }

    public function test_un_visiteur_peut_creer_un_compte(): void
    {
        $response = $this->postJson('/api/v1/register', $this->donneesValides());

        $response->assertStatus(201);
        $response->assertJsonPath('user.email', 'lina@exemple.fr');
        $response->assertJsonPath('user.role', 'user');
        $response->assertJsonStructure(['user' => ['id', 'first_name', 'last_name', 'email', 'role'], 'token']);
        $this->assertDatabaseHas('users', ['email' => 'lina@exemple.fr']);
    }

    public function test_le_mot_de_passe_n_est_jamais_renvoye_ni_stocke_en_clair(): void
    {
        $response = $this->postJson('/api/v1/register', $this->donneesValides());

        $response->assertJsonMissingPath('user.password');
        $this->assertNotSame('MotDePasse123', User::first()->password);
    }

    public function test_le_jeton_recu_permet_d_acceder_a_son_compte(): void
    {
        $jeton = $this->postJson('/api/v1/register', $this->donneesValides())->json('token');

        $this->withToken($jeton)->getJson('/api/v1/me')
            ->assertStatus(200)
            ->assertJsonPath('data.email', 'lina@exemple.fr');
    }

    public function test_on_ne_peut_pas_s_inscrire_en_admin(): void
    {
        $this->postJson('/api/v1/register', $this->donneesValides(['role' => 'admin']))
            ->assertStatus(201)
            ->assertJsonPath('user.role', 'user');
    }

    public function test_l_email_doit_etre_unique(): void
    {
        User::factory()->create(['email' => 'lina@exemple.fr']);

        $this->postJson('/api/v1/register', $this->donneesValides())
            ->assertStatus(422)
            ->assertJsonValidationErrors(['email' => 'Un compte existe déjà avec cette adresse e-mail.']);
    }

    public function test_les_champs_obligatoires_sont_verifies(): void
    {
        $this->postJson('/api/v1/register', [])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['first_name', 'last_name', 'email', 'password']);
    }

    public function test_le_mot_de_passe_doit_etre_assez_solide(): void
    {
        $this->postJson('/api/v1/register', $this->donneesValides([
            'password' => 'abc',
            'password_confirmation' => 'abc',
        ]))->assertStatus(422)->assertJsonValidationErrors(['password']);
    }

    public function test_les_deux_mots_de_passe_doivent_etre_identiques(): void
    {
        $this->postJson('/api/v1/register', $this->donneesValides([
            'password_confirmation' => 'AutreChose456',
        ]))->assertStatus(422)->assertJsonValidationErrors(['password']);
    }
}
