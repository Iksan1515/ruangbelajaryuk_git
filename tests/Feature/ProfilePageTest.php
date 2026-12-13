<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ProfilePageTest extends TestCase
{
    use DatabaseTransactions;

    public function test_profile_page_shows_account_activity_and_preferences(): void
    {
        $user = User::create([
            'name' => 'Guru Profil',
            'email' => 'guru.profil@sekolah.test',
            'password' => Hash::make('password-aman'),
            'role' => 'guru',
            'nip' => '198801012020011001',
        ]);

        $response = $this->actingAs($user)->get(route('profile.show'));

        $response->assertOk()
            ->assertSee('Profil Saya')
            ->assertSee('Informasi Pribadi')
            ->assertSee('Aktivitas Pembelajaran')
            ->assertSee('Keamanan & Akun', false)
            ->assertSee('Preferensi Sistem')
            ->assertSee('guru.profil@sekolah.test')
            ->assertSee('Pilih tema tampilan');
    }
}
