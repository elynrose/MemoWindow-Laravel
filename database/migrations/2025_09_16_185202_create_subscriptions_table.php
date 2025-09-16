<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * 
     * Creates the subscriptions table for managing user subscription plans.
     * Handles different plan types with audio length limits and features.
     * 
     * @return void
     */
    public function up(): void
    {
        Schema::create('subscriptions', function (Blueprint $table) {
            $table->id();
            $table->string('firebase_uid')->index()->comment('Firebase user ID');
            $table->string('stripe_subscription_id')->unique()->nullable()->comment('Stripe subscription ID');
            $table->string('stripe_customer_id')->nullable()->comment('Stripe customer ID');
            $table->enum('plan_type', ['basic', 'premium', 'pro'])->default('basic')->comment('Subscription plan type');
            $table->string('plan_name')->comment('Display name of the plan');
            $table->integer('price_monthly')->nullable()->comment('Monthly price in cents');
            $table->integer('price_yearly')->nullable()->comment('Yearly price in cents');
            $table->enum('billing_cycle', ['monthly', 'yearly'])->default('monthly')->comment('Billing frequency');
            $table->integer('max_audio_length_seconds')->default(100)->comment('Maximum audio length in seconds');
            $table->integer('max_memories_per_month')->nullable()->comment('Monthly memory creation limit');
            $table->boolean('unlimited_memories')->default(false)->comment('Unlimited memory creation');
            $table->json('features')->nullable()->comment('Available features for this plan');
            $table->enum('status', ['active', 'cancelled', 'expired', 'past_due', 'suspended'])
                  ->default('active')->comment('Subscription status');
            $table->timestamp('current_period_start')->nullable()->comment('Current billing period start');
            $table->timestamp('current_period_end')->nullable()->comment('Current billing period end');
            $table->timestamp('cancelled_at')->nullable()->comment('When subscription was cancelled');
            $table->timestamp('expires_at')->nullable()->comment('When subscription expires');
            $table->json('stripe_metadata')->nullable()->comment('Stripe subscription metadata');
            $table->timestamps();
            $table->softDeletes();
            
            // Indexes for better performance
            $table->index(['firebase_uid', 'status']);
            $table->index(['plan_type', 'status']);
            $table->index('expires_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('subscriptions');
    }
};
