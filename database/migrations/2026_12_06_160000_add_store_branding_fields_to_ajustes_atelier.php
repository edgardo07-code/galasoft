<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('ajustes_atelier', function (Blueprint $table): void {
            $table->string('logo_path')->nullable();
            $table->string('tema', 32)->default('atelier');
            $table->string('estilo_tarjetas', 32)->default('editorial');
            $table->string('estilo_navbar', 32)->default('classic');
        });
    }

    public function down(): void
    {
        Schema::table('ajustes_atelier', function (Blueprint $table): void {
            $table->dropColumn(['logo_path', 'tema', 'estilo_tarjetas', 'estilo_navbar']);
        });
    }
};
