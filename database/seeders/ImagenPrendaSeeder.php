<?php

namespace Database\Seeders;

use App\Models\ImagenPrenda;
use App\Models\Prenda;
use Illuminate\Database\Seeder;

class ImagenPrendaSeeder extends Seeder
{
    public function run(): void
    {
        $auraEsmeralda = Prenda::where('slug', 'vestido-de-gala-aura-esmeralda')->firstOrFail();
        $smokingSavile = Prenda::where('slug', 'smoking-savile')->firstOrFail();

        $imagenes = [
            [
                'prenda_id' => $auraEsmeralda->id,
                'url_imagen' => 'garments/aura-esmeralda-principal.jpg',
                'es_principal' => true,
                'orden' => 1,
            ],
            [
                'prenda_id' => $auraEsmeralda->id,
                'url_imagen' => 'garments/aura-esmeralda-detalle-pedreria.jpg',
                'es_principal' => false,
                'orden' => 2,
            ],
            [
                'prenda_id' => $auraEsmeralda->id,
                'url_imagen' => 'garments/aura-esmeralda-maniqui-atelier.jpg',
                'es_principal' => false,
                'orden' => 3,
            ],
            [
                'prenda_id' => $smokingSavile->id,
                'url_imagen' => 'garments/smoking-savile.jpg',
                'es_principal' => true,
                'orden' => 1,
            ],
            [
                'prenda_id' => $smokingSavile->id,
                'url_imagen' => 'garments/smoking-savile-solapa.jpg',
                'es_principal' => false,
                'orden' => 2,
            ],
        ];

        foreach ($imagenes as $imagen) {
            ImagenPrenda::updateOrCreate(
                [
                    'prenda_id' => $imagen['prenda_id'],
                    'url_imagen' => $imagen['url_imagen'],
                ],
                $imagen
            );
        }
    }
}
