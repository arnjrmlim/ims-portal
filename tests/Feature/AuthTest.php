<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * @group integration
 * @requires MySQL test database configured
 */
class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_page_displays()
    {
        $response = $this->get('/login');
        $response->assertStatus(200);
    }

    public function test_user_can_login_with_valid_credentials()
    {
        $user = User::create([
            'username' => 'testuser',
            'password_hash' => bcrypt('password123'),
            'name' => 'Test User',
            'role' => 'Admin',
            'is_active' => true,
        ]);

        $response = $this->post('/login', [
            'username' => 'testuser',
            'password' => 'password123',
        ]);

        $response->assertRedirect('/dashboard');
        $this->assertAuthenticatedAs($user);
    }

    public function test_user_cannot_login_with_invalid_credentials()
    {
        $user = User::create([
            'username' => 'testuser',
            'password_hash' => bcrypt('password123'),
            'name' => 'Test User',
            'role' => 'Admin',
            'is_active' => true,
        ]);

        $response = $this->post('/login', [
            'username' => 'testuser',
            'password' => 'wrongpassword',
        ]);

        $response->assertSessionHasErrors();
        $this->assertGuest();
    }

    public function test_inactive_user_cannot_login()
    {
        $user = User::create([
            'username' => 'testuser',
            'password_hash' => bcrypt('password123'),
            'name' => 'Test User',
            'role' => 'Admin',
            'is_active' => false,
        ]);

        $response = $this->post('/login', [
            'username' => 'testuser',
            'password' => 'password123',
        ]);

        $response->assertSessionHasErrors();
        $this->assertGuest();
    }

    public function test_authenticated_user_can_logout()
    {
        $user = User::create([
            'username' => 'testuser',
            'password_hash' => bcrypt('password123'),
            'name' => 'Test User',
            'role' => 'Admin',
            'is_active' => true,
        ]);

        $this->actingAs($user);
        $response = $this->post('/logout');

        $response->assertRedirect('/login');
        $this->assertGuest();
    }

    public function test_unauthenticated_user_cannot_access_dashboard()
    {
        $response = $this->get('/dashboard');
        $response->assertRedirect('/login');
    }

    public function test_unauthenticated_user_cannot_access_tickets()
    {
        $response = $this->get('/tickets');
        $response->assertRedirect('/login');
    }
}
