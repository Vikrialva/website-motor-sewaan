<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Drop dan recreate kolom status dengan enum yang benar
        DB::statement("ALTER TABLE motors MODIFY COLUMN status ENUM('pending', 'verified', 'available', 'rented', 'maintenance', 'return_requested') DEFAULT 'pending'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement("ALTER TABLE motors MODIFY COLUMN status ENUM('pending', 'verified', 'available', 'rented', 'maintenance') DEFAULT 'pending'");
    }
};
