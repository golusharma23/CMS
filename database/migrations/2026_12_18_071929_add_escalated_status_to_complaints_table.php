<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (Schema::hasTable('complaints')) {
            DB::statement("ALTER TABLE complaints MODIFY COLUMN status ENUM('pending','forwarded','escalated','in_progress','resolved','reopened','closed') NOT NULL DEFAULT 'pending'");
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('complaints')) {
            DB::table('complaints')->where('status', 'escalated')->update(['status' => 'forwarded']);
            DB::statement("ALTER TABLE complaints MODIFY COLUMN status ENUM('pending','forwarded','in_progress','resolved','reopened','closed') NOT NULL DEFAULT 'pending'");
        }
    }
};