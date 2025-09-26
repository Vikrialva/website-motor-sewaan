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
        // Rename plate_number column to license_plate if it exists
        try {
            if (Schema::hasColumn('motors', 'plate_number') && !Schema::hasColumn('motors', 'license_plate')) {
                DB::statement('ALTER TABLE motors CHANGE plate_number license_plate VARCHAR(255)');
            }
        } catch (\Exception $e) {
            // If there's any issue, just ensure license_plate exists
            if (!Schema::hasColumn('motors', 'license_plate')) {
                Schema::table('motors', function (Blueprint $table) {
                    $table->string('license_plate')->nullable()->after('type_cc');
                });
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Rename back to plate_number if needed
        try {
            if (Schema::hasColumn('motors', 'license_plate') && !Schema::hasColumn('motors', 'plate_number')) {
                DB::statement('ALTER TABLE motors CHANGE license_plate plate_number VARCHAR(255)');
            }
        } catch (\Exception $e) {
            // Ignore errors in rollback
        }
    }
};
