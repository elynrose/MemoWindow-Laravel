<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * 
     * Creates the affiliates table for managing the affiliate program.
     * Tracks referrals, commissions, and payouts.
     * 
     * @return void
     */
    public function up(): void
    {
        Schema::create('affiliates', function (Blueprint $table) {
            $table->id();
            $table->string('firebase_uid')->index()->comment('Firebase user ID of affiliate');
            $table->string('affiliate_code')->unique()->comment('Unique affiliate referral code');
            $table->enum('status', ['pending', 'approved', 'rejected', 'suspended'])
                  ->default('pending')->comment('Affiliate status');
            $table->decimal('commission_rate', 5, 4)->default(0.10)->comment('Commission rate (e.g., 0.10 for 10%)');
            $table->integer('total_referrals')->default(0)->comment('Total number of referrals');
            $table->integer('total_earnings')->default(0)->comment('Total earnings in cents');
            $table->integer('paid_earnings')->default(0)->comment('Amount paid out in cents');
            $table->integer('pending_earnings')->default(0)->comment('Unpaid earnings in cents');
            $table->string('paypal_email')->nullable()->comment('PayPal email for payouts');
            $table->json('payment_details')->nullable()->comment('Other payment method details');
            $table->timestamp('approved_at')->nullable()->comment('When affiliate was approved');
            $table->timestamp('last_payout_at')->nullable()->comment('Last payout date');
            $table->text('notes')->nullable()->comment('Admin notes about affiliate');
            $table->json('metadata')->nullable()->comment('Additional affiliate data');
            $table->timestamps();
            $table->softDeletes();
            
            // Indexes for better performance
            $table->index(['status', 'created_at']);
            $table->index('affiliate_code');
            $table->index('total_earnings');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('affiliates');
    }
};
