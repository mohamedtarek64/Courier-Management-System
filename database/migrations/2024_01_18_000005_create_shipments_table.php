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
        Schema::create('shipments', function (Blueprint $table) {
            $table->id();
            $table->string('tracking_number')->unique();
            $table->foreignId('customer_id')->constrained('customers');
            $table->foreignId('branch_id')->constrained('branches');
            
            $table->string('recipient_name');
            $table->string('recipient_phone');
            $table->text('recipient_address');
            $table->foreignId('recipient_zone_id')->constrained('zones');
            
            $table->enum('shipment_type', ['standard', 'express', 'same_day'])->default('standard');
            $table->enum('content_type', ['documents', 'fragile', 'valuable', 'standard'])->default('standard');
            
            $table->decimal('weight', 10, 2)->default(0);
            $table->decimal('declared_value', 10, 2)->default(0);
            
            $table->enum('payment_method', ['prepaid', 'cod'])->default('cod');
            $table->decimal('cod_amount', 10, 2)->default(0);
            $table->decimal('shipping_cost', 10, 2)->default(0);
            $table->decimal('cod_fee', 10, 2)->default(0);
            $table->decimal('total_amount', 10, 2)->default(0);
            
            $table->enum('status', [
                'pending', 'assigned', 'picked_up', 'in_transit', 
                'at_branch', 'out_for_delivery', 'delivered', 
                'failed', 'returned', 'cancelled'
            ])->default('pending');
            
            $table->foreignId('assigned_courier_id')->nullable()->constrained('users');
            $table->foreignId('delivery_courier_id')->nullable()->constrained('users');
            
            $table->timestamp('pickup_date')->nullable();
            $table->timestamp('delivery_date')->nullable();
            
            $table->text('notes')->nullable();
            $table->text('special_instructions')->nullable();
            
            $table->foreignId('created_by')->constrained('users');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('shipments');
    }
};
