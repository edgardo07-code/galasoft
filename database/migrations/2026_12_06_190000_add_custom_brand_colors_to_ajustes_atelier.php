<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('ajustes_atelier', function (Blueprint $table): void {
            $table->string('color_primario', 7)->nullable();
            $table->string('color_acento', 7)->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('ajustes_atelier', function (Blueprint $table): void {
            $table->dropColumn(['color_primario', 'color_acento']);
        });
    }
};
