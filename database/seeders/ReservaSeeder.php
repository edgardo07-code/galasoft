<?php

namespace Database\Seeders;

use App\Models\Reserva;
use App\Models\UnidadPrenda;
use App\Models\User;
use Illuminate\Database\Seeder;

class ReservaSeeder extends Seeder
{
    public function run(): void
    {
        $camila = User::where('email', 'camila.restrepo@correo.com')->firstOrFail();
        $valeria = User::where('email', 'valeria.mendoza@correo.com')->firstOrFail();

        $unidadSilk = UnidadPrenda::where('sku', '#GL-104')->firstOrFail();
        $unidadBardot = UnidadPrenda::where('sku', '#GL-509')->firstOrFail();
        $unidadSavile = UnidadPrenda::where('sku', '#GL-210')->firstOrFail();

        $reservas = [
            [
                'codigo_reserva' => 'RES-2026-001',
                'usuario_id' => $camila->id,
                'unidad_prenda_id' => $unidadSilk->id,
                'fecha_inicio' => now()->addDays(4)->toDateString(),
                'fecha_fin' => now()->addDays(7)->toDateString(), // 3 días x $145.000 = $435.000
                'bloqueado_hasta' => now()->addDays(9)->toDateString(),
                'monto_total_alquiler' => 435000.00,
                'monto_abono' => 130500.00, // 30%
                'saldo_pendiente' => 304500.00, // 70% pendiente en entrega
                'costo_envio' => 0.00,
                'direccion_envio' => null,
                'estado' => 'confirmada',
                'metodo_entrega' => 'retiro_boutique',
            ],
            [
                'codigo_reserva' => 'RES-2026-002',
                'usuario_id' => $valeria->id,
                'unidad_prenda_id' => $unidadBardot->id,
                'fecha_inicio' => now()->subDay()->toDateString(),
                'fecha_fin' => now()->addDays(2)->toDateString(), // 3 días x $155.000 = $465.000
                'bloqueado_hasta' => now()->addDays(4)->toDateString(),
                'monto_total_alquiler' => 465000.00,
                'monto_abono' => 139500.00,
                'saldo_pendiente' => 0.00, // Ya liquidado al entregar
                'costo_envio' => 35000.00, // Entrega VIP Bogotá
                'direccion_envio' => 'Calle 93 # 12-45, Apto 502, Chicó, Bogotá',
                'estado' => 'en_curso',
                'metodo_entrega' => 'domicilio_vip',
            ],
            [
                'codigo_reserva' => 'RES-2026-003',
                'usuario_id' => $camila->id,
                'unidad_prenda_id' => $unidadSavile->id,
                'fecha_inicio' => now()->subDays(15)->toDateString(),
                'fecha_fin' => now()->subDays(13)->toDateString(), // 2 días x $140.000 = $280.000
                'bloqueado_hasta' => now()->subDays(11)->toDateString(),
                'monto_total_alquiler' => 280000.00,
                'monto_abono' => 84000.00,
                'saldo_pendiente' => 0.00,
                'costo_envio' => 0.00,
                'direccion_envio' => null,
                'estado' => 'completada',
                'metodo_entrega' => 'retiro_boutique',
            ],
        ];

        foreach ($reservas as $reserva) {
            Reserva::updateOrCreate(
                ['codigo_reserva' => $reserva['codigo_reserva']],
                $reserva
            );
        }
    }
}
