<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('companies', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->nullable();
            $table->string('phone')->nullable();
            $table->string('address')->nullable();
            $table->enum('status', ['ACTIVE', 'INACTIVE'])->default('ACTIVE');
            $table->timestamps();
        });

        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('company_id')
                ->nullable()
                ->after('id')
                ->constrained('companies')
                ->cascadeOnDelete();
        });

        // Ensure any pre-existing users are assigned to a default company
        if (DB::table('users')->whereNull('company_id')->exists()) {
            $companyId = DB::table('companies')->insertGetId([
                'name' => 'Default Company',
                'email' => 'admin@company.com',
                'status' => 'ACTIVE',
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            DB::table('users')->whereNull('company_id')->update([
                'company_id' => $companyId,
            ]);
        }

        // Allow general staff/user role in addition to ADMIN, ACCOUNTANT, HR
        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('ADMIN', 'ACCOUNTANT', 'HR', 'USER') NOT NULL DEFAULT 'ACCOUNTANT'");
        } else {
            Schema::table('users', function (Blueprint $table) {
                $table->enum('role', ['ADMIN', 'ACCOUNTANT', 'HR', 'USER'])->default('ACCOUNTANT')->change();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (DB::getDriverName() === 'mysql') {
            DB::table('users')->where('role', 'USER')->update(['role' => 'ACCOUNTANT']);
            DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('ADMIN', 'ACCOUNTANT', 'HR') NOT NULL DEFAULT 'ACCOUNTANT'");
        } else {
            Schema::table('users', function (Blueprint $table) {
                $table->enum('role', ['ADMIN', 'ACCOUNTANT', 'HR'])->default('ACCOUNTANT')->change();
            });
        }

        Schema::table('users', function (Blueprint $table) {
            $table->dropConstrainedForeignId('company_id');
        });

        Schema::dropIfExists('companies');
    }
};
