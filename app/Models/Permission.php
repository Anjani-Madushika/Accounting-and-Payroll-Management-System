<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Permission extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'label',
        'module',
        'description',
    ];

    /**
     * Default system permissions grouped by module.
     *
     * @return array<int, array{name: string, label: string, module: string, description: string, roles: array<int, string>}>
     */
    public static function defaultDefinitions(): array
    {
        return [
            // Company & Workspace
            [
                'name' => 'company.view',
                'label' => 'View Company Profile',
                'module' => 'Company & Workspace',
                'description' => 'View assigned company details, logo, and status.',
                'roles' => ['ADMIN', 'ACCOUNTANT', 'HR', 'USER', 'EMPLOYEE'],
            ],
            [
                'name' => 'company.update',
                'label' => 'Update Company Profile',
                'module' => 'Company & Workspace',
                'description' => 'Edit company organization profile details.',
                'roles' => ['ADMIN'],
            ],

            // User & Access Control
            [
                'name' => 'users.view',
                'label' => 'View Company Users',
                'module' => 'Users & Access Control',
                'description' => 'View staff accounts belonging to the company.',
                'roles' => ['ADMIN', 'HR'],
            ],
            [
                'name' => 'users.manage',
                'label' => 'Manage Company Users',
                'module' => 'Users & Access Control',
                'description' => 'Create, edit, activate, deactivate, and reset passwords for company users.',
                'roles' => ['ADMIN'],
            ],

            // Accounting & Ledger
            [
                'name' => 'accounting.view',
                'label' => 'View Accounting & Ledger',
                'module' => 'Accounting & Ledger',
                'description' => 'View chart of accounts, journals, and financial balances.',
                'roles' => ['ADMIN', 'ACCOUNTANT'],
            ],
            [
                'name' => 'accounting.manage',
                'label' => 'Manage Journal Entries & Accounts',
                'module' => 'Accounting & Ledger',
                'description' => 'Create and post accounting transactions and manage ledger accounts.',
                'roles' => ['ADMIN', 'ACCOUNTANT'],
            ],

            // Payroll & HR
            [
                'name' => 'payroll.view',
                'label' => 'View Payroll & Employees',
                'module' => 'Payroll & HR',
                'description' => 'View employee records, salary structures, and payslips.',
                'roles' => ['ADMIN', 'ACCOUNTANT', 'HR', 'EMPLOYEE'],
            ],
            [
                'name' => 'payroll.process',
                'label' => 'Process Payroll & Payslips',
                'module' => 'Payroll & HR',
                'description' => 'Run monthly payroll, deductions, EPF/ETF, and approve payslips.',
                'roles' => ['ADMIN', 'HR'],
            ],

            // Reports & Exports
            [
                'name' => 'reports.view',
                'label' => 'View Financial & Payroll Reports',
                'module' => 'Reports & Exports',
                'description' => 'Access profit & loss, balance sheet, and payroll summaries.',
                'roles' => ['ADMIN', 'ACCOUNTANT', 'HR'],
            ],
            [
                'name' => 'reports.export',
                'label' => 'Export Reports (CSV / PDF)',
                'module' => 'Reports & Exports',
                'description' => 'Download CSV and PDF accounting and payroll statements.',
                'roles' => ['ADMIN', 'ACCOUNTANT'],
            ],
        ];
    }

    /**
     * Ensure default permissions and role mappings exist (idempotent).
     */
    public static function syncDefaultsIfEmpty(): void
    {
        if (static::query()->exists()) {
            return;
        }

        foreach (static::defaultDefinitions() as $def) {
            $permission = static::firstOrCreate(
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
