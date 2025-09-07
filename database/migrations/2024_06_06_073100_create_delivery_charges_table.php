<?php

use App\Models\DeliveryCharge;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('delivery_charges', function (Blueprint $table) {
            $table->id();
            $table->float('charges');
            $table->float('minimum_order_amount')->nullable();
            $table->enum('status', [DeliveryCharge::ACTIVE, DeliveryCharge::INACTIVE])->default(DeliveryCharge::ACTIVE);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('delivery_charges');
    }
};
