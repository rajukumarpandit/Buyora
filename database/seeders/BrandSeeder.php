<?php

namespace Database\Seeders;

use App\Models\Brand;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class BrandSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admin = User::where('email', 'admin@buyora.test')->first() ?? User::first();
        $adminId = $admin ? $admin->id : null;

        $brands = [
            [
                'name' => 'Apple',
                'status' => 'active',
                'is_featured' => true,
            ],
            [
                'name' => 'Samsung',
                'status' => 'active',
                'is_featured' => true,
            ],
            [
                'name' => 'Sony',
                'status' => 'active',
                'is_featured' => true,
            ],
            [
                'name' => 'LG',
                'status' => 'active',
                'is_featured' => false,
            ],
            [
                'name' => 'Nike',
                'status' => 'active',
                'is_featured' => false,
            ],
            [
                'name' => 'Adidas',
                'status' => 'active',
                'is_featured' => false,
            ],
            [
                'name' => 'Dell',
                'status' => 'active',
                'is_featured' => false,
            ],
            [
                'name' => 'Asus',
                'status' => 'active',
                'is_featured' => false,
            ],
        ];

        foreach ($brands as $brand) {
            Brand::firstOrCreate(
                ['slug' => Str::slug($brand['name'])],
                [
                    'name' => $brand['name'],
                    'status' => $brand['status'],
                    'is_featured' => $brand['is_featured'],
                    'created_by' => $adminId,
                ]
            );
        }
    }
}
