<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pagos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('reserva_id')
                ->constrained('reservas')
                ->restrictOnDelete();
            $table->string('referencia_transaccion', 100)->unique();
            $table->enum('tipo_pago', [
                'abono_30',
                'saldo_70',
                'deposito_garantia',
            ]);
            $table->enum('metodo_pago', [
                'tarjeta',
                'pse',
                'nequi',
                'efectivo',
            ]);
            $table->decimal('monto', 10, 2);
            $table->enum('estado_pago', [
                'aprobado',
                'pendiente',
                'rechazado',
            ])->default('pendiente');
            $table->timestamp('pagado_en')->nullable();
            $table->timestamps();

            $table->index(['reserva_id', 'estado_pago'], 'idx_pagos_reserva_estado');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pagos');
    }
};
