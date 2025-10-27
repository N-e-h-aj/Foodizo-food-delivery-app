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
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            // Customer (user who placed the order)
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            
            // Customer (user who placed the order)
            $table->foreignId('delivery_id')->nullable()->constrained('riders')->onDelete('set null');

            $table->decimal('total_amount', 10, 2);

            $table->enum('status', [
                'pending',
                'confirmed',
                'preparing',
                'out_for_delivery',
                'completed',
                'cancelled'
            ])->default('pending');

            $table->enum('payment_status', [
                'unpaid',
                'paid',
                'refunded'
            ])->default('unpaid');

            $table->enum('delivery_status', [
                'not_assigned',
                'assigned',
                'picked',
                'delivered'
            ])->default('not_assigned');

            $table->text('delivery_address');
            $table->string('city');
            $table->string('state');
            $table->text('phone_no');
            $table->string('otp')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
