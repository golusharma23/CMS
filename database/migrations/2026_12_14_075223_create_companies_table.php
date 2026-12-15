<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('companies', function (Blueprint $table) {
            $table->id();
            $table->string('name', 150);
            $table->string('company_code', 100)->unique(); // Unique code for company portal / URL
            $table->string('vendor_code', 100)->unique()->nullable();
            $table->string('contact_email', 191)->nullable();
            $table->string('contact_phone', 20)->nullable();

            // Super Admin quota / purchase limits
            $table->unsignedInteger('max_services')->default(5);
            $table->unsignedInteger('max_technicians')->default(10);
            $table->boolean('unlimited_users')->default(true);
            $table->unsignedInteger('max_users')->nullable();

            $table->enum('status', ['active', 'inactive', 'suspended'])->default('active');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('companies');
    }
};
