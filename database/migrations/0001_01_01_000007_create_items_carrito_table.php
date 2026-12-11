<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('items_carrito', function (Blueprint $table) {
            $table->id();
            $table->foreignId('usuario_id')
                ->constrained('users')
                ->cascadeOnDelete();
            $table->foreignId('unidad_prenda_id')
                ->constrained('unidades_prenda')
                ->cascadeOnDelete();
            $table->date('fecha_inicio');
            $table->date('fecha_fin');
            $table->date('bloqueado_hasta');
            $table->timestamp('expira_en');
            $table->timestamps();

            $table->index(
                ['unidad_prenda_id', 'fecha_inicio', 'bloqueado_hasta', 'expira_en'],
                'idx_carrito_disponibilidad'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('items_carrito');
    }
};
