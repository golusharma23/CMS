<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('employee_services')) {
            Schema::create('employee_services', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('user_id');
                $table->unsignedBigInteger('service_id');
                $table->timestamps();
                $table->unique(['user_id', 'service_id']);
            });
        }

        if (Schema::hasTable('services')) {
            Schema::table('services', function (Blueprint $table) {
                if (!Schema::hasColumn('services', 'category')) {
                    $table->string('category', 100)->nullable();
                }
                if (!Schema::hasColumn('services', 'status')) {
                    $table->string('status', 30)->default('active');
                }
            });
        }

        if (Schema::hasTable('users')) {
            Schema::table('users', function (Blueprint $table) {
                if (!Schema::hasColumn('users', 'phone')) {
                    $table->string('phone', 30)->nullable();
                }
                if (!Schema::hasColumn('users', 'designation')) {
                    $table->string('designation', 120)->nullable();
                }
                if (!Schema::hasColumn('users', 'department')) {
                    $table->string('department', 120)->nullable();
                }
                if (!Schema::hasColumn('users', 'bio')) {
                    $table->text('bio')->nullable();
                }
                if (!Schema::hasColumn('users', 'avatar')) {
                    $table->string('avatar')->nullable();
                }
                if (!Schema::hasColumn('users', 'status')) {
                    $table->string('status', 30)->default('active');
                }
            });
        }

        if (Schema::hasTable('complaints')) {
            Schema::table('complaints', function (Blueprint $table) {
                if (!Schema::hasColumn('complaints', 'escalation_note')) {
                    $table->text('escalation_note')->nullable();
                }
                if (!Schema::hasColumn('complaints', 'admin_note')) {
                    $table->text('admin_note')->nullable();
                }
                if (!Schema::hasColumn('complaints', 'activity_log')) {
                    $table->longText('activity_log')->nullable();
                }
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('employee_services');
    }
};