<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('company_id')->nullable()->after('id')->constrained('companies')->nullOnDelete();
            $table->foreignId('service_id')->nullable()->after('company_id')->constrained('services')->nullOnDelete();
            $table->enum('role', ['super_admin', 'company_admin', 'staff', 'user'])->default('user')->after('email');
            $table->string('mobile', 20)->nullable()->after('role');
            $table->string('vendor_id', 100)->nullable()->after('mobile');
            $table->enum('status', ['active', 'inactive', 'blocked'])->default('active')->after('vendor_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['company_id']);
            $table->dropForeign(['service_id']);
            $table->dropColumn(['company_id', 'service_id', 'role', 'mobile', 'vendor_id', 'status']);
        });
    }
};
