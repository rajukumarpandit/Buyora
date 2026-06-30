<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\PermissionRegistrar;

class SuperAdminSeeder extends Seeder
{
    public function run(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        $user = User::updateOrCreate(
            [
                'email' => 'admin@buyora.test',
            ],
            [
                'name'     => 'Super Admin',
                'phone'    => '9999999999',
                'password' => Hash::make('SuperAdmin@1234'),
                'status'   => 'active',
            ]
        );

        if (! $user->hasRole('super-admin')) {
            $user->assignRole('super-admin');
        }
    }
}