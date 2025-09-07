<?php

use App\Models\Order;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->float('total_price');
            $table->float('total_price_after_discount');
            $table->integer('total_quantity');
            $table->float('delivery_charges')->nullable();
            $table->float('discount_price')->nullable();
            $table->float('discount_percentage')->nullable();
            $table->float('sales_tax')->nullable();
            $table->enum('status', [Order::PENDING, Order::ACCEPTED, Order::REJECTED, Order::DELIVERED, Order::PROCESSING, Order::SHIPPED, Order::CANCELLED]);
            $table->foreignId('user_id')->references('id')->on('users')->cascadeOnDelete()->default(null);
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
