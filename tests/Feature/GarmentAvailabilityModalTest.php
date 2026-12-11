<?php

use App\Models\ItemCarrito;
use App\Models\Prenda;
use App\Models\Reserva;
use App\Models\UnidadPrenda;
use App\Models\User;
use App\Services\GarmentAvailabilityService;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function (): void {
    $this->seed(DatabaseSeeder::class);
});

test('el catálogo muestra el modal de disponibilidad para una prenda reservada', function (): void {
    $reserva = Reserva::where('codigo_reserva', 'RES-2026-001')->firstOrFail();

    $this->get(route('catalogo.index'))
        ->assertOk()
        ->assertSee('id="garment-unavailable-modal"', false)
        ->assertSee('Prenda no disponible')
        ->assertSee('Fechas ocupadas')
        ->assertSee('Consultar disponibilidad')
        ->assertSee($reserva->fecha_inicio->toDateString(), false)
        ->assertSee($reserva->fecha_fin->toDateString(), false);
});

test('una reserva confirmada bloquea el carrito y abre el modal con el intento', function (): void {
    $unidad = UnidadPrenda::where('sku', '#GL-210')->firstOrFail();
    $cliente = User::where('email', 'camila.restrepo@correo.com')->firstOrFail();
    $inicio = now()->addDays(20)->startOfDay();

    Reserva::create([
        'codigo_reserva' => 'RES-MODAL-001',
        'usuario_id' => $cliente->id,
        'unidad_prenda_id' => $unidad->id,
        'fecha_inicio' => $inicio->toDateString(),
        'fecha_fin' => $inicio->copy()->addDays(2)->toDateString(),
        'bloqueado_hasta' => $inicio->copy()->addDays(4)->toDateString(),
        'monto_total_alquiler' => 100000,
        'monto_abono' => 30000,
        'saldo_pendiente' => 70000,
        'estado' => 'confirmada',
    ]);

    $intentoInicio = $inicio->copy()->addDay()->toDateString();
    $intentoFin = $inicio->copy()->addDays(3)->toDateString();

    $response = $this->from(route('catalogo.index'))
        ->post(route('carrito.items.store'), [
            'unidad_prenda_id' => $unidad->getRouteKey(),
            'fecha_inicio' => $intentoInicio,
            'fecha_fin' => $intentoFin,
        ]);

    $response->assertRedirect(route('catalogo.index'))
        ->assertSessionHasErrors('unidad_prenda_id')
        ->assertSessionHas('unavailable_attempt');

    $this->withSession(['unavailable_attempt' => session('unavailable_attempt')])
        ->get(route('catalogo.index'))
        ->assertOk()
        ->assertSee('Prenda no disponible')
        ->assertSee('attemptStart', false)
        ->assertSee($intentoInicio, false)
        ->assertSee($intentoFin, false)
        ->assertDontSee('La prenda no está disponible para las fechas seleccionadas.');
});

test('una retención temporal de carrito también alimenta el modal de disponibilidad', function (): void {
    $unidad = UnidadPrenda::where('sku', '#GL-205')->firstOrFail();
    $inicio = now()->addDays(40)->startOfDay();

    ItemCarrito::create([
        'usuario_id' => null,
        'sesion_id' => 'sesion-de-otro-cliente',
        'unidad_prenda_id' => $unidad->id,
        'fecha_inicio' => $inicio->toDateString(),
        'fecha_fin' => $inicio->copy()->addDays(2)->toDateString(),
        'bloqueado_hasta' => $inicio->copy()->addDays(4)->toDateString(),
        'expira_en' => now()->addMinutes(30),
    ]);

    $this->from(route('catalogo.index'))
        ->post(route('carrito.items.store'), [
            'unidad_prenda_id' => $unidad->getRouteKey(),
            'fecha_inicio' => $inicio->copy()->addDay()->toDateString(),
            'fecha_fin' => $inicio->copy()->addDays(3)->toDateString(),
        ])
        ->assertRedirect(route('catalogo.index'))
        ->assertSessionHasErrors('unidad_prenda_id')
        ->assertSessionHas('unavailable_attempt');

    $this->withSession(['unavailable_attempt' => session('unavailable_attempt')])
        ->get(route('catalogo.index'))
        ->assertOk()
        ->assertSee('Prenda no disponible')
        ->assertSee('En carrito', false)
        ->assertSee($inicio->toDateString(), false);
});

test('la próxima fecha disponible respeta el bloqueo y los días de preparación', function (): void {
    $unidad = UnidadPrenda::where('sku', '#GL-210')->firstOrFail();
    $inicio = now()->subDay()->startOfDay();

    Reserva::create([
        'codigo_reserva' => 'RES-MODAL-002',
        'usuario_id' => User::where('email', 'camila.restrepo@correo.com')->firstOrFail()->id,
        'unidad_prenda_id' => $unidad->id,
        'fecha_inicio' => $inicio->toDateString(),
        'fecha_fin' => $inicio->copy()->addDays(3)->toDateString(),
        'bloqueado_hasta' => $inicio->copy()->addDays(5)->toDateString(),
        'monto_total_alquiler' => 100000,
        'monto_abono' => 30000,
        'saldo_pendiente' => 70000,
        'estado' => 'confirmada',
    ]);

    $prenda = Prenda::with('unidades')->findOrFail($unidad->prenda_id);

    $disponibilidad = app(GarmentAvailabilityService::class)->forPrendas(collect([$prenda]));

    expect($disponibilidad[$prenda->id]['unidades'][$unidad->id]['proxima'])
        ->toBe($inicio->copy()->addDays(6)->toDateString());
});
