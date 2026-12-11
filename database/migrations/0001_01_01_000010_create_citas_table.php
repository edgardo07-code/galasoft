<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('citas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('usuario_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();
            $table->foreignId('unidad_prenda_id')
                ->nullable()
                ->constrained('unidades_prenda')
                ->nullOnDelete();
            $table->foreignId('reserva_id')
                ->nullable()
                ->constrained('reservas')
                ->nullOnDelete();
            $table->string('nombre_contacto', 150);
            $table->string('telefono_contacto', 25);
            $table->date('fecha_cita');
            $table->time('hora_cita');
            $table->string('tipo_servicio', 80)->default('Prueba y entalle presencial');
            $table->enum('estado', [
                'agendada',
                'asistida',
                'reprogramada',
                'cancelada',
            ])->default('agendada');
            $table->text('notas_modista')->nullable();
            $table->timestamps();

            $table->index(['fecha_cita', 'hora_cita', 'estado'], 'idx_citas_agenda');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('citas');
    }
};
