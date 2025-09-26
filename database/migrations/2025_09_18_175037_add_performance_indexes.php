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
        // Add indexes to memories table
        try {
            Schema::table('memories', function (Blueprint $table) {
                $table->index('play_count');
                $table->index('is_public');
                $table->index(['is_public', 'play_count']);
            });
        } catch (\Exception $e) {
            // Index might already exist
        }

        // Add indexes to orders table
        try {
            Schema::table('orders', function (Blueprint $table) {
                $table->index('status');
                $table->index('payment_status');
                $table->index('stripe_payment_intent_id');
                $table->index('printful_order_id');
                $table->index(['status', 'created_at']);
            });
        } catch (\Exception $e) {
            // Index might already exist
        }

        // Add indexes to voice_clones table
        try {
            Schema::table('user_voice_clones', function (Blueprint $table) {
                $table->index('status');
                $table->index(['user_id', 'status']);
            });
        } catch (\Exception $e) {
            // Index might already exist
        }

        // Add indexes to affiliate_applications table
        try {
            Schema::table('affiliate_applications', function (Blueprint $table) {
                $table->index('status');
                $table->index(['status', 'created_at']);
            });
        } catch (\Exception $e) {
            // Index might already exist
        }

        // Add indexes to backups table
        try {
            Schema::table('backups', function (Blueprint $table) {
                $table->index('type');
                $table->index('status');
                $table->index(['type', 'status']);
            });
        } catch (\Exception $e) {
            // Index might already exist
        }

        // Add indexes to email_templates table
        try {
            Schema::table('email_templates', function (Blueprint $table) {
                $table->index('name');
                $table->index('category');
                $table->index('is_active');
                $table->index(['category', 'is_active']);
            });
        } catch (\Exception $e) {
            // Index might already exist
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Remove indexes from users table
        Schema::table('users', function (Blueprint $table) {
            $table->dropIndex(['firebase_uid']);
            $table->dropIndex(['email']);
            $table->dropIndex(['created_at']);
            $table->dropIndex(['is_admin']);
        });

        // Remove indexes from memories table
        Schema::table('memories', function (Blueprint $table) {
            $table->dropIndex(['firebase_uid']);
            $table->dropIndex(['user_id']);
            $table->dropIndex(['created_at']);
            $table->dropIndex(['play_count']);
            $table->dropIndex(['is_public']);
            $table->dropIndex(['firebase_uid', 'created_at']);
            $table->dropIndex(['is_public', 'play_count']);
        });

        // Remove indexes from orders table
        Schema::table('orders', function (Blueprint $table) {
            $table->dropIndex(['firebase_uid']);
            $table->dropIndex(['user_id']);
            $table->dropIndex(['status']);
            $table->dropIndex(['payment_status']);
            $table->dropIndex(['created_at']);
            $table->dropIndex(['stripe_payment_intent_id']);
            $table->dropIndex(['printful_order_id']);
            $table->dropIndex(['status', 'created_at']);
        });

        // Remove indexes from voice_clones table
        Schema::table('user_voice_clones', function (Blueprint $table) {
            $table->dropIndex(['user_id']);
            $table->dropIndex(['status']);
            $table->dropIndex(['created_at']);
            $table->dropIndex(['user_id', 'status']);
        });

        // Remove indexes from affiliate_applications table
        Schema::table('affiliate_applications', function (Blueprint $table) {
            $table->dropIndex(['user_id']);
            $table->dropIndex(['status']);
            $table->dropIndex(['created_at']);
            $table->dropIndex(['status', 'created_at']);
        });

        // Remove indexes from backups table
        Schema::table('backups', function (Blueprint $table) {
            $table->dropIndex(['type']);
            $table->dropIndex(['status']);
            $table->dropIndex(['created_at']);
            $table->dropIndex(['type', 'status']);
        });

        // Remove indexes from email_templates table
        Schema::table('email_templates', function (Blueprint $table) {
            $table->dropIndex(['name']);
            $table->dropIndex(['category']);
            $table->dropIndex(['is_active']);
            $table->dropIndex(['category', 'is_active']);
        });
    }
};
