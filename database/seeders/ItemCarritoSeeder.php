<?php

namespace Database\Seeders;

use App\Models\ItemCarrito;
use App\Models\UnidadPrenda;
use App\Models\User;
use Illuminate\Database\Seeder;

class ItemCarritoSeeder extends Seeder
{
    public function run(): void
    {
        $cliente = User::where('email', 'camila.restrepo@correo.com')->firstOrFail();
        $unidadAura = UnidadPrenda::where('sku', '#GL-101')->firstOrFail();

        $fechaInicio = now()->addDays(10)->toDateString();
        $fechaFin = now()->addDays(13)->toDateString(); // Período de 3 días
        $bloqueadoHasta = now()->addDays(15)->toDateString(); // +2 días (48h) tintorería

        ItemCarrito::updateOrCreate(
            [
                'usuario_id' => $cliente->id,
                'unidad_prenda_id' => $unidadAura->id,
            ],
            [
                'fecha_inicio' => $fechaInicio,
                'fecha_fin' => $fechaFin,
                'bloqueado_hasta' => $bloqueadoHasta,
                'expira_en' => now()->addMinutes(18),
            ]
        );
    }
}
