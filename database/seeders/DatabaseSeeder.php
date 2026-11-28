<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            CategoriaSeeder::class,
            PrendaSeeder::class,
            ImagenPrendaSeeder::class,
            UnidadPrendaSeeder::class,
            ItemCarritoSeeder::class,
            ReservaSeeder::class,
            PagoSeeder::class,
            CitaSeeder::class,
            AjusteAtelierSeeder::class,
        ]);
    }
}
