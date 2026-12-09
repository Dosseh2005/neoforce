<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;
use Tests\TestCase;

class PasswordResetTest extends TestCase
{
    use RefreshDatabase;

    private string $message = 'Si un compte existe avec cette adresse, un e-mail de réinitialisation a été envoyé.';

    public function test_un_email_de_reinitialisation_est_envoye(): void
    {
        Notification::fake();
        $user = User::factory()->create(['email' => 'lina@neoforce.test']);

        $this->postJson('/api/v1/forgot-password', ['email' => 'lina@neoforce.test'])
            ->assertOk()
            ->assertJson(['message' => $this->message]);

        Notification::assertSentTo($user, ResetPassword::class, function (ResetPassword $notification) use ($user) {
            $url = $notification->toMail($user)->actionUrl;

            return str_starts_with($url, 'neoforce://reset-password?');
        });
    }

    public function test_un_email_inconnu_recoit_le_meme_message(): void
    {
        Notification::fake();

        $this->postJson('/api/v1/forgot-password', ['email' => 'personne@neoforce.test'])
            ->assertOk()
            ->assertJson(['message' => $this->message]);

        Notification::assertNothingSent();
    }

    public function test_on_change_le_mot_de_passe_avec_un_jeton_valide(): void
    {
        $user = User::factory()->create(['email' => 'lina@neoforce.test']);
        $user->createToken('telephone');
        $token = Password::createToken($user);

        $this->postJson('/api/v1/reset-password', [
            'token' => $token,
            'email' => 'lina@neoforce.test',
            'password' => 'nouveau123',
            'password_confirmation' => 'nouveau123',
        ])->assertOk();

        $this->assertTrue(Hash::check('nouveau123', $user->fresh()->password));
        $this->assertSame(0, $user->tokens()->count());

        $this->postJson('/api/v1/login', [
            'email' => 'lina@neoforce.test',
            'password' => 'nouveau123',
        ])->assertOk();
    }

    public function test_un_jeton_invalide_est_refuse(): void
    {
        $user = User::factory()->create(['email' => 'lina@neoforce.test']);

        $this->postJson('/api/v1/reset-password', [
            'token' => 'faux-jeton',
            'email' => 'lina@neoforce.test',
            'password' => 'nouveau123',
            'password_confirmation' => 'nouveau123',
        ])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['email' => 'Ce lien de réinitialisation est invalide ou a expiré.']);

        $this->assertTrue(Hash::check('password', $user->fresh()->password));
    }

    public function test_le_jeton_ne_sert_qu_une_fois(): void
    {
        $user = User::factory()->create(['email' => 'lina@neoforce.test']);
        $token = Password::createToken($user);
        $data = [
            'token' => $token,
            'email' => 'lina@neoforce.test',
            'password' => 'nouveau123',
            'password_confirmation' => 'nouveau123',
        ];

        $this->postJson('/api/v1/reset-password', $data)->assertOk();
        $this->postJson('/api/v1/reset-password', $data)->assertStatus(422);
    }

    public function test_le_nouveau_mot_de_passe_doit_etre_solide(): void
    {
        $user = User::factory()->create(['email' => 'lina@neoforce.test']);

        $this->postJson('/api/v1/reset-password', [
            'token' => Password::createToken($user),
            'email' => 'lina@neoforce.test',
            'password' => 'abc',
            'password_confirmation' => 'abc',
        ])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['password']);
    }
}
