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
        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('SUPER_ADMIN', 'ADMIN', 'ACCOUNTANT', 'HR', 'USER', 'EMPLOYEE') NOT NULL DEFAULT 'USER'");
        } else {
            Schema::table('users', function (Blueprint $table) {
                $table->enum('role', ['SUPER_ADMIN', 'ADMIN', 'ACCOUNTANT', 'HR', 'USER', 'EMPLOYEE'])
                    ->default('USER')
                    ->change();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('ADMIN', 'ACCOUNTANT', 'HR', 'USER') NOT NULL DEFAULT 'ACCOUNTANT'");
        } else {
            Schema::table('users', function (Blueprint $table) {
                $table->enum('role', ['ADMIN', 'ACCOUNTANT', 'HR', 'USER'])
                    ->default('ACCOUNTANT')
                    ->change();
            });
        }
    }
};