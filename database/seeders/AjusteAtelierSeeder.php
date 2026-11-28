<?php

namespace Database\Seeders;

use App\Models\AjusteAtelier;
use Illuminate\Database\Seeder;

class AjusteAtelierSeeder extends Seeder
{
    public function run(): void
    {
        if (AjusteAtelier::query()->exists()) {
            return;
        }

        AjusteAtelier::create([
            'nombre_comercial' => 'GalaSoft Atelier',
            'estilista_principal' => 'Elena Morales · Modista Jefe',
            'direccion_salon' => 'Calle 93 # 12-45, Salón Privado · Bogotá',
            'telefono_conserjeria' => '+57 (601) 742 8890',
            'horario_atencion' => 'Lun – Sáb · 10:00 a 19:00',
            'porcentaje_anticipo' => 30,
            'dias_alquiler_sugeridos' => 2,
            'duracion_cita_minutos' => 45,
        ]);
    }
}
