<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('companies')) {
            Schema::table('companies', function (Blueprint $table) {
                if (!Schema::hasColumn('companies', 'logo')) {
                    $table->string('logo')->nullable();
                }
                if (!Schema::hasColumn('companies', 'phone')) {
                    $table->string('phone', 40)->nullable();
                }
                if (!Schema::hasColumn('companies', 'address')) {
                    $table->text('address')->nullable();
                }
                if (!Schema::hasColumn('companies', 'notes')) {
                    $table->text('notes')->nullable();
                }
            });
        }
    }

    public function down(): void
    {
        // Non-destructive
    }
};