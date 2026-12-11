<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reservas', function (Blueprint $table) {
            $table->id();
            $table->string('codigo_reserva', 20)->unique();
            $table->foreignId('usuario_id')
                ->constrained('users')
                ->restrictOnDelete();
            $table->foreignId('unidad_prenda_id')
                ->constrained('unidades_prenda')
                ->restrictOnDelete();
            $table->date('fecha_inicio');
            $table->date('fecha_fin');
            $table->date('bloqueado_hasta');
            $table->decimal('monto_total_alquiler', 10, 2);
            $table->decimal('monto_abono', 10, 2);
            $table->decimal('saldo_pendiente', 10, 2);
            $table->decimal('costo_envio', 10, 2)->default(0);
            $table->string('direccion_envio', 255)->nullable();
            $table->enum('estado', [
                'pendiente_abono',
                'confirmada',
                'en_curso',
                'completada',
                'cancelada',
            ])->default('pendiente_abono');
            $table->enum('metodo_entrega', [
                'retiro_boutique',
                'domicilio_vip',
            ])->default('retiro_boutique');
            $table->timestamps();

            $table->index(
                ['unidad_prenda_id', 'fecha_inicio', 'bloqueado_hasta', 'estado'],
                'idx_reservas_disponibilidad'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reservas');
    }
};
