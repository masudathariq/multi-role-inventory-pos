<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_only_access_own_dashboard(): void
    {
        $user = User::factory()->create(['role' => 'owner']);

        $this->actingAs($user)
            ->get('/kasir/dashboard')
            ->assertRedirect(route('owner.dashboard'));
    }

    public function test_super_admin_can_manage_users(): void
    {
        $superAdmin = User::factory()->create(['role' => 'super_admin']);

        $this->actingAs($superAdmin)
            ->post(route('super-admin.users.store'), [
                'name' => 'Kasir Baru',
                'username' => 'kasirbaru',
                'role' => 'kasir',
                'password' => 'password',
                'password_confirmation' => 'password',
            ])
            ->assertRedirect(route('super-admin.users.index'));

        $this->assertDatabaseHas('users', [
            'username' => 'kasirbaru',
            'role' => 'kasir',
        ]);
    }
}
