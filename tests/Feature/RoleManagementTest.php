<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class RoleManagementTest extends TestCase
{
    use RefreshDatabase;

    protected User $adminUser;
    protected Role $adminRole;

    protected function setUp(): void
    {
        parent::setUp();

        // Seed roles
        $this->adminRole = Role::create(['name' => 'admin', 'guard_name' => 'web']);
        Role::create(['name' => 'super-admin', 'guard_name' => 'web']);
        Role::create(['name' => 'customer', 'guard_name' => 'web']);

        // Seed permissions
        Permission::create(['name' => 'view-categories', 'guard_name' => 'web']);
        Permission::create(['name' => 'create-categories', 'guard_name' => 'web']);

        // Create admin user
        $this->adminUser = User::create([
            'name' => 'Admin User',
            'username' => 'adminuser',
            'email' => 'admin@example.com',
            'phone' => '1234567890',
            'password' => bcrypt('password123'),
            'status' => 'active',
        ]);
        $this->adminUser->assignRole($this->adminRole);
    }

    public function test_guest_cannot_access_roles(): void
    {
        $response = $this->get('/roles');
        $response->assertRedirect('/login');
    }

    public function test_authenticated_user_can_view_roles(): void
    {
        $response = $this->actingAs($this->adminUser)->get('/roles');
        $response->assertStatus(200);
        $response->assertSee('Roles');
    }

    public function test_authenticated_user_can_fetch_yajra_roles_datatable_data(): void
    {
        $response = $this->actingAs($this->adminUser)->getJson('/roles', [
            'HTTP_X_REQUESTED_WITH' => 'XMLHttpRequest'
        ]);

        $response->assertStatus(200);
        $response->assertJsonStructure([
            'draw',
            'recordsTotal',
            'recordsFiltered',
            'data' => [
                '*' => [
                    'id',
                    'name',
                    'permissions',
                    'action'
                ]
            ]
        ]);
    }

    public function test_user_can_create_role_with_permissions(): void
    {
        $response = $this->actingAs($this->adminUser)->post('/roles', [
            'name' => 'moderator',
            'permissions' => ['view-categories']
        ]);

        $response->assertRedirect('/roles');
        $this->assertDatabaseHas('roles', [
            'name' => 'moderator'
        ]);

        $newRole = Role::findByName('moderator');
        $this->assertTrue($newRole->hasPermissionTo('view-categories'));
    }

    public function test_user_can_update_role(): void
    {
        $customRole = Role::create(['name' => 'editor', 'guard_name' => 'web']);
        $customRole->givePermissionTo('view-categories');

        $response = $this->actingAs($this->adminUser)->put("/roles/{$customRole->id}", [
            'name' => 'chief-editor',
            'permissions' => ['create-categories']
        ]);

        $response->assertRedirect('/roles');
        $this->assertDatabaseHas('roles', [
            'id' => $customRole->id,
            'name' => 'chief-editor'
        ]);

        $updatedRole = Role::findById($customRole->id);
        $this->assertTrue($updatedRole->hasPermissionTo('create-categories'));
        $this->assertFalse($updatedRole->hasPermissionTo('view-categories'));
    }

    public function test_user_cannot_rename_protected_role(): void
    {
        // Spatie admin role is a protected system role. We keep name but permit permissions sync
        $response = $this->actingAs($this->adminUser)->put("/roles/{$this->adminRole->id}", [
            'name' => 'renamed-admin',
            'permissions' => ['view-categories']
        ]);

        $this->assertDatabaseHas('roles', [
            'id' => $this->adminRole->id,
            'name' => 'admin' // Should remain 'admin'
        ]);
    }

    public function test_user_can_delete_custom_role(): void
    {
        $customRole = Role::create(['name' => 'temporary', 'guard_name' => 'web']);

        $response = $this->actingAs($this->adminUser)->delete("/roles/{$customRole->id}");

        $response->assertRedirect('/roles');
        $this->assertDatabaseMissing('roles', [
            'id' => $customRole->id
        ]);
    }

    public function test_user_cannot_delete_protected_role(): void
    {
        $response = $this->actingAs($this->adminUser)->delete("/roles/{$this->adminRole->id}");

        $response->assertStatus(400); // Bad Request status code returned from controller
        $this->assertDatabaseHas('roles', [
            'id' => $this->adminRole->id
        ]);
    }
}
