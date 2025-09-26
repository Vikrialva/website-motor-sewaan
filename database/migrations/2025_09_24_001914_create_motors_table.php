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
        Schema::create('motors', function (Blueprint $table) {
            $table->id();
            $table->foreignId('owner_id')->constrained('users')->onDelete('cascade');
            $table->string('brand');
            $table->enum('type_cc', ['100', '125', '150']);
            $table->string('plate_number')->unique();
            $table->enum('status', ['pending', 'verified', 'available', 'rented', 'maintenance'])->default('pending');
            $table->string('photo')->nullable();
            $table->text('documents')->nullable(); // JSON untuk menyimpan dokumen
            $table->decimal('base_price', 10, 2)->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('motors');
    }
};
