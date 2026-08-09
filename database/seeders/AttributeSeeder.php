<?php

namespace Database\Seeders;

use App\Models\Attribute;
use App\Models\AttributeValue;
use App\Models\User;
use Illuminate\Database\Seeder;

class AttributeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admin = User::where('email', 'admin@buyora.test')->first() ?? User::first();
        $adminId = $admin ? $admin->id : null;

        $attributes = [
            [
                'name' => 'Color',
                'status' => 'active',
                'values' => ['Red', 'Blue', 'Green', 'White', 'Black']
            ],
            [
                'name' => 'Size',
                'status' => 'active',
                'values' => ['S', 'M', 'L', 'XL', 'XXL']
            ]
        ];

        foreach ($attributes as $attr) {
            $attribute = Attribute::firstOrCreate(
                ['name' => $attr['name']],
                [
                    'status' => $attr['status'],
                    'created_by' => $adminId,
                ]
            );

            foreach ($attr['values'] as $valueVal) {
                AttributeValue::firstOrCreate(
                    [
                        'attribute_id' => $attribute->id,
                        'value' => $valueVal
                    ],
                    [
                        'created_by' => $adminId,
                    ]
                );
            }
        }
    }
}
