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
        Schema::create('complaints', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained('companies')->onDelete('cascade');
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('service_id')->nullable()->constrained('services')->nullOnDelete();
            $table->foreignId('technician_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('parent_complaint_id')->nullable()->constrained('complaints')->nullOnDelete();

            $table->enum('complaint_type', ['direct', 'service_based']);
            $table->string('requester_name', 150)->nullable();
            $table->string('requester_email', 191)->nullable();
            $table->string('requester_mobile', 20)->nullable();
            $table->string('vendor_id', 100)->nullable();

            $table->string('subject', 200)->nullable();
            $table->text('description');
            $table->enum('status', ['pending', 'forwarded', 'in_progress', 'resolved', 'reopened', 'closed'])->default('pending');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('complaints');
    }
};
