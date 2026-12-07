<?php

use App\Models\Empresa;
use App\Support\TenantContext;
use Database\Seeders\SampleCatalogSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;

uses(RefreshDatabase::class);

test('el seeder de muestra en producción carga solo el catálogo del tenant reservado', function (): void {
    app()->instance('env', 'production');
    $empresa = Empresa::query()->where('slug', 'gala-atelier')->firstOrFail();

    app(SampleCatalogSeeder::class)->run();

    expect(DB::table('categorias')->where('empresa_id', $empresa->id)->count())->toBe(3)
        ->and(DB::table('prendas')->where('empresa_id', $empresa->id)->count())->toBe(8)
        ->and(DB::table('imagenes_prendas')->where('empresa_id', $empresa->id)->count())->toBe(5)
        ->and(DB::table('unidades_prenda')->where('empresa_id', $empresa->id)->count())->toBe(9)
        ->and(DB::table('users')->where('empresa_id', $empresa->id)->count())->toBe(0)
        ->and(DB::table('reservas')->where('empresa_id', $empresa->id)->count())->toBe(0)
        ->and(DB::table('pagos')->where('empresa_id', $empresa->id)->count())->toBe(0)
        ->and(DB::table('citas')->where('empresa_id', $empresa->id)->count())->toBe(0)
        ->and(app(TenantContext::class)->empresa())->toBeNull();
});

test('el seeder de muestra se rechaza fuera de producción', function (): void {
    app()->instance('env', 'testing');

    expect(fn () => app(SampleCatalogSeeder::class)->run())
        ->toThrow(RuntimeException::class, 'Este seeder está reservado');

    expect(DB::table('categorias')->count())->toBe(0);
});
