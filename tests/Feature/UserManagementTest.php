<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_new_laboran_account(): void
    {
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)->post('/pengguna', [
            'name' => 'Laboran Baru',
            'email' => 'baru@inventaris.test',
            'role' => User::ROLE_LABORAN,
            'is_active' => '1',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertRedirect('/pengguna');
        $this->assertDatabaseHas('users', [
            'email' => 'baru@inventaris.test',
            'role' => User::ROLE_LABORAN,
            'is_active' => true,
        ]);
    }

    public function test_duplicate_email_is_rejected(): void
    {
        $admin = User::factory()->admin()->create([
            'email' => 'admin@inventaris.test',
        ]);

        $response = $this->actingAs($admin)->post('/pengguna', [
            'name' => 'Duplikat',
            'email' => 'admin@inventaris.test',
            'role' => User::ROLE_LABORAN,
            'is_active' => '1',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertSessionHasErrors('email');
    }

    public function test_last_active_admin_cannot_be_deactivated(): void
    {
        $admin = User::factory()->admin()->create([
            'is_active' => true,
        ]);

        $response = $this->actingAs($admin)->patch("/pengguna/{$admin->id}/status");

        $response->assertSessionHas('error');
        $this->assertTrue($admin->fresh()->is_active);
    }

    public function test_admin_can_deactivate_other_user_when_another_active_admin_exists(): void
    {
        $admin = User::factory()->admin()->create(['is_active' => true]);
        $laboran = User::factory()->create(['is_active' => true]);

        $response = $this->actingAs($admin)->patch("/pengguna/{$laboran->id}/status");

        $response->assertSessionHas('success');
        $this->assertFalse($laboran->fresh()->is_active);
    }
}
