<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        if (app()->environment('production')) {
            $this->command?->warn('Se omitieron los datos de demostración en producción.');

            return;
        }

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
