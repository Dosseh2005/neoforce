<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class RoleMiddlewareTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Route::middleware(['api', 'auth:sanctum', 'role:admin'])
            ->get('/api/test/admin', fn () => response()->json(['ok' => true]));

        Route::middleware(['api', 'auth:sanctum', 'role:coach,admin'])
            ->get('/api/test/coach', fn () => response()->json(['ok' => true]));
    }

    public function test_un_admin_entre_dans_l_espace_admin(): void
    {
        Sanctum::actingAs(User::factory()->admin()->create());

        $this->getJson('/api/test/admin')->assertOk();
    }

    public function test_un_utilisateur_est_refuse_dans_l_espace_admin(): void
    {
        Sanctum::actingAs(User::factory()->create());

        $this->getJson('/api/test/admin')
            ->assertForbidden()
            ->assertJson(['message' => 'Accès refusé.']);
    }

    public function test_un_coach_est_refuse_dans_l_espace_admin(): void
    {
        Sanctum::actingAs(User::factory()->coach()->create());

        $this->getJson('/api/test/admin')->assertForbidden();
    }

    public function test_plusieurs_roles_autorises(): void
    {
        Sanctum::actingAs(User::factory()->coach()->create());
        $this->getJson('/api/test/coach')->assertOk();

        Sanctum::actingAs(User::factory()->admin()->create());
        $this->getJson('/api/test/coach')->assertOk();

        Sanctum::actingAs(User::factory()->create());
        $this->getJson('/api/test/coach')->assertForbidden();
    }

    public function test_sans_jeton_on_recoit_401_et_pas_403(): void
    {
        $this->getJson('/api/test/admin')->assertUnauthorized();
    }
}
