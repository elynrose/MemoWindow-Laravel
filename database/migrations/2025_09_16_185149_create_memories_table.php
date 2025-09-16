<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * 
     * Creates the memories table based on the original wave_assets structure.
     * This table stores user voice memories with waveform visualizations.
     * 
     * @return void
     */
    public function up(): void
    {
        Schema::create('memories', function (Blueprint $table) {
            $table->id();
            $table->string('firebase_uid')->index()->comment('Firebase user ID');
            $table->string('title')->comment('Memory title (e.g., "Mom\'s Laughter")');
            $table->string('original_name')->nullable()->comment('Original audio filename');
            $table->text('image_url')->comment('Firebase Storage URL for waveform image');
            $table->text('audio_url')->nullable()->comment('Firebase Storage URL for audio file');
            $table->text('qr_url')->nullable()->comment('QR code image URL');
            $table->text('play_url')->nullable()->comment('Public URL for playing the memory');
            $table->string('unique_id')->unique()->comment('Unique identifier for public sharing');
            $table->json('metadata')->nullable()->comment('Additional metadata (duration, format, etc.)');
            $table->boolean('is_public')->default(false)->comment('Whether memory can be publicly accessed');
            $table->integer('play_count')->default(0)->comment('Number of times memory has been played');
            $table->timestamps();
            $table->softDeletes();
            
            // Indexes for better performance
            $table->index(['firebase_uid', 'created_at']);
            $table->index('unique_id');
            $table->index('is_public');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::dropIfExists('memories');
    }
};
