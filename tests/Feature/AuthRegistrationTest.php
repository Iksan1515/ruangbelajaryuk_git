<?php

namespace Tests\Feature;

use App\Http\Middleware\VerifyCsrfToken;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthRegistrationTest extends TestCase
{
    use DatabaseTransactions;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutMiddleware(VerifyCsrfToken::class);
    }

    public function test_a_visitor_can_open_the_registration_page(): void
    {
        $this->get(route('register'))
            ->assertOk()
            ->assertSee('Buat akun baru')
            ->assertSee(route('register.store'));
    }

    public function test_a_visitor_can_open_the_redesigned_login_page(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertSee('Selamat datang kembali')
            ->assertSee('auth-art-panel')
            ->assertSee(route('register'));
    }

    public function test_successful_login_starts_the_dashboard_activity_timer(): void
    {
        $user = User::create([
            'name' => 'Guru Login',
            'email' => 'guru.login@sekolah.test',
            'password' => Hash::make('password-aman'),
            'role' => 'guru',
        ]);
        $startedAt = now()->valueOf();
        $activityStartedAt = null;

        $response = $this->post(route('login.attempt'), [
            'email' => $user->email,
            'password' => 'password-aman',
        ]);

        $response->assertRedirect(route('dashboard'))
            ->assertSessionHas('activity_started_at', function ($value) use ($startedAt, &$activityStartedAt) {
                $activityStartedAt = $value;

                return $value >= $startedAt && $value <= now()->valueOf();
            });

        $this->get(route('dashboard'))
            ->assertOk()
            ->assertSee('data-started-at="' . $activityStartedAt . '"', false);
    }

    public function test_a_visitor_can_register_as_a_guru_and_is_logged_in(): void
    {
        $response = $this->post(route('register.store'), [
            'name' => 'Guru Baru',
            'email' => 'guru.baru@sekolah.test',
            'password' => 'password-aman',
            'password_confirmation' => 'password-aman',
            'role' => 'admin',
        ]);

        $user = User::where('email', 'guru.baru@sekolah.test')->firstOrFail();

        $response->assertRedirect(route('dashboard'));
        $response->assertSessionHas('activity_started_at');
        $this->assertAuthenticatedAs($user);
        $this->assertSame('guru', $user->role);
        $this->assertTrue(password_verify('password-aman', $user->password));
    }

    public function test_registration_rejects_duplicate_emails_and_unconfirmed_passwords(): void
    {
        User::create([
            'name' => 'Pengguna Lama',
            'email' => 'sudah.ada@sekolah.test',
            'password' => Hash::make('password-aman'),
            'role' => 'guru',
        ]);

        $response = $this->from(route('register'))->post(route('register.store'), [
            'name' => 'Pengguna Baru',
            'email' => 'sudah.ada@sekolah.test',
            'password' => 'password-aman',
            'password_confirmation' => 'password-berbeda',
        ]);

        $response->assertRedirect(route('register'));
        $response->assertSessionHasErrors(['email', 'password']);
        $this->assertDatabaseMissing('users', ['email' => 'pengguna.baru@sekolah.test']);
        $this->assertGuest();
    }
}
