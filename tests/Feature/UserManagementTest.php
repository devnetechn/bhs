<?php

namespace Tests\Feature;

use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function createRoles(): void
    {
        foreach (['admin', 'doctor', 'nurse', 'bhw'] as $roleName) {
            Role::firstOrCreate(
                ['name' => $roleName],
                ['display_name' => ucfirst($roleName)]
            );
        }
    }

    protected function createAdmin(array $overrides = []): User
    {
        $this->createRoles();
        $user = User::factory()->create($overrides);
        $user->roles()->attach(Role::where('name', 'admin')->first());

        return $user;
    }

    protected function createNonAdmin(array $overrides = []): User
    {
        $this->createRoles();
        $user = User::factory()->create($overrides);
        $user->roles()->attach(Role::where('name', 'nurse')->first());

        return $user;
    }

    public function test_admin_can_view_user_list(): void
    {
        $admin = $this->createAdmin();

        $response = $this->actingAs($admin)->get(route('admin.users.index'));

        $response->assertStatus(200);
    }

    public function test_admin_can_create_a_user_with_role(): void
    {
        $admin = $this->createAdmin();
        $doctorRole = Role::where('name', 'doctor')->first();

        $response = $this->actingAs($admin)->post(route('admin.users.store'), [
            'name' => 'Dr. Juan Dela Cruz',
            'email' => 'juan@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'phone' => '09171234567',
            'license_number' => 'PRC-12345',
            'position' => 'Municipal Health Officer',
            'roles' => [$doctorRole->id],
            'is_active' => true,
        ]);

        $response->assertRedirect(route('admin.users.index'));
        $this->assertDatabaseHas('users', [
            'email' => 'juan@example.com',
            'name' => 'Dr. Juan Dela Cruz',
        ]);

        $newUser = User::where('email', 'juan@example.com')->first();
        $this->assertTrue($newUser->hasRole('doctor'));
    }

    public function test_admin_can_update_a_user(): void
    {
        $admin = $this->createAdmin();
        $nurseRole = Role::where('name', 'nurse')->first();
        $targetUser = User::factory()->create(['name' => 'Old Name']);
        $targetUser->roles()->attach($nurseRole);

        $response = $this->actingAs($admin)->put(route('admin.users.update', $targetUser), [
            'name' => 'Updated Name',
            'email' => $targetUser->email,
            'phone' => '09181234567',
            'license_number' => null,
            'position' => 'Senior Nurse',
            'roles' => [$nurseRole->id],
            'is_active' => true,
        ]);

        $response->assertRedirect(route('admin.users.index'));
        $this->assertDatabaseHas('users', [
            'id' => $targetUser->id,
            'name' => 'Updated Name',
            'position' => 'Senior Nurse',
        ]);
    }

    public function test_admin_can_soft_delete_a_user(): void
    {
        $admin = $this->createAdmin();
        $targetUser = User::factory()->create();
        $nurseRole = Role::where('name', 'nurse')->first();
        $targetUser->roles()->attach($nurseRole);

        $response = $this->actingAs($admin)->delete(route('admin.users.destroy', $targetUser));

        $response->assertRedirect(route('admin.users.index'));
        $this->assertSoftDeleted('users', ['id' => $targetUser->id]);
    }

    public function test_admin_can_restore_a_deleted_user(): void
    {
        $admin = $this->createAdmin();
        $targetUser = User::factory()->create();
        $nurseRole = Role::where('name', 'nurse')->first();
        $targetUser->roles()->attach($nurseRole);
        $targetUser->delete();

        // Verify the user is soft-deleted first
        $this->assertSoftDeleted('users', ['id' => $targetUser->id]);

        $response = $this->actingAs($admin)->post(route('admin.users.restore', $targetUser->id));

        $response->assertRedirect(route('admin.users.index'));
        $this->assertDatabaseHas('users', [
            'id' => $targetUser->id,
            'deleted_at' => null,
        ]);
    }

    public function test_non_admin_cannot_access_user_management(): void
    {
        $nurse = $this->createNonAdmin();

        $response = $this->actingAs($nurse)->get(route('admin.users.index'));

        $response->assertStatus(403);
    }

    public function test_non_admin_cannot_create_user(): void
    {
        $nurse = $this->createNonAdmin();
        $doctorRole = Role::where('name', 'doctor')->first();

        $response = $this->actingAs($nurse)->post(route('admin.users.store'), [
            'name' => 'Unauthorized User',
            'email' => 'unauthorized@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'roles' => [$doctorRole->id],
        ]);

        $response->assertStatus(403);
    }

    public function test_admin_cannot_delete_own_account(): void
    {
        $admin = $this->createAdmin();

        $response = $this->actingAs($admin)->delete(route('admin.users.destroy', $admin));

        $response->assertRedirect();
        $response->assertSessionHas('error');
        $this->assertDatabaseHas('users', [
            'id' => $admin->id,
            'deleted_at' => null,
        ]);
    }
}
