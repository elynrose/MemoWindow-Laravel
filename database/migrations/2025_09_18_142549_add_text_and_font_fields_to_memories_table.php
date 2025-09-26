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
        Schema::table('memories', function (Blueprint $table) {
            $table->string('text_color', 7)->default('#1A1A1A')->after('background_color');
            $table->string('font_family', 50)->default('system-ui')->after('text_color');
            $table->string('font_weight', 20)->default('bold')->after('font_family');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('memories', function (Blueprint $table) {
            $table->dropColumn(['text_color', 'font_family', 'font_weight']);
        });
    }
};
