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
        Schema::create('delivery_attempts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('shipment_id')->constrained('shipments')->onDelete('cascade');
            $table->foreignId('courier_id')->constrained('users');
            $table->timestamp('attempt_date');
            $table->enum('status', ['success', 'customer_not_available', 'wrong_address', 'refused', 'other']);
            $table->text('notes')->nullable();
            $table->string('proof_of_delivery')->nullable(); // Image path
            $table->string('recipient_signature')->nullable(); // Image path
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('delivery_attempts');
    }
};
