<?php

namespace Database\Seeders;

use App\Models\Prenda;
use App\Models\UnidadPrenda;
use Illuminate\Database\Seeder;

class UnidadPrendaSeeder extends Seeder
{
    public function run(): void
    {
        $auraEsmeralda = Prenda::where('slug', 'vestido-de-gala-aura-esmeralda')->firstOrFail()->id;
        $colonne = Prenda::where('slug', 'vestido-colonne')->firstOrFail()->id;
        $savile = Prenda::where('slug', 'smoking-savile')->firstOrFail()->id;
        $aurelia = Prenda::where('slug', 'vestido-aurelia')->firstOrFail()->id;
        $milano = Prenda::where('slug', 'traje-milano')->firstOrFail()->id;
        $silkChampagne = Prenda::where('slug', 'vestido-silk-column-champagne')->firstOrFail()->id;
        $velvetMidnight = Prenda::where('slug', 'esmoquin-velvet-midnight')->firstOrFail()->id;
        $bardotNoir = Prenda::where('slug', 'vestido-escote-bardot-noir')->firstOrFail()->id;

        $unidades = [
            [
                'prenda_id' => $auraEsmeralda,
                'sku' => '#GL-101',
                'talla' => 'M / 38',
                'color' => 'Esmeralda Profundo',
                'estado' => 'disponible',
                'token_codigo_qr' => 'QR-GL-101-AURA-M',
                'notas' => 'Pieza principal en exhibición en Boutique Calle 93.',
            ],
            [
                'prenda_id' => $auraEsmeralda,
                'sku' => '#GL-312',
                'talla' => 'M / 38',
                'color' => 'Esmeralda Profundo',
                'estado' => 'tintoreria_mantenimiento',
                'token_codigo_qr' => 'QR-GL-312-AURA-M2',
                'notas' => 'En proceso de limpieza ecológica en seco y revisión de pedrería.',
            ],
            [
                'prenda_id' => $silkChampagne,
                'sku' => '#GL-104',
                'talla' => 'S / 36',
                'color' => 'Champagne',
                'estado' => 'reservado',
                'token_codigo_qr' => 'QR-GL-104-SILK-S',
                'notas' => 'Reservado para evento de fin de semana.',
            ],
            [
                'prenda_id' => $velvetMidnight,
                'sku' => '#GL-205',
                'talla' => 'M / 48',
                'color' => 'Negro Medianoche',
                'estado' => 'disponible',
                'token_codigo_qr' => 'QR-GL-205-VELV-M',
                'notas' => 'Incluye portatrajes térmico transpirable.',
            ],
            [
                'prenda_id' => $bardotNoir,
                'sku' => '#GL-509',
                'talla' => 'XS / 34',
                'color' => 'Negro Azabache',
                'estado' => 'alquilado',
                'token_codigo_qr' => 'QR-GL-509-BARD-XS',
                'notas' => 'Entregado a cliente; retorno programado.',
            ],
            [
                'prenda_id' => $colonne,
                'sku' => '#GL-115',
                'talla' => 'S / M',
                'color' => 'Marfil',
                'estado' => 'disponible',
                'token_codigo_qr' => 'QR-GL-115-COLO-SM',
                'notas' => null,
            ],
            [
                'prenda_id' => $savile,
                'sku' => '#GL-210',
                'talla' => '40R',
                'color' => 'Negro Etiqueta',
                'estado' => 'disponible',
                'token_codigo_qr' => 'QR-GL-210-SAVI-40R',
                'notas' => null,
            ],
            [
                'prenda_id' => $aurelia,
                'sku' => '#GL-122',
                'talla' => 'S',
                'color' => 'Champagne Dorado',
                'estado' => 'disponible',
                'token_codigo_qr' => 'QR-GL-122-AURE-S',
                'notas' => null,
            ],
            [
                'prenda_id' => $milano,
                'sku' => '#GL-230',
                'talla' => '42L',
                'color' => 'Azul Medianoche',
                'estado' => 'disponible',
                'token_codigo_qr' => 'QR-GL-230-MILA-42L',
                'notas' => null,
            ],
        ];

        foreach ($unidades as $unidad) {
            UnidadPrenda::updateOrCreate(
                ['sku' => $unidad['sku']],
                $unidad
            );
        }
    }
}
