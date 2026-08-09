<?php

namespace Database\Seeders;

use App\Models\Commission;
use App\Models\User;
use Illuminate\Database\Seeder;

class CommissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admin = User::where('email', 'admin@buyora.test')->first() ?? User::first();
        $adminId = $admin ? $admin->id : null;

        $commissions = [
            [
                'name' => 'Standard Electronics 5%',
                'rate' => 5.00,
                'type' => 'percent',
                'status' => 'active',
            ],
            [
                'name' => 'Standard Apparel 10%',
                'rate' => 10.00,
                'type' => 'percent',
                'status' => 'active',
            ],
            [
                'name' => 'Flat Platform Fee 50',
                'rate' => 50.00,
                'type' => 'flat',
                'status' => 'active',
            ],
        ];

        foreach ($commissions as $commission) {
            Commission::firstOrCreate(
                ['name' => $commission['name']],
                [
                    'rate' => $commission['rate'],
                    'type' => $commission['type'],
                    'status' => $commission['status'],
                    'created_by' => $adminId,
                ]
            );
        }
    }
}
