<?php

namespace Database\Seeders;

use App\Models\Categoria;
use Illuminate\Database\Seeder;

class CategoriaSeeder extends Seeder
{
    public function run(): void
    {
        $categorias = [
            [
                'nombre' => 'Vestidos',
                'slug' => 'vestidos',
                'descripcion' => 'Vestidos largos de gala, cóctel y etiqueta confeccionados en sedas, crepé y gasas finas.',
            ],
            [
                'nombre' => 'Trajes & Smokings',
                'slug' => 'trajes-smokings',
                'descripcion' => 'Sastrería masculina de etiqueta, smokings de solapa en raso y trajes de ceremonia.',
            ],
            [
                'nombre' => 'Alta Costura',
                'slug' => 'alta-costura',
                'descripcion' => 'Piezas exclusivas de colección privada con bordados a mano y pedrería artesanal.',
            ],
        ];

        foreach ($categorias as $categoria) {
            Categoria::updateOrCreate(
                ['slug' => $categoria['slug']],
                $categoria
            );
        }
    }
}
