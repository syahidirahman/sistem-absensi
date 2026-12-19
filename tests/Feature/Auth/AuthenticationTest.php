<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_login_screen_can_be_rendered(): void
    {
        $this->get('/login')->assertOk();
    }

    public function test_pegawai_login_screen_can_be_rendered(): void
    {
        $this->get('/pegawai/login')->assertOk();
    }

    public function test_register_redirects_to_login(): void
    {
        $this->get('/register')->assertRedirect('/login');
    }

    public function test_admin_can_authenticate_and_reach_dashboard(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
            'is_active' => true,
        ]);

        $response = $this->post('/login', [
            'email' => $admin->email,
            'password' => 'password',
        ]);

        $this->assertAuthenticatedAs($admin);
        $response->assertRedirect('/admin/dashboard');
    }

    public function test_inactive_admin_cannot_authenticate(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
            'is_active' => false,
        ]);

        $response = $this->post('/login', [
            'email' => $admin->email,
            'password' => 'password',
        ]);

        $this->assertGuest();
        $response->assertRedirect('/login');
        $response->assertSessionHasErrors('email');
    }

    public function test_pegawai_cannot_authenticate_via_admin_login(): void
    {
        $pegawai = User::factory()->create([
            'role' => 'pegawai',
            'nip' => '19900101001',
            'is_active' => true,
        ]);

        $response = $this->post('/login', [
            'email' => $pegawai->email,
            'password' => 'password',
        ]);

        $this->assertGuest();
        $response->assertRedirect('/login');
    }

    public function test_pegawai_can_authenticate_via_nip(): void
    {
        $pegawai = User::factory()->create([
            'role' => 'pegawai',
            'nip' => '19900101002',
            'is_active' => true,
        ]);

        $response = $this->post('/pegawai/login', [
            'nip' => '19900101002',
            'password' => 'password',
        ]);

        $this->assertAuthenticatedAs($pegawai);
        $response->assertRedirect(route('pegawai.dashboard'));
    }

    public function test_deactivated_pegawai_is_blocked_by_role_middleware(): void
    {
        $pegawai = User::factory()->create([
            'role' => 'pegawai',
            'nip' => '19900101003',
            'is_active' => false,
        ]);

        $response = $this->actingAs($pegawai)->get('/pegawai/dashboard');

        $this->assertGuest();
        $response->assertRedirect('/pegawai/login');
    }

    public function test_users_can_logout(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($admin)->post('/logout');

        $this->assertGuest();
        $response->assertRedirect('/');
    }
}
