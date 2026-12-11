<?php

namespace Database\Seeders;

use App\Models\Pago;
use App\Models\Reserva;
use Illuminate\Database\Seeder;

class PagoSeeder extends Seeder
{
    public function run(): void
    {
        $reserva1 = Reserva::where('codigo_reserva', 'RES-2026-001')->firstOrFail();
        $reserva2 = Reserva::where('codigo_reserva', 'RES-2026-002')->firstOrFail();

        $pagos = [
            // Abono inicial del 30% para la reserva confirmada
            [
                'reserva_id' => $reserva1->id,
                'referencia_transaccion' => 'WOMPI-TRX-900101',
                'tipo_pago' => 'abono_30',
                'metodo_pago' => 'tarjeta',
                'monto' => 130500.00,
                'estado_pago' => 'aprobado',
                'pagado_en' => now()->subDays(2),
            ],
            // Pagos completos de la reserva en curso (abono + saldo + depósito)
            [
                'reserva_id' => $reserva2->id,
                'referencia_transaccion' => 'PSE-TRX-900201',
                'tipo_pago' => 'abono_30',
                'metodo_pago' => 'pse',
                'monto' => 139500.00,
                'estado_pago' => 'aprobado',
                'pagado_en' => now()->subDays(5),
            ],
            [
                'reserva_id' => $reserva2->id,
                'referencia_transaccion' => 'NEQUI-TRX-900202',
                'tipo_pago' => 'saldo_70',
                'metodo_pago' => 'nequi',
                'monto' => 360500.00, // Saldo 70% ($325.500) + Envío VIP ($35.000)
                'estado_pago' => 'aprobado',
                'pagado_en' => now()->subDay(),
            ],
            [
                'reserva_id' => $reserva2->id,
                'referencia_transaccion' => 'EFEC-DEP-900203',
                'tipo_pago' => 'deposito_garantia',
                'metodo_pago' => 'efectivo',
                'monto' => 45000.00,
                'estado_pago' => 'aprobado',
                'pagado_en' => now()->subDay(),
            ],
        ];

        foreach ($pagos as $pago) {
            Pago::updateOrCreate(
                ['referencia_transaccion' => $pago['referencia_transaccion']],
                $pago
            );
        }
    }
}
