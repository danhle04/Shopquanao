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
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('shipping_name');
            $table->string('shipping_address', 500);
            $table->string('shipping_phone', 20);
            $table->decimal('subtotal', 12, 2);
            $table->decimal('shipping_fee', 10, 2);
            $table->decimal('discount_amount', 10, 2);
            $table->decimal('total_amount', 12, 2);
            $table->enum('delivery_status', ['ChoXuLy', 'DangXuLy', 'DangGiao', 'DaGiao', 'DaHuy']);
            $table->enum('payment_method', ['COD', 'Online']);
            $table->enum('payment_status', ['DaThanhToan', 'ChuaThanhToan']);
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
