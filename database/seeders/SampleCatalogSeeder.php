<?php

namespace Database\Seeders;

use App\Models\Empresa;
use App\Support\TenantContext;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class SampleCatalogSeeder extends Seeder
{
    private const TENANT_SLUG = 'gala-atelier';

    public function run(): void
    {
        if (! app()->environment('production')) {
            throw new RuntimeException('Este seeder está reservado para el tenant de muestra en producción.');
        }

        $empresa = Empresa::query()
            ->where('slug', self::TENANT_SLUG)
            ->where('activa', true)
            ->first();

        if ($empresa === null) {
            throw new RuntimeException('No existe una empresa activa para el tenant de muestra gala-atelier.');
        }

        DB::transaction(function () use ($empresa): void {
            $tenant = app(TenantContext::class);
            $previousEmpresa = $tenant->empresa();
            $tenant->set($empresa);

            try {
                $this->call([
                    CategoriaSeeder::class,
                    PrendaSeeder::class,
                    ImagenPrendaSeeder::class,
                    UnidadPrendaSeeder::class,
                ]);
            } finally {
                if ($previousEmpresa === null) {
                    $tenant->clear();
                } else {
                    $tenant->set($previousEmpresa);
                }
            }
        });
    }
}
