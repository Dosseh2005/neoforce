<?php

namespace Tests\Feature\Profile;

use App\Enums\Goal;
use App\Enums\Level;
use App\Models\Profile;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProfileModelTest extends TestCase
{
    use RefreshDatabase;

    public function test_un_utilisateur_a_un_profil(): void
    {
        $user = User::factory()->create();

        $user->profile()->create([
            'goal' => Goal::MuscleGain,
            'level' => Level::Beginner,
            'sessions_per_week' => 3,
            'session_duration_minutes' => 60,
            'birth_date' => '2000-05-15',
            'weight_kg' => 72.5,
            'height_cm' => 178,
        ]);

        $profile = $user->fresh()->profile;

        $this->assertSame(Goal::MuscleGain, $profile->goal);
        $this->assertSame(Level::Beginner, $profile->level);
        $this->assertSame(3, $profile->sessions_per_week);
        $this->assertSame('72.5', $profile->weight_kg);
        $this->assertSame('2000-05-15', $profile->birth_date->format('Y-m-d'));
        $this->assertTrue($profile->user->is($user));
    }

    public function test_un_nouvel_utilisateur_n_a_pas_encore_de_profil(): void
    {
        $this->assertNull(User::factory()->create()->profile);
    }

    public function test_l_age_est_calcule_depuis_la_date_de_naissance(): void
    {
        $profile = Profile::factory()->create([
            'birth_date' => now()->subYears(25)->subDay()->format('Y-m-d'),
        ]);

        $this->assertSame(25, $profile->age());
    }

    public function test_un_utilisateur_ne_peut_avoir_qu_un_seul_profil(): void
    {
        $profile = Profile::factory()->create();

        $this->expectException(QueryException::class);

        Profile::factory()->create(['user_id' => $profile->user_id]);
    }

    public function test_supprimer_le_compte_supprime_le_profil(): void
    {
        $profile = Profile::factory()->create();

        $profile->user->delete();

        $this->assertDatabaseMissing('profiles', ['id' => $profile->id]);
    }
}
