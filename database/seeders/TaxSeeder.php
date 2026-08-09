<?php

namespace Database\Seeders;

use App\Models\Tax;
use App\Models\User;
use Illuminate\Database\Seeder;

class TaxSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admin = User::where('email', 'admin@buyora.test')->first() ?? User::first();
        $adminId = $admin ? $admin->id : null;

        $taxes = [
            [
                'name' => 'GST 18%',
                'rate' => 18.00,
                'status' => 'active',
            ],
            [
                'name' => 'VAT 5%',
                'rate' => 5.00,
                'status' => 'active',
            ],
            [
                'name' => 'Zero Tax 0%',
                'rate' => 0.00,
                'status' => 'active',
            ],
        ];

        foreach ($taxes as $tax) {
            Tax::firstOrCreate(
                ['name' => $tax['name']],
                [
                    'rate' => $tax['rate'],
                    'status' => $tax['status'],
                    'created_by' => $adminId,
                ]
            );
        }
    }
}
