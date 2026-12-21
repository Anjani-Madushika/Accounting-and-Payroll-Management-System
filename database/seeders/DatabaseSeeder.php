<?php

namespace Database\Seeders;

use App\Models\Company;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            SuperAdminSeeder::class,
            PermissionSeeder::class,
        ]);

        $company = Company::firstOrCreate(
            ['name' => 'LedgerFlow Demo Company'],
            [
                'registration_number' => 'PV-00001',
                'email' => 'admin@company.com',
                'phone' => '+94 11 234 5678',
                'address' => 'Colombo 03, Sri Lanka',
                'status' => 'ACTIVE',
            ]
        );

        User::updateOrCreate(
            ['email' => 'admin@company.com'],
            [
                'company_id' => $company->id,
                'name' => 'System Admin',
                'username' => 'systemadmin',
                'phone' => '+94 77 000 0001',
                'password' => Hash::make('admin123'),
                'role' => 'ADMIN',
                'status' => 'ACTIVE',
            ]
        );
    }
}
