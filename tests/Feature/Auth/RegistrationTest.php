<?php

namespace Tests\Feature\Auth;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_screen_can_be_rendered(): void
    {
        $this->get('/register')->assertOk();
    }

    public function test_new_users_can_register_with_role(): void
    {
        $response = $this->post('/register', [
            'name' => 'Staff Gudang',
            'username' => 'gudang01',
            'role' => 'staff_gudang',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'username' => 'gudang01',
            'role' => 'staff_gudang',
        ]);
        $response->assertRedirect(route('staff-gudang.dashboard', absolute: false));
    }
}
