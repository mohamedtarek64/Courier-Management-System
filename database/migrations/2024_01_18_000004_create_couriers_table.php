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
        Schema::create('couriers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->enum('vehicle_type', ['motorcycle', 'car', 'van']);
            $table->string('vehicle_number');
            $table->string('license_number');
            $table->foreignId('zone_id')->nullable()->constrained('zones');
            $table->integer('max_daily_capacity')->default(20);
            $table->boolean('is_available')->default(true);
            $table->integer('current_load')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('couriers');
    }
};
