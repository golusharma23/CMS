<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('services')) {
            Schema::table('services', function (Blueprint $table) {
                if (!Schema::hasColumn('services', 'category')) {
                    $table->string('category', 120)->nullable();
                }
                if (!Schema::hasColumn('services', 'sla_hours')) {
                    $table->unsignedInteger('sla_hours')->nullable();
                }
                if (!Schema::hasColumn('services', 'info_hint')) {
                    $table->string('info_hint', 255)->nullable();
                }
                if (!Schema::hasColumn('services', 'status')) {
                    $table->string('status', 30)->default('active');
                }
            });
        }
    }

    public function down(): void
    {
        // Non-destructive
    }
};