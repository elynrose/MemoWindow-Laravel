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
        Schema::create('voice_clone_settings', function (Blueprint $table) {
            $table->id();
            $table->boolean('voice_clone_enabled')->default(false);
            $table->integer('voice_clone_monthly_limit')->default(5);
            $table->boolean('voice_clone_requires_subscription')->default(true);
            $table->decimal('voice_clone_price', 8, 2)->nullable();
            $table->text('voice_clone_description')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('voice_clone_settings');
    }
};