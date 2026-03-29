<?php

namespace Tests\Feature;

use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Create required roles in the database.
     */
    protected function createRoles(): void
    {
        foreach (['admin', 'doctor', 'nurse', 'bhw'] as $roleName) {
            Role::firstOrCreate(
                ['name' => $roleName],
                ['display_name' => ucfirst($roleName)]
            );
        }
    }

    /**
     * Create a user and attach the given role.
     */
    protected function createUserWithRole(string $roleName = 'nurse', array $overrides = []): User
    {
        $this->createRoles();
        $role = Role::where('name', $roleName)->first();

        $user = User::factory()->create($overrides);
        $user->roles()->attach($role);

        return $user;
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $response = $this->get('/dashboard');

        $response->assertRedirect('/login');
    }

    public function test_user_can_view_login_page(): void
    {
        $response = $this->get('/login');

        $response->assertStatus(200);
    }

    public function test_user_can_authenticate_with_valid_credentials(): void
    {
        $user = $this->createUserWithRole('nurse', [
            'password' => bcrypt('correct-password'),
        ]);

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'correct-password',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect(route('dashboard', absolute: false));
    }

    public function test_user_cannot_authenticate_with_invalid_password(): void
    {
        $user = $this->createUserWithRole('nurse', [
            'password' => bcrypt('correct-password'),
        ]);

        $this->post('/login', [
            'email' => $user->email,
            'password' => 'wrong-password',
        ]);

        $this->assertGuest();
    }

    public function test_user_can_logout(): void
    {
        $user = $this->createUserWithRole();

        $response = $this->actingAs($user)->post('/logout');

        $this->assertGuest();
        $response->assertRedirect('/');
    }

    public function test_user_can_register(): void
    {
        $this->createRoles();

        $response = $this->post('/register', [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', ['email' => 'test@example.com']);
    }

    public function test_authenticated_user_can_access_dashboard(): void
    {
        $user = $this->createUserWithRole();

        $response = $this->actingAs($user)->get('/dashboard');

        $response->assertStatus(200);
    }
}
