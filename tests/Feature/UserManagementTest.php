<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class UserManagementTest extends TestCase
{
    use RefreshDatabase;

    protected User $adminUser;
    protected Role $adminRole;

    protected function setUp(): void
    {
        parent::setUp();

        // Seed roles
        $this->adminRole = Role::create(['name' => 'admin', 'guard_name' => 'web']);
        Role::create(['name' => 'customer', 'guard_name' => 'web']);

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

    public function test_guest_cannot_access_users(): void
    {
        $response = $this->get('/users');
        $response->assertRedirect('/login');
    }

    public function test_authenticated_user_can_view_users(): void
    {
        $response = $this->actingAs($this->adminUser)->get('/users');
        $response->assertStatus(200);
        $response->assertSee('Active Users list');
    }

    public function test_authenticated_user_can_fetch_yajra_user_datatable_data(): void
    {
        $response = $this->actingAs($this->adminUser)->getJson('/users', [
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
                    'username',
                    'email',
                    'phone',
                    'role',
                    'status',
                    'action'
                ]
            ]
        ]);
    }

    public function test_user_can_create_user(): void
    {
        $response = $this->actingAs($this->adminUser)->post('/users', [
            'name' => 'New User',
            'username' => 'newuser',
            'email' => 'new@example.com',
            'phone' => '9876543210',
            'gender' => 'male',
            'status' => 'active',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role' => 'customer',
        ]);

        $response->assertRedirect('/users');
        $this->assertDatabaseHas('users', [
            'email' => 'new@example.com',
            'username' => 'newuser',
        ]);
    }

    public function test_user_can_update_user(): void
    {
        $targetUser = User::create([
            'name' => 'Target User',
            'username' => 'targetuser',
            'email' => 'target@example.com',
            'phone' => '5555555555',
            'password' => bcrypt('password123'),
            'status' => 'active',
        ]);
        $targetUser->assignRole('customer');

        $response = $this->actingAs($this->adminUser)->put("/users/{$targetUser->id}", [
            'name' => 'Updated User',
            'username' => 'updateduser',
            'email' => 'target@example.com',
            'phone' => '5555555555',
            'gender' => 'female',
            'status' => 'inactive',
            'role' => 'customer',
        ]);

        $response->assertRedirect('/users');
        $this->assertDatabaseHas('users', [
            'id' => $targetUser->id,
            'name' => 'Updated User',
            'status' => 'inactive',
        ]);
    }

    public function test_user_can_soft_delete_user(): void
    {
        $targetUser = User::create([
            'name' => 'To Delete',
            'username' => 'todelete',
            'email' => 'todelete@example.com',
            'phone' => '9999999999',
            'password' => bcrypt('password123'),
        ]);

        $response = $this->actingAs($this->adminUser)->delete("/users/{$targetUser->id}");

        $response->assertRedirect('/users');
        $this->assertSoftDeleted('users', [
            'id' => $targetUser->id,
        ]);
    }

    public function test_user_can_restore_user(): void
    {
        $targetUser = User::create([
            'name' => 'To Restore',
            'username' => 'torestore',
            'email' => 'torestore@example.com',
            'phone' => '8888888888',
            'password' => bcrypt('password123'),
        ]);
        $targetUser->delete();

        $response = $this->actingAs($this->adminUser)->patch("/users/{$targetUser->id}/restore");

        $response->assertRedirect('/users/trash');
        $this->assertDatabaseHas('users', [
            'id' => $targetUser->id,
            'deleted_at' => null,
        ]);
    }

    public function test_user_can_force_delete_user(): void
    {
        $targetUser = User::create([
            'name' => 'To Purge',
            'username' => 'topurge',
            'email' => 'topurge@example.com',
            'phone' => '7777777777',
            'password' => bcrypt('password123'),
        ]);

        $response = $this->actingAs($this->adminUser)->delete("/users/{$targetUser->id}/force-delete");

        $response->assertRedirect('/users/trash');
        $this->assertDatabaseMissing('users', [
            'id' => $targetUser->id,
        ]);
    }

    public function test_user_can_toggle_user_status(): void
    {
        $targetUser = User::create([
            'name' => 'Status User',
            'username' => 'statususer',
            'email' => 'status@example.com',
            'phone' => '6666666666',
            'password' => bcrypt('password123'),
            'status' => 'active',
        ]);

        $response = $this->actingAs($this->adminUser)->patch("/users/{$targetUser->id}/toggle-status");

        $response->assertRedirect('/users');
        $this->assertDatabaseHas('users', [
            'id' => $targetUser->id,
            'status' => 'inactive',
        ]);
    }

    public function test_user_can_execute_bulk_soft_delete(): void
    {
        $u1 = User::create(['name' => 'B1', 'username' => 'b1', 'email' => 'b1@example.com', 'phone' => '111', 'password' => 'pwd']);
        $u2 = User::create(['name' => 'B2', 'username' => 'b2', 'email' => 'b2@example.com', 'phone' => '222', 'password' => 'pwd']);

        $response = $this->actingAs($this->adminUser)->post('/users/bulk-action', [
            'action' => 'delete',
            'ids' => [$u1->id, $u2->id],
        ]);

        $response->assertRedirect();
        $this->assertSoftDeleted('users', ['id' => $u1->id]);
        $this->assertSoftDeleted('users', ['id' => $u2->id]);
    }

    public function test_user_can_execute_bulk_restore(): void
    {
        $u1 = User::create(['name' => 'BR1', 'username' => 'br1', 'email' => 'br1@example.com', 'phone' => '1111', 'password' => 'pwd']);
        $u2 = User::create(['name' => 'BR2', 'username' => 'br2', 'email' => 'br2@example.com', 'phone' => '2222', 'password' => 'pwd']);
        $u1->delete();
        $u2->delete();

        $response = $this->actingAs($this->adminUser)->post('/users/bulk-action', [
            'action' => 'restore',
            'ids' => [$u1->id, $u2->id],
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('users', ['id' => $u1->id, 'deleted_at' => null]);
        $this->assertDatabaseHas('users', ['id' => $u2->id, 'deleted_at' => null]);
    }

    public function test_user_can_execute_bulk_force_delete(): void
    {
        $u1 = User::create(['name' => 'BF1', 'username' => 'bf1', 'email' => 'bf1@example.com', 'phone' => '11111', 'password' => 'pwd']);
        $u2 = User::create(['name' => 'BF2', 'username' => 'bf2', 'email' => 'bf2@example.com', 'phone' => '22222', 'password' => 'pwd']);

        $response = $this->actingAs($this->adminUser)->post('/users/bulk-action', [
            'action' => 'force-delete',
            'ids' => [$u1->id, $u2->id],
        ]);

        $response->assertRedirect();
        $this->assertDatabaseMissing('users', ['id' => $u1->id]);
        $this->assertDatabaseMissing('users', ['id' => $u2->id]);
    }
}
