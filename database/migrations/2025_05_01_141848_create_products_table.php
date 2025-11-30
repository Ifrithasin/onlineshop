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
        Schema::create('Products', function (Blueprint $table) {
            $table->id();
            $table->string('product_name');
            $table->longText('description');
            $table->string('sku')->unique();
            $table->foreignId('seller_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('category_id')->contrained('categories')->onDelete('cascade');
            $table->foreignId('subcategory_id')->contrained('subcategories')->onDelete('cascade');
            $table->foreignId('store_id')->constrained('stores')->onDelete('cascade');
            $table->decimal('regular_price',total:8,places:2);
            $table->decimal('discounted_price',total:8,places:2)->nullable();
            $table->decimal('tax_rate',total:5,places:2)->default(0.00);
            $table->integer('stock-quantity')->default(value:0);
            $table->enum('stock_status',['In-Stock','out of stock'])->default('In-stock');
            $table->string('slug')->unique();
            $table->boolean('visibility')->default(value:false);
            $table->string('meta_title')->nullable();
            $table->text('meta_description')->nullable();
            $table->enum('status',['Draft','Published']);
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
