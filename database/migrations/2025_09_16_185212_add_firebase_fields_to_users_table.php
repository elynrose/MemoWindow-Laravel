<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * 
     * Adds Firebase integration fields and additional user metadata
     * to support the MemoWindow authentication system.
     * 
     * @return void
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('firebase_uid')->unique()->nullable()->after('id')->comment('Firebase user ID');
            $table->string('google_id')->nullable()->after('firebase_uid')->comment('Google OAuth ID');
            $table->string('avatar_url')->nullable()->after('email')->comment('Profile picture URL');
            $table->enum('auth_provider', ['email', 'google', 'firebase'])->default('email')->after('avatar_url')->comment('Authentication provider');
            $table->boolean('is_admin')->default(false)->after('auth_provider')->comment('Admin user flag');
            $table->timestamp('last_login_at')->nullable()->after('is_admin')->comment('Last login timestamp');
            $table->json('preferences')->nullable()->after('last_login_at')->comment('User preferences and settings');
            $table->softDeletes()->after('updated_at');
            
            // Indexes for better performance
            $table->index('firebase_uid');
            $table->index('google_id');
            $table->index(['is_admin', 'created_at']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'firebase_uid',
                'google_id', 
                'avatar_url',
                'auth_provider',
                'is_admin',
                'last_login_at',
                'preferences'
            ]);
            $table->dropSoftDeletes();
            
            $table->dropIndex(['firebase_uid']);
            $table->dropIndex(['google_id']);
            $table->dropIndex(['is_admin', 'created_at']);
        });
    }
};
