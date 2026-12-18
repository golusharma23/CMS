<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (Schema::hasTable('users')) {
            Schema::table('users', function (Blueprint $table) {
                if (! Schema::hasColumn('users', 'employee_id')) {
                    $table->string('employee_id', 60)->nullable()->after('email');
                }
            });

            $hasIndex = collect(DB::select("SHOW INDEX FROM users WHERE Key_name = 'users_company_employee_id_unique'"))->isNotEmpty();
            if (! $hasIndex) {
                Schema::table('users', function (Blueprint $table) {
                    $table->unique(['company_id', 'employee_id'], 'users_company_employee_id_unique');
                });
            }
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('users')) {
            $hasIndex = collect(DB::select("SHOW INDEX FROM users WHERE Key_name = 'users_company_employee_id_unique'"))->isNotEmpty();
            if ($hasIndex) {
                Schema::table('users', function (Blueprint $table) {
                    $table->dropUnique('users_company_employee_id_unique');
                });
            }

            if (Schema::hasColumn('users', 'employee_id')) {
                Schema::table('users', function (Blueprint $table) {
                    $table->dropColumn('employee_id');
                });
            }
        }
    }
};