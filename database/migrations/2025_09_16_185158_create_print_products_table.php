<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * 
     * Creates the print_products table for managing available print products.
     * Integrates with Printful API for product variants and pricing.
     * 
     * @return void
     */
    public function up(): void
    {
        Schema::create('print_products', function (Blueprint $table) {
            $table->id();
            $table->string('product_key')->unique()->comment('Unique product identifier');
            $table->string('printful_variant_id')->comment('Printful variant ID');
            $table->string('name')->comment('Product display name');
            $table->text('description')->nullable()->comment('Product description');
            $table->string('size')->comment('Product dimensions (e.g., 8×10, 12×16)');
            $table->string('material')->comment('Material type (e.g., Enhanced Matte Paper)');
            $table->integer('price')->comment('Price in cents');
            $table->string('currency', 3)->default('usd')->comment('Currency code');
            $table->json('printful_data')->nullable()->comment('Full Printful product data');
            $table->string('category')->default('frame')->comment('Product category');
            $table->integer('sort_order')->default(0)->comment('Display order');
            $table->boolean('is_active')->default(true)->comment('Whether product is available');
            $table->boolean('is_featured')->default(false)->comment('Featured product flag');
            $table->json('metadata')->nullable()->comment('Additional product metadata');
            $table->timestamps();
            $table->softDeletes();
            
            // Indexes for better performance
            $table->index(['is_active', 'sort_order']);
            $table->index('category');
            $table->index('is_featured');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('print_products');
    }
};
