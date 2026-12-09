<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TokenTest extends TestCase
{
    use RefreshDatabase;

    public function test_sans_jeton_l_acces_est_refuse(): void
    {
        $response = $this->getJson('/api/v1/me');

        $response->assertStatus(401);
    }

    public function test_avec_un_jeton_l_utilisateur_est_reconnu(): void
    {
        $user = User::factory()->create();
        $jeton = $user->createToken('mobile')->plainTextToken;

        $response = $this->withToken($jeton)->getJson('/api/v1/me');

        $response->assertStatus(200);
        $response->assertJsonPath('data.email', $user->email);
    }
}
