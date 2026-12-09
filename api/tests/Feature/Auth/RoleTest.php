<?php

namespace Tests\Feature\Auth;

use App\Enums\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleTest extends TestCase
{
    use RefreshDatabase;

    public function test_un_nouvel_utilisateur_a_le_role_utilisateur_par_defaut(): void
    {
        $user = User::create([
            'first_name' => 'Lina',
            'last_name' => 'Martin',
            'email' => 'lina@exemple.fr',
            'password' => 'MotDePasse123',
        ]);

        $this->assertSame(Role::User, $user->fresh()->role);
    }

    public function test_on_ne_peut_pas_devenir_admin_en_envoyant_le_role(): void
    {
        $user = User::create([
            'first_name' => 'Pirate',
            'last_name' => 'Malin',
            'email' => 'pirate@exemple.fr',
            'password' => 'MotDePasse123',
            'role' => 'admin',
        ]);

        $this->assertSame(Role::User, $user->fresh()->role);
    }

    public function test_un_coach_et_un_admin_ont_le_bon_role(): void
    {
        $coach = User::factory()->coach()->create();
        $admin = User::factory()->admin()->create();

        $this->assertTrue($coach->hasRole(Role::Coach));
        $this->assertTrue($admin->hasRole(Role::Admin));
        $this->assertFalse($coach->hasRole(Role::Admin));
    }
}
