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
        Schema::table('user_voice_clones', function (Blueprint $table) {
            $table->unsignedBigInteger('memory_id')->nullable()->after('user_id');
            $table->foreign('memory_id')->references('id')->on('memories')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('user_voice_clones', function (Blueprint $table) {
            $table->dropForeign(['memory_id']);
            $table->dropColumn('memory_id');
        });
    }
};
