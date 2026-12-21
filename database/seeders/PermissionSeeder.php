<?php

namespace Database\Seeders;

use App\Models\Permission;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PermissionSeeder extends Seeder
{
    public function run(): void
    {
        foreach (Permission::defaultDefinitions() as $def) {
            $permission = Permission::updateOrCreate(
                ['name' => $def['name']],
                [
                    'label' => $def['label'],
                    'module' => $def['module'],
                    'description' => $def['description'],
                ]
            );

            foreach ($def['roles'] as $role) {
                DB::table('role_permissions')->insertOrIgnore([
                    'role' => $role,
                    'permission_id' => $permission->id,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }
}
