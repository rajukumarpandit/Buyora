<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CategoryManagementTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;

    protected function setUp(): void
    {
        parent::setUp();

        // Seed Roles
        $this->artisan('db:seed', ['--class' => 'RoleSeeder']);

        // Create User
        $this->user = User::factory()->create([
            'phone' => '1234567890',
        ]);
        
        if (class_exists(\Spatie\Permission\Models\Role::class)) {
            $this->user->assignRole('customer');
        }
    }

    public function test_guest_cannot_access_categories(): void
    {
        $response = $this->get('/categories');
        $response->assertRedirect('/login');
    }

    public function test_authenticated_user_can_view_categories(): void
    {
        Category::create([
            'name' => 'Test Category',
            'slug' => 'test-category',
            'status' => 'active',
            'is_featured' => false,
            'created_by' => $this->user->id,
        ]);

        $response = $this->actingAs($this->user)->get('/categories');

        $response->assertStatus(200);
        $response->assertSee('categoriesTable');
    }

    public function test_user_can_create_category(): void
    {
        $response = $this->actingAs($this->user)->post('/categories', [
            'name' => 'New Electronics',
            'status' => 'active',
            'is_featured' => true,
        ]);

        $response->assertRedirect('/categories');
        $this->assertDatabaseHas('categories', [
            'name' => 'New Electronics',
            'slug' => 'new-electronics',
            'status' => 'active',
            'is_featured' => true,
            'created_by' => $this->user->id,
        ]);
    }

    public function test_user_can_update_category(): void
    {
        $category = Category::create([
            'name' => 'Old Name',
            'slug' => 'old-name',
            'status' => 'inactive',
            'is_featured' => false,
            'created_by' => $this->user->id,
        ]);

        $response = $this->actingAs($this->user)->put("/categories/{$category->id}", [
            'name' => 'Updated Name',
            'status' => 'active',
            'is_featured' => true,
        ]);

        $response->assertRedirect('/categories');
        $this->assertDatabaseHas('categories', [
            'id' => $category->id,
            'name' => 'Updated Name',
            'slug' => 'updated-name',
            'status' => 'active',
            'is_featured' => true,
        ]);
    }

    public function test_user_can_delete_category(): void
    {
        $category = Category::create([
            'name' => 'To Delete',
            'slug' => 'to-delete',
            'status' => 'active',
            'is_featured' => false,
            'created_by' => $this->user->id,
        ]);

        $response = $this->actingAs($this->user)->delete("/categories/{$category->id}");

        $response->assertRedirect('/categories');
        $this->assertSoftDeleted('categories', [
            'id' => $category->id,
        ]);
    }

    public function test_user_can_toggle_category_status(): void
    {
        $category = Category::create([
            'name' => 'Toggle Status',
            'slug' => 'toggle-status',
            'status' => 'active',
            'is_featured' => false,
            'created_by' => $this->user->id,
        ]);

        $response = $this->actingAs($this->user)->patch("/categories/{$category->id}/toggle-status");

        $response->assertRedirect('/categories');
        $this->assertDatabaseHas('categories', [
            'id' => $category->id,
            'status' => 'inactive',
        ]);
    }

    public function test_user_can_toggle_category_featured(): void
    {
        $category = Category::create([
            'name' => 'Toggle Featured',
            'slug' => 'toggle-featured',
            'status' => 'active',
            'is_featured' => false,
            'created_by' => $this->user->id,
        ]);

        $response = $this->actingAs($this->user)->patch("/categories/{$category->id}/toggle-featured");

        $response->assertRedirect('/categories');
        $this->assertDatabaseHas('categories', [
            'id' => $category->id,
            'is_featured' => true,
        ]);
    }

    public function test_user_can_view_create_page(): void
    {
        $response = $this->actingAs($this->user)->get('/categories/create');
        $response->assertStatus(200);
        $response->assertSee('Add Category');
    }

    public function test_user_can_view_edit_page(): void
    {
        $category = Category::create([
            'name' => 'To Edit',
            'slug' => 'to-edit',
            'status' => 'active',
            'is_featured' => false,
            'created_by' => $this->user->id,
        ]);

        $response = $this->actingAs($this->user)->get("/categories/{$category->id}/edit");
        $response->assertStatus(200);
        $response->assertSee('Edit Category');
        $response->assertSee('To Edit');
    }

    public function test_authenticated_user_can_fetch_yajra_datatable_data(): void
    {
        Category::create([
            'name' => 'DataTable Category',
            'slug' => 'datatable-category',
            'status' => 'active',
            'is_featured' => false,
            'created_by' => $this->user->id,
        ]);

        $response = $this->actingAs($this->user)->getJson('/categories', [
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
                    'slug',
                    'status',
                    'is_featured',
                    'created_by',
                    'image',
                    'action'
                ]
            ]
        ]);
        
        $response->assertJsonFragment([
            'name' => 'DataTable Category',
            'slug' => 'datatable-category',
        ]);
    }

    public function test_user_can_view_trash_page(): void
    {
        $response = $this->actingAs($this->user)->get('/categories/trash');
        $response->assertStatus(200);
        $response->assertSee('Recycle Bin');
    }

    public function test_user_can_fetch_yajra_trash_datatable_data(): void
    {
        $category = Category::create([
            'name' => 'Trashed Category',
            'slug' => 'trashed-category',
            'status' => 'active',
            'is_featured' => false,
            'created_by' => $this->user->id,
        ]);
        $category->delete();

        $response = $this->actingAs($this->user)->getJson('/categories/trash', [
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
                    'deleted_at',
                    'created_by',
                    'image',
                    'action'
                ]
            ]
        ]);

        $response->assertJsonFragment([
            'name' => 'Trashed Category',
        ]);
    }

    public function test_user_can_restore_category(): void
    {
        $category = Category::create([
            'name' => 'To Restore',
            'slug' => 'to-restore',
            'status' => 'active',
            'is_featured' => false,
            'created_by' => $this->user->id,
        ]);
        $category->delete();

        $response = $this->actingAs($this->user)->patch("/categories/{$category->id}/restore");

        $response->assertRedirect('/categories/trash');
        $this->assertDatabaseHas('categories', [
            'id' => $category->id,
            'deleted_at' => null,
        ]);
    }

    public function test_user_can_force_delete_category(): void
    {
        $category = Category::create([
            'name' => 'To Purge',
            'slug' => 'to-purge',
            'status' => 'active',
            'is_featured' => false,
            'created_by' => $this->user->id,
        ]);

        $response = $this->actingAs($this->user)->delete("/categories/{$category->id}/force-delete");

        $response->assertRedirect('/categories/trash');
        $this->assertDatabaseMissing('categories', [
            'id' => $category->id,
        ]);
    }

    public function test_user_can_execute_bulk_soft_delete(): void
    {
        $c1 = Category::create([
            'name' => 'Bulk 1',
            'slug' => 'bulk-1',
            'status' => 'active',
            'created_by' => $this->user->id,
        ]);
        $c2 = Category::create([
            'name' => 'Bulk 2',
            'slug' => 'bulk-2',
            'status' => 'active',
            'created_by' => $this->user->id,
        ]);

        $response = $this->actingAs($this->user)->post('/categories/bulk-action', [
            'action' => 'delete',
            'ids' => [$c1->id, $c2->id],
        ]);

        $response->assertRedirect();
        $this->assertSoftDeleted('categories', ['id' => $c1->id]);
        $this->assertSoftDeleted('categories', ['id' => $c2->id]);
    }

    public function test_user_can_execute_bulk_restore(): void
    {
        $c1 = Category::create(['name' => 'R1', 'slug' => 'r-1', 'status' => 'active', 'created_by' => $this->user->id]);
        $c2 = Category::create(['name' => 'R2', 'slug' => 'r-2', 'status' => 'active', 'created_by' => $this->user->id]);
        $c1->delete();
        $c2->delete();

        $response = $this->actingAs($this->user)->post('/categories/bulk-action', [
            'action' => 'restore',
            'ids' => [$c1->id, $c2->id],
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('categories', ['id' => $c1->id, 'deleted_at' => null]);
        $this->assertDatabaseHas('categories', ['id' => $c2->id, 'deleted_at' => null]);
    }

    public function test_user_can_execute_bulk_force_delete(): void
    {
        $c1 = Category::create(['name' => 'F1', 'slug' => 'f-1', 'status' => 'active', 'created_by' => $this->user->id]);
        $c2 = Category::create(['name' => 'F2', 'slug' => 'f-2', 'status' => 'active', 'created_by' => $this->user->id]);

        $response = $this->actingAs($this->user)->post('/categories/bulk-action', [
            'action' => 'force-delete',
            'ids' => [$c1->id, $c2->id],
        ]);

        $response->assertRedirect();
        $this->assertDatabaseMissing('categories', ['id' => $c1->id]);
        $this->assertDatabaseMissing('categories', ['id' => $c2->id]);
    }
}
