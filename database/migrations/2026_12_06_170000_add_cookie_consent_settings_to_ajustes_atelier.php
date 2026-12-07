<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('ajustes_atelier', function (Blueprint $table): void {
            $table->boolean('cookies_analitica')->default(false);
            $table->boolean('cookies_marketing')->default(false);
            $table->text('url_politica_privacidad')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('ajustes_atelier', function (Blueprint $table): void {
            $table->dropColumn(['cookies_analitica', 'cookies_marketing', 'url_politica_privacidad']);
        });
    }
};
