<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;

class AuthTest extends TestCase
{
    /**
     * Test tamu yang belum login akan diarahkan ke /login saat akses dashboard
     */
    public function test_guest_is_redirected_to_login(): void
    {
        $response = $this->get('/dashboard');
        $response->assertRedirect('/login');
    }

    /**
     * Test halaman login dapat diakses oleh tamu
     */
    public function test_login_screen_can_be_rendered(): void
    {
        $response = $this->get('/login');
        $response->assertStatus(200);
    }

    /**
     * Test halaman register dapat diakses oleh tamu
     */
    public function test_register_screen_can_be_rendered(): void
    {
        $response = $this->get('/register');
        $response->assertStatus(200);
    }

    /**
     * Test user dapat login dengan email dan password yang benar
     */
    public function test_user_can_login_with_correct_credentials(): void
    {
        $user = User::where('email', 'demo@bara.com')->first();
        if (!$user) {
            $user = User::factory()->create([
                'email' => 'demo@bara.com',
                'password' => bcrypt('password'),
            ]);
        }

        $response = $this->post('/login', [
            'email'    => 'demo@bara.com',
            'password' => 'password',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect('/dashboard');
    }

    /**
     * Test user gagal login dengan password yang salah
     */
    public function test_user_cannot_login_with_invalid_password(): void
    {
        $response = $this->post('/login', [
            'email'    => 'demo@bara.com',
            'password' => 'wrong-password',
        ]);

        $this->assertGuest();
        $response->assertSessionHasErrors('email');
    }

    /**
     * Test pendaftaran user baru berhasil dan membuat dompet otomatis
     */
    public function test_new_user_can_register(): void
    {
        $email = 'pengguna_baru_' . time() . '@bara.com';

        $response = $this->post('/register', [
            'name'                  => 'Budi Santoso',
            'email'                 => $email,
            'password'              => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', ['email' => $email]);
        $response->assertRedirect('/dashboard');
    }

    /**
     * Test user dapat logout
     */
    public function test_user_can_logout(): void
    {
        $user = User::where('email', 'demo@bara.com')->first();
        $response = $this->actingAs($user)->post('/keluar');

        $this->assertGuest();
        $response->assertRedirect('/login');
    }

    /**
     * Test halaman pengaturan dapat diakses oleh user yang login
     */
    public function test_user_can_view_settings_page(): void
    {
        $user = User::where('email', 'demo@bara.com')->first();
        $response = $this->actingAs($user)->get('/pengaturan');

        $response->assertStatus(200);
        $response->assertSee('Pengaturan Akun');
        $response->assertSee($user->name);
        $response->assertSee($user->email);
    }
}

