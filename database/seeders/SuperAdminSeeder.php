<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class SuperAdminSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'superadmin@coreledger.com'],
            [
                'name'       => 'Super Admin',
                'username'   => 'superadmin',
                'phone'      => '+94 11 000 0000',
                'password'   => Hash::make('password123'),
                'role'       => 'SUPER_ADMIN',
                'status'     => 'ACTIVE',
                'company_id' => null,
            ]
        );
    }
}
