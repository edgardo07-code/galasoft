<?php

namespace Database\Seeders;

use App\Models\Empresa;
use App\Support\TenantContext;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        if (app()->environment('production')) {
            $this->command?->warn('Se omitieron los datos de demostración en producción.');

            return;
        }

        $empresa = Empresa::firstOrCreate(
            ['slug' => config('galasoft.tenant_default_slug')],
            ['nombre_comercial' => 'GalaSoft Atelier']
        );
        app(TenantContext::class)->set($empresa);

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
