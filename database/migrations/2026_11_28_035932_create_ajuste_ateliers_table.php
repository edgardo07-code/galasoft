<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ajustes_atelier', function (Blueprint $table): void {
            $table->id();
            $table->string('nombre_comercial', 120)->default('GalaSoft Atelier');
            $table->string('estilista_principal', 120)->default('Elena Morales · Modista Jefe');
            $table->string('direccion_salon', 200)->default('Calle 93 # 12-45, Salón Privado · Bogotá');
            $table->string('telefono_conserjeria', 40)->default('+57 (601) 742 8890');
            $table->string('horario_atencion', 80)->default('Lun – Sáb · 10:00 a 19:00');
            $table->unsignedTinyInteger('porcentaje_anticipo')->default(30);
            $table->unsignedTinyInteger('dias_alquiler_sugeridos')->default(2);
            $table->unsignedSmallInteger('duracion_cita_minutos')->default(45);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ajustes_atelier');
    }
};
