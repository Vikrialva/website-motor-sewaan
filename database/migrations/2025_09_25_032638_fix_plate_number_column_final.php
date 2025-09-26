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
            // Check if plate_number column exists and drop it
            if (Schema::hasColumn('motors', 'plate_number')) {
                // First, remove any unique constraint if exists
                try {
                    $table->dropUnique('motors_plate_number_unique');
                } catch (\Exception $e) {
                    // Ignore if constraint doesn't exist
                }
                
                // Then drop the column
                $table->dropColumn('plate_number');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('motors', function (Blueprint $table) {
            if (!Schema::hasColumn('motors', 'plate_number')) {
                $table->string('plate_number')->nullable()->after('type_cc');
            }
        });
    }
};
