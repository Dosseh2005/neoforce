<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LoginTest extends TestCase
{
    use RefreshDatabase;

    public function test_un_utilisateur_peut_se_connecter_avec_les_bons_identifiants(): void
    {
        $user = User::factory()->create(['email' => 'lina@exemple.fr']);

        $response = $this->postJson('/api/v1/login', [
            'email' => 'lina@exemple.fr',
            'password' => 'password',
        ]);

        $response->assertStatus(200);
        $response->assertJsonPath('user.id', $user->id);
        $response->assertJsonStructure(['user', 'token']);
    }

    public function test_le_jeton_recu_permet_d_acceder_a_son_compte(): void
    {
        User::factory()->create(['email' => 'lina@exemple.fr']);

        $jeton = $this->postJson('/api/v1/login', [
            'email' => 'lina@exemple.fr',
            'password' => 'password',
        ])->json('token');

        $this->withToken($jeton)->getJson('/api/v1/me')
            ->assertStatus(200)
            ->assertJsonPath('data.email', 'lina@exemple.fr');
    }

    public function test_un_mauvais_mot_de_passe_est_refuse(): void
    {
        User::factory()->create(['email' => 'lina@exemple.fr']);

        $this->postJson('/api/v1/login', [
            'email' => 'lina@exemple.fr',
            'password' => 'mauvais',
        ])->assertStatus(422)
            ->assertJsonValidationErrors(['email' => 'E-mail ou mot de passe incorrect.'])
            ->assertJsonMissingPath('token');
    }

    public function test_un_email_inconnu_donne_le_meme_message(): void
    {
        $this->postJson('/api/v1/login', [
            'email' => 'inconnu@exemple.fr',
            'password' => 'password',
        ])->assertStatus(422)
            ->assertJsonValidationErrors(['email' => 'E-mail ou mot de passe incorrect.']);
    }

    public function test_les_champs_obligatoires_sont_verifies(): void
    {
        $this->postJson('/api/v1/login', [])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['email', 'password']);
    }

    public function test_trop_de_tentatives_bloquent_temporairement(): void
    {
        User::factory()->create(['email' => 'lina@exemple.fr']);

        for ($i = 0; $i < 5; $i++) {
            $this->postJson('/api/v1/login', ['email' => 'lina@exemple.fr', 'password' => 'mauvais']);
        }

        $this->postJson('/api/v1/login', [
            'email' => 'lina@exemple.fr',
            'password' => 'password',
        ])->assertStatus(429);
    }
}
