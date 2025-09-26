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
        Schema::table('motors', function (Blueprint $table) {
            // Add missing columns that are used in views and controllers
            $table->string('model')->after('brand');
            $table->year('year')->after('model');
            $table->string('license_plate')->after('year'); // rename from plate_number
            $table->text('rejection_reason')->nullable()->after('documents');
            
            // Update status enum to include 'rejected'
            $table->enum('status', ['pending', 'verified', 'rejected', 'available', 'rented', 'maintenance'])
                  ->default('pending')
                  ->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('motors', function (Blueprint $table) {
            $table->dropColumn(['model', 'year', 'license_plate', 'rejection_reason']);
            
            // Revert status enum
            $table->enum('status', ['pending', 'verified', 'available', 'rented', 'maintenance'])
                  ->default('pending')
                  ->change();
        });
    }
};
