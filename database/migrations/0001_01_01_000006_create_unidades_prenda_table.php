<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('unidades_prenda', function (Blueprint $table) {
            $table->id();
            $table->foreignId('prenda_id')
                ->constrained('prendas')
                ->restrictOnDelete();
            $table->string('sku', 50)->unique();
            $table->string('talla', 20);
            $table->string('color', 60)->nullable();
            $table->enum('estado', [
                'disponible',
                'reservado',
                'alquilado',
                'tintoreria_mantenimiento',
                'baja',
            ])->default('disponible');
            $table->string('token_codigo_qr', 100)->unique();
            $table->text('notas')->nullable();
            $table->timestamps();

            $table->index(['prenda_id', 'estado'], 'idx_unidades_estado');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('unidades_prenda');
    }
};
