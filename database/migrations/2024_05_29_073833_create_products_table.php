<?php

use App\Models\Product;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->float('amount');
            $table->float('discounted_amount')->nullable();
            $table->integer('quantity');
            $table->text('description');
            $table->string('sku')->nullable();
            $table->string('image')->nullable();
            $table->enum('status', [Product::ACTIVE, Product::INACTIVE])->default(Product::ACTIVE);
            $table->foreignId('category_id')->references('id')->on('categories')->cascadeOnDelete()->default(null);
            $table->foreignId('sub_category_id')->references('id')->on('sub_categories')->cascadeOnDelete()->default(null);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
