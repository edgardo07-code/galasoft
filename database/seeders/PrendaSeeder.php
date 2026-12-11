<?php

namespace Database\Seeders;

use App\Models\Categoria;
use App\Models\Prenda;
use Illuminate\Database\Seeder;

class PrendaSeeder extends Seeder
{
    public function run(): void
    {
        $catVestidos = Categoria::where('slug', 'vestidos')->firstOrFail()->id;
        $catTrajes = Categoria::where('slug', 'trajes-smokings')->firstOrFail()->id;
        $catAltaCostura = Categoria::where('slug', 'alta-costura')->firstOrFail()->id;

        $prendas = [
            [
                'categoria_id' => $catAltaCostura,
                'nombre' => 'Vestido de Gala Aura Esmeralda',
                'slug' => 'vestido-de-gala-aura-esmeralda',
                'descripcion' => 'Seda salvaje drapeada con micro-pedrería bordada a mano, cuello halter alto y abertura lateral estilizada.',
                'composicion_tela' => '100% Seda Natural',
                'tarifa_alquiler_dia' => 180000.00,
                'deposito_garantia' => 50000.00,
                'url_imagen' => 'garments/aura-esmeralda-principal.jpg',
                'activo' => true,
            ],
            [
                'categoria_id' => $catVestidos,
                'nombre' => 'Vestido Colonne',
                'slug' => 'vestido-colonne',
                'descripcion' => 'Silueta columna minimalista de corte asimétrico con caída fluida en crepé de seda marfil.',
                'composicion_tela' => 'Crepé de seda marfil',
                'tarifa_alquiler_dia' => 180000.00,
                'deposito_garantia' => 50000.00,
                'url_imagen' => 'garments/vestido-colonne.jpg',
                'activo' => true,
            ],
            [
                'categoria_id' => $catTrajes,
                'nombre' => 'Smoking Savile',
                'slug' => 'smoking-savile',
                'descripcion' => 'Smoking clásico de corte sastre británico con solapa de pico en raso brillante y pantalón con galón lateral.',
                'composicion_tela' => 'Lana virgen y solapa en raso',
                'tarifa_alquiler_dia' => 140000.00,
                'deposito_garantia' => 40000.00,
                'url_imagen' => 'garments/smoking-savile.jpg',
                'activo' => true,
            ],
            [
                'categoria_id' => $catAltaCostura,
                'nombre' => 'Vestido Aurelia',
                'slug' => 'vestido-aurelia',
                'descripcion' => 'Diseño etéreo en capas escalonadas de organza plisada tono champagne con escote en V profundo.',
                'composicion_tela' => 'Organza plisada champagne',
                'tarifa_alquiler_dia' => 210000.00,
                'deposito_garantia' => 60000.00,
                'url_imagen' => 'garments/vestido-aurelia.jpg',
                'activo' => true,
            ],
            [
                'categoria_id' => $catTrajes,
                'nombre' => 'Traje Milano',
                'slug' => 'traje-milano',
                'descripcion' => 'Traje cruzado de doble botonadura en azul medianoche, confección italiana ligera de caída impecable.',
                'composicion_tela' => 'Cachemira y seda medianoche',
                'tarifa_alquiler_dia' => 165000.00,
                'deposito_garantia' => 45000.00,
                'url_imagen' => 'garments/traje-milano.jpg',
                'activo' => true,
            ],
            [
                'categoria_id' => $catVestidos,
                'nombre' => 'Vestido Silk Column Champagne',
                'slug' => 'vestido-silk-column-champagne',
                'descripcion' => 'Vestido largo de gala en seda satinada tono champagne con escote drapeado.',
                'composicion_tela' => 'Seda Natural',
                'tarifa_alquiler_dia' => 145000.00,
                'deposito_garantia' => 40000.00,
                'url_imagen' => 'garments/silk-column-champagne.jpg',
                'activo' => true,
            ],
            [
                'categoria_id' => $catTrajes,
                'nombre' => 'Esmoquin Velvet Midnight',
                'slug' => 'esmoquin-velvet-midnight',
                'descripcion' => 'Chaqueta de etiqueta en terciopelo italiano negro profundo con botones forrados.',
                'composicion_tela' => 'Terciopelo Italiano',
                'tarifa_alquiler_dia' => 180000.00,
                'deposito_garantia' => 50000.00,
                'url_imagen' => 'garments/velvet-midnight.jpg',
                'activo' => true,
            ],
            [
                'categoria_id' => $catVestidos,
                'nombre' => 'Vestido Escote Bardot Noir',
                'slug' => 'vestido-escote-bardot-noir',
                'descripcion' => 'Vestido negro de gala con hombros descubiertos y estructura interna tipo corsé.',
                'composicion_tela' => 'Crepé Pesado',
                'tarifa_alquiler_dia' => 155000.00,
                'deposito_garantia' => 45000.00,
                'url_imagen' => 'garments/bardot-noir.jpg',
                'activo' => true,
            ],
        ];

        foreach ($prendas as $prenda) {
            Prenda::updateOrCreate(
                ['slug' => $prenda['slug']],
                $prenda
            );
        }
    }
}
