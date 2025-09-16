<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * 
     * Creates the orders table for managing print orders through Stripe and Printful.
     * Handles the complete e-commerce workflow from payment to fulfillment.
     * 
     * @return void
     */
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('firebase_uid')->index()->comment('Firebase user ID');
            $table->foreignId('memory_id')->constrained('memories')->onDelete('cascade')->comment('Associated memory');
            $table->string('stripe_payment_intent_id')->unique()->comment('Stripe payment intent ID');
            $table->string('stripe_session_id')->nullable()->comment('Stripe checkout session ID');
            $table->string('printful_order_id')->nullable()->comment('Printful order ID');
            $table->string('product_variant_id')->comment('Product variant identifier');
            $table->string('product_name')->comment('Product name at time of order');
            $table->string('product_size')->comment('Product size (e.g., 12x16, 18x24)');
            $table->integer('quantity')->default(1)->comment('Number of items ordered');
            $table->integer('unit_price')->comment('Price per unit in cents');
            $table->integer('total_amount')->comment('Total amount in cents');
            $table->string('currency', 3)->default('usd')->comment('Currency code');
            $table->enum('status', ['pending', 'paid', 'processing', 'shipped', 'delivered', 'cancelled', 'refunded'])
                  ->default('pending')->comment('Order status');
            $table->enum('payment_status', ['pending', 'paid', 'failed', 'refunded'])
                  ->default('pending')->comment('Payment status');
            $table->string('customer_name')->comment('Customer full name');
            $table->string('customer_email')->comment('Customer email address');
            $table->json('shipping_address')->nullable()->comment('Shipping address details');
            $table->json('billing_address')->nullable()->comment('Billing address details');
            $table->json('printful_response')->nullable()->comment('Printful API responses');
            $table->json('stripe_metadata')->nullable()->comment('Stripe payment metadata');
            $table->string('tracking_number')->nullable()->comment('Shipping tracking number');
            $table->string('tracking_url')->nullable()->comment('Tracking URL');
            $table->timestamp('shipped_at')->nullable()->comment('When order was shipped');
            $table->timestamp('delivered_at')->nullable()->comment('When order was delivered');
            $table->text('notes')->nullable()->comment('Order notes or special instructions');
            $table->timestamps();
            $table->softDeletes();
            
            // Indexes for better performance
            $table->index(['firebase_uid', 'status']);
            $table->index(['status', 'created_at']);
            $table->index('payment_status');
            $table->index('printful_order_id');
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
