<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LogoutTest extends TestCase
{
    use RefreshDatabase;

    public function test_apres_la_deconnexion_le_jeton_ne_fonctionne_plus(): void
    {
        $user = User::factory()->create();
        $jeton = $user->createToken('mobile')->plainTextToken;

        $this->withToken($jeton)->postJson('/api/v1/logout')->assertStatus(204);

        $this->app['auth']->forgetGuards();

        $this->withToken($jeton)->getJson('/api/v1/me')->assertStatus(401);
        $this->assertSame(0, $user->tokens()->count());
    }

    public function test_la_deconnexion_ne_ferme_que_l_appareil_utilise(): void
    {
        $user = User::factory()->create();
        $jetonTelephone = $user->createToken('telephone')->plainTextToken;
        $jetonTablette = $user->createToken('tablette')->plainTextToken;

        $this->withToken($jetonTelephone)->postJson('/api/v1/logout')->assertStatus(204);

        $this->app['auth']->forgetGuards();

        $this->withToken($jetonTablette)->getJson('/api/v1/me')->assertStatus(200);
    }

    public function test_on_ne_peut_pas_se_deconnecter_sans_jeton(): void
    {
        $this->postJson('/api/v1/logout')->assertStatus(401);
    }
}
