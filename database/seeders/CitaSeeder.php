<?php

namespace Database\Seeders;

use App\Models\Cita;
use App\Models\Reserva;
use App\Models\UnidadPrenda;
use App\Models\User;
use Illuminate\Database\Seeder;

class CitaSeeder extends Seeder
{
    public function run(): void
    {
        $valeria = User::where('email', 'valeria.mendoza@correo.com')->firstOrFail();
        $camila = User::where('email', 'camila.restrepo@correo.com')->firstOrFail();

        $unidadAura = UnidadPrenda::where('sku', '#GL-101')->firstOrFail();
        $unidadSilk = UnidadPrenda::where('sku', '#GL-104')->firstOrFail();
        $reserva1 = Reserva::where('codigo_reserva', 'RES-2026-001')->firstOrFail();

        $citas = [
            [
                'usuario_id' => $valeria->id,
                'unidad_prenda_id' => $unidadAura->id,
                'reserva_id' => null,
                'nombre_contacto' => 'Valeria Mendoza',
                'telefono_contacto' => '+57 310 555 6789',
                'fecha_cita' => now()->addDays(2)->toDateString(),
                'hora_cita' => '10:00:00',
                'tipo_servicio' => 'Prueba y entalle presencial',
                'estado' => 'agendada',
                'notas_modista' => 'Revisar largo de basta para tacón de 9 cm.',
                'slot_activo' => now()->addDays(2)->toDateString().' 10:00:00',
            ],
            [
                'usuario_id' => null, // Cliente invitado aún sin cuenta
                'unidad_prenda_id' => null,
                'reserva_id' => null,
                'nombre_contacto' => 'Sofía Arango',
                'telefono_contacto' => '+57 318 222 9900',
                'fecha_cita' => now()->addDays(3)->toDateString(),
                'hora_cita' => '14:00:00',
                'tipo_servicio' => 'Asesoría de estilismo y colección',
                'estado' => 'agendada',
                'notas_modista' => null,
                'slot_activo' => now()->addDays(3)->toDateString().' 14:00:00',
            ],
            [
                'usuario_id' => $camila->id,
                'unidad_prenda_id' => $unidadSilk->id,
                'reserva_id' => $reserva1->id,
                'nombre_contacto' => 'María Camila Restrepo',
                'telefono_contacto' => '+57 315 890 1234',
                'fecha_cita' => now()->subDay()->toDateString(),
                'hora_cita' => '11:30:00',
                'tipo_servicio' => 'Entalle final pre-entrega',
                'estado' => 'asistida',
                'notas_modista' => 'Ajuste temporal de 1.5 cm en tirantes aprobado por clienta.',
                'slot_activo' => null,
            ],
        ];

        foreach ($citas as $cita) {
            Cita::updateOrCreate(
                [
                    'telefono_contacto' => $cita['telefono_contacto'],
                    'fecha_cita' => $cita['fecha_cita'],
                    'hora_cita' => $cita['hora_cita'],
                ],
                $cita
            );
        }
    }
}
