<?php

use App\Models\AjusteAtelier;
use App\Models\Categoria;
use App\Models\Cita;
use App\Models\Prenda;
use App\Models\UnidadPrenda;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function (): void {
    $this->seed(DatabaseSeeder::class);
});

test('el catalogo principal carga las prendas y categorias de galasoft', function (): void {
    $response = $this->get(route('catalogo.index'));

    $response->assertOk()
        ->assertSee('Archivo de Gala & Etiqueta')
        ->assertSee('Vestido Colonne')
        ->assertSee('Smoking Savile')
        ->assertSee('Trajes & Smokings')
        ->assertSee('Alta Costura');
});

test('el catalogo filtra por busqueda y categoria desde query params', function (): void {
    $response = $this->get('/catalogo?categoria=trajes-smokings&q=Savile');

    $response->assertOk()
        ->assertSee('Smoking Savile')
        ->assertDontSee('Vestido Colonne');
});

test('se puede agendar, actualizar estado y eliminar una cita usando unidades_prenda', function (): void {
    $unidad = UnidadPrenda::where('sku', '#GL-101')->firstOrFail();

    $this->get(route('citas.index'))
        ->assertOk()
        ->assertSee('Citas y Pruebas en Atelier')
        ->assertSee('Valeria Mendoza');

    $storeResponse = $this->post(route('citas.store'), [
        'unidad_prenda_id' => $unidad->id,
        'nombre_contacto' => 'Carolina Restrepo',
        'telefono_contacto' => '+57 311 222 3344',
        'fecha_cita' => now()->addDays(5)->toDateString(),
        'hora_cita' => '15:30',
        'tipo_servicio' => 'Prueba y entalle presencial',
        'notas_modista' => 'Prueba para gala de fin de año.',
    ]);

    $storeResponse->assertRedirect(route('citas.index'));

    $cita = Cita::where('nombre_contacto', 'Carolina Restrepo')->firstOrFail();
    expect($cita->unidad_prenda_id)->toBe($unidad->id)
        ->and($cita->estado)->toBe('agendada');

    $this->patch(route('citas.update', $cita), [
        'estado' => 'asistida',
        'notas_modista' => 'Ajuste confirmado.',
    ])->assertRedirect();

    expect($cita->fresh()->estado)->toBe('asistida');

    $this->delete(route('citas.destroy', $cita))->assertRedirect();
    expect(Cita::find($cita->id))->toBeNull();
});

test('el inventario lista unidades, filtra por estado, crea prendas y actualiza estado', function (): void {
    $categoria = Categoria::where('slug', 'vestidos')->firstOrFail();

    $this->get(route('inventario.index'))
        ->assertOk()
        ->assertSee('Inventario de Prendas')
        ->assertSee('#GL-101')
        ->assertSee('#GL-509');

    $this->get(route('inventario.index', ['estado' => 'en_alquiler']))
        ->assertOk()
        ->assertSee('#GL-104')
        ->assertSee('#GL-509')
        ->assertDontSee('#GL-101');

    $this->post(route('inventario.store'), [
        'nombre' => 'Vestido Lumière',
        'composicion_tela' => '100% Seda Natural',
        'categoria_id' => $categoria->id,
        'talla' => 'S / 36',
        'color' => 'Champagne',
        'tarifa_alquiler_dia' => 195000,
        'deposito_garantia' => 50000,
        'descripcion' => 'Vestido largo plisado de etiqueta.',
    ])->assertRedirect();

    $prenda = Prenda::where('slug', 'vestido-lumiere')->firstOrFail();
    $unidad = $prenda->unidades()->firstOrFail();

    expect($unidad->estado)->toBe('disponible');

    $this->patch(route('inventario.update', $unidad), [
        'estado' => 'tintoreria_mantenimiento',
    ])->assertRedirect();

    expect($unidad->fresh()->estado)->toBe('tintoreria_mantenimiento');
});

test('los ajustes del atelier se muestran y persisten correctamente', function (): void {
    $this->get(route('ajustes.index'))
        ->assertOk()
        ->assertSee('Ajustes del Atelier')
        ->assertSee('GalaSoft Atelier');

    $this->put(route('ajustes.update'), [
        'nombre_comercial' => 'GalaSoft Maison Privée',
        'estilista_principal' => 'Elena Morales · Directora',
        'direccion_salon' => 'Calle 93 # 12-45, Bogotá',
        'telefono_conserjeria' => '+57 300 999 0000',
        'horario_atencion' => 'Lun – Sáb · 09:00 a 19:00',
        'porcentaje_anticipo' => 35,
        'dias_alquiler_sugeridos' => 3,
        'duracion_cita_minutos' => 60,
    ])->assertRedirect();

    $ajustes = AjusteAtelier::firstOrFail();
    expect($ajustes->nombre_comercial)->toBe('GalaSoft Maison Privée')
        ->and($ajustes->porcentaje_anticipo)->toBe(35);

    $this->get(route('catalogo.index'))
        ->assertOk()
        ->assertSee('GalaSoft Maison Privée');
});
