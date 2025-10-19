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
        Schema::table('custom_phrases', function (Blueprint $table) {
            // Adiciona a coluna para guardar o slug do local (ex: 'escola', 'casa')
            $table->string('location_slug')->after('user_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('custom_phrases', function (Blueprint $table) {
            $table->dropColumn('location_slug');
        });
    }
};