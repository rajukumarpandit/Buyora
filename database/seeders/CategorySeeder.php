<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admin = User::where('email', 'admin@buyora.test')->first() ?? User::first();
        $adminId = $admin ? $admin->id : null;

        $categories = [
            [
                'name' => 'Electronics',
                'status' => 'active',
                'is_featured' => true,
            ],
            [
                'name' => 'Mobile Phones',
                'status' => 'active',
                'is_featured' => false,
            ],
            [
                'name' => 'Laptops',
                'status' => 'active',
                'is_featured' => false,
            ],
            [
                'name' => 'Televisions',
                'status' => 'active',
                'is_featured' => false,
            ],
            [
                'name' => 'Cameras',
                'status' => 'active',
                'is_featured' => false,
            ],
            [
                'name' => 'Fashion',
                'status' => 'active',
                'is_featured' => false,
            ],
            [
                'name' => 'Men',
                'status' => 'active',
                'is_featured' => false,
            ],
            [
                'name' => 'Women',
                'status' => 'active',
                'is_featured' => false,
            ],
            [
                'name' => 'Kids',
                'status' => 'active',
                'is_featured' => false,
            ],
        ];

        foreach ($categories as $cat) {
            Category::firstOrCreate(
                ['slug' => Str::slug($cat['name'])],
                [
                    'name' => $cat['name'],
                    'status' => $cat['status'],
                    'is_featured' => $cat['is_featured'],
                    'created_by' => $adminId,
                ]
            );
        }
    }
}
