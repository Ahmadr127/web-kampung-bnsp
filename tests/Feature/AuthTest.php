<?php

namespace Tests\Feature;

use App\Mail\PasswordResetPinMail;
use App\Models\Event;
use App\Models\Juara;
use App\Models\Lomba;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_register_with_user_role(): void
    {
        $response = $this->post('/register', [
            'name' => 'Peserta Baru',
            'email' => 'peserta@example.com',
            'phone' => '081111111111',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        $response->assertRedirect(route('home'));
        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'email' => 'peserta@example.com',
            'role' => 'user',
        ]);
    }

    public function test_admin_can_login_and_access_dashboard(): void
    {
        $admin = User::factory()->admin()->create([
            'email' => 'admin@example.com',
        ]);

        $response = $this->post('/login', [
            'email' => 'admin@example.com',
            'password' => 'password',
        ]);

        $response->assertRedirect(route('admin.dashboard'));
        $this->actingAs($admin)->get(route('admin.dashboard'))->assertOk();
    }

    public function test_regular_user_cannot_access_admin(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('admin.dashboard'))
            ->assertForbidden();
    }

    public function test_user_can_request_and_reset_password_with_six_digit_pin(): void
    {
        $user = User::factory()->create([
            'email' => 'reset@example.com',
            'password' => 'old-password',
        ]);

        Mail::fake();

        $this->post(route('password.send'), [
            'email' => 'reset@example.com',
        ])->assertRedirect();

        $pin = null;

        Mail::assertSent(PasswordResetPinMail::class, function (PasswordResetPinMail $mail) use ($user, &$pin): bool {
            $pin = $mail->pin;

            return $mail->hasTo($user->email);
        });

        $user->refresh();
        $this->assertNotNull($user->password_reset_pin);
        $this->assertNotNull($user->password_reset_expires_at);
        $this->assertNotNull($pin);

        $this->post(route('password.reset'), [
            'email' => 'reset@example.com',
            'pin' => $pin,
            'password' => 'new-password123',
            'password_confirmation' => 'new-password123',
        ])->assertRedirect(route('home'));

        $user->refresh();
        $this->assertTrue(Hash::check('new-password123', $user->password));
        $this->assertNull($user->password_reset_pin);
        $this->assertNull($user->password_reset_expires_at);
    }

}
