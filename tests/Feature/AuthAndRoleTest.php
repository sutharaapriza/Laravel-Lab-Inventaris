<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthAndRoleTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_page_displays_split_screen_welcome_and_form(): void
    {
        $response = $this->get('/login');

        $response->assertOk()
            ->assertSee('auth-split-left', false)
            ->assertSee('auth-split-right', false)
            ->assertSee('Selamat Datang di')
            ->assertSee('Inventaris Barang Universitas Pamulang')
            ->assertSee('Masuk ke Sistem')
            ->assertDontSee('Inventaris Lab · UNPAM')
            ->assertDontSee('Data Aset Akurat')
            ->assertDontSee('Peminjaman & Mutasi')
            ->assertDontSee('Akses Petugas & Administrator');
    }

    public function test_guest_is_redirected_to_login_when_accessing_dashboard(): void
    {
        $response = $this->get('/dashboard');

        $response->assertRedirect('/login');
    }

    public function test_active_admin_can_login_and_see_admin_menu(): void
    {
        $admin = User::factory()->admin()->create([
            'email' => 'admin@inventaris.test',
        ]);

        $response = $this->post('/login', [
            'email' => 'admin@inventaris.test',
            'password' => 'password',
        ]);

        $response->assertRedirect('/dashboard');
        $this->assertAuthenticatedAs($admin);

        $dashboard = $this->get('/dashboard');
        $dashboard->assertOk();
        $dashboard->assertSee('Pengguna');
    }

    public function test_active_laboran_can_login_and_does_not_see_user_management_menu(): void
    {
        $laboran = User::factory()->create([
            'email' => 'laboran@inventaris.test',
            'role' => User::ROLE_LABORAN,
        ]);

        $response = $this->post('/login', [
            'email' => 'laboran@inventaris.test',
            'password' => 'password',
        ]);

        $response->assertRedirect('/dashboard');
        $this->assertAuthenticatedAs($laboran);

        $dashboard = $this->get('/dashboard');
        $dashboard->assertOk();
        $dashboard->assertDontSee(route('users.index'));
    }

    public function test_inactive_user_cannot_login(): void
    {
        User::factory()->inactive()->create([
            'email' => 'nonaktif@inventaris.test',
        ]);

        $response = $this->from('/login')->post('/login', [
            'email' => 'nonaktif@inventaris.test',
            'password' => 'password',
        ]);

        $response->assertRedirect('/login');
        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_laboran_cannot_access_user_management_routes(): void
    {
        $laboran = User::factory()->create([
            'role' => User::ROLE_LABORAN,
        ]);

        $response = $this->actingAs($laboran)->get('/pengguna');

        $response->assertForbidden();
    }

    public function test_logout_invalidates_session_and_protects_internal_routes(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->post('/logout')->assertRedirect('/login');
        $this->assertGuest();

        $this->get('/dashboard')->assertRedirect('/login');
    }
}
