<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $permissions = [
            // Dashboard
            'view-dashboard',

            // Categories
            'view-categories',
            'create-categories',
            'edit-categories',
            'delete-categories',

            // Brands
            'view-brands',
            'create-brands',
            'edit-brands',
            'delete-brands',

            // Taxes
            'view-taxes',
            'create-taxes',
            'edit-taxes',
            'delete-taxes',

            // Commissions
            'view-commissions',
            'create-commissions',
            'edit-commissions',
            'delete-commissions',

            // Users
            'view-users',
            'create-users',
            'edit-users',
            'delete-users',

            // Roles
            'view-roles',
            'create-roles',
            'edit-roles',
            'delete-roles',

            // Attributes
            'view-attributes',
            'create-attributes',
            'edit-attributes',
            'delete-attributes',

            // Products
            'view-products',
            'create-products',
            'edit-products',
            'delete-products',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate([
                'name' => $permission,
                'guard_name' => 'web',
            ]);
        }

        // Sync all permissions to super-admin role
        $superAdmin = Role::where('name', 'super-admin')->first();
        if ($superAdmin) {
            $superAdmin->syncPermissions($permissions);
        }

        // Sync all permissions to admin role
        $admin = Role::where('name', 'admin')->first();
        if ($admin) {
            $admin->syncPermissions($permissions);
        }
    }
}
