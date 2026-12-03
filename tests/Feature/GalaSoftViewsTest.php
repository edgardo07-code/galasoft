<?php

use App\Models\AjusteAtelier;
use App\Models\Categoria;
use App\Models\Cita;
use App\Models\Prenda;
use App\Models\UnidadPrenda;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

function validPngUpload(string $name): UploadedFile
{
    $png = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAIAAACQd1PeAAAADElEQVR4nGP4z8AAAAMBAQDJ/pLvAAAAAElFTkSuQmCC', true);

    return UploadedFile::fake()->createWithContent($name, $png ?: '');
}

beforeEach(function (): void {
    $this->seed(DatabaseSeeder::class);
});

test('el catálogo público carga prendas y categorías', function (): void {
    $this->get(route('catalogo.index'))
        ->assertOk()
        ->assertSee('Archivo de Gala & Etiqueta')
        ->assertSee('Vestido Colonne')
        ->assertSee('Smoking Savile')
        ->assertSee('Trajes & Smokings')
        ->assertSee('Alta Costura');
});

test('los filtros del catálogo mantienen todas las tarjetas disponibles para Todos', function (): void {
    $this->get('/catalogo?categoria=trajes-smokings&q=Savile')
        ->assertOk()
        ->assertSee('Smoking Savile')
        ->assertSee('Vestido Colonne')
        ->assertSee('value="Savile"', false);
});

test('una persona invitada puede solicitar una cita y vuelve a la página anterior', function (): void {
    $fecha = now()->addDays(8)->toDateString();

    $this->from(route('catalogo.index'))
        ->post(route('citas.store'), [
            'nombre_contacto' => 'Carolina Restrepo',
            'telefono_contacto' => '+57 311 222 3344',
            'fecha_cita' => $fecha,
            'hora_cita' => '15:30',
            'tipo_servicio' => 'Prueba y entalle presencial',
        ])
        ->assertRedirect(route('catalogo.index'))
        ->assertSessionHas('status');

    $cita = Cita::where('nombre_contacto', 'Carolina Restrepo')->firstOrFail();
    expect($cita->usuario_id)->toBeNull()
        ->and($cita->estado)->toBe('agendada');
});

test('el personal autorizado puede consultar, actualizar y eliminar una cita', function (): void {
    $this->actingAs(User::role('administrador')->firstOrFail());
    $cita = Cita::where('estado', 'agendada')->firstOrFail();

    $this->get(route('citas.index'))
        ->assertOk()
        ->assertSee('Citas y Pruebas en Atelier');

    $this->patch(route('citas.update', $cita), [
        'estado' => 'asistida',
        'notas_modista' => 'Ajuste confirmado.',
    ])->assertRedirect();

    expect($cita->fresh()->estado)->toBe('asistida');

    $this->delete(route('citas.destroy', $cita))->assertRedirect();
    expect(Cita::find($cita->id))->toBeNull();
});

test('las citas rechazan turnos inválidos, pasados, ocupados y prendas de baja', function (): void {
    $payload = [
        'nombre_contacto' => 'Cliente de prueba',
        'telefono_contacto' => '+57 300 000 0000',
        'fecha_cita' => now()->addDays(9)->toDateString(),
        'hora_cita' => '12:00',
    ];

    $this->from(route('catalogo.index'))
        ->post(route('citas.store'), $payload)
        ->assertSessionHasErrors('hora_cita');

    $ocupada = Cita::whereIn('estado', ['agendada', 'reprogramada'])->firstOrFail();
    $this->from(route('catalogo.index'))
        ->post(route('citas.store'), [
            ...$payload,
            'fecha_cita' => $ocupada->fecha_cita->toDateString(),
            'hora_cita' => substr((string) $ocupada->hora_cita, 0, 5),
        ])
        ->assertSessionHasErrors('hora_cita');

    $this->travelTo(now()->setTime(16, 0));
    $this->from(route('catalogo.index'))
        ->post(route('citas.store'), [
            ...$payload,
            'fecha_cita' => now()->toDateString(),
            'hora_cita' => '15:30',
        ])
        ->assertSessionHasErrors('hora_cita');

    $unidad = UnidadPrenda::firstOrFail();
    $unidad->update(['estado' => 'baja']);
    $this->from(route('catalogo.index'))
        ->post(route('citas.store'), [
            ...$payload,
            'fecha_cita' => now()->addDays(10)->toDateString(),
            'hora_cita' => '18:00',
            'unidad_prenda_id' => $unidad->id,
        ])
        ->assertSessionHasErrors('unidad_prenda_id');
});

test('el inventario acepta descripción y color opcionales y actualiza estados', function (): void {
    $this->actingAs(User::role('administrador')->firstOrFail());
    $categoria = Categoria::where('slug', 'vestidos')->firstOrFail();
    Storage::fake('public');

    $this->get(route('inventario.index'))
        ->assertOk()
        ->assertSee('Inventario de Prendas')
        ->assertSee('Editar producto')
        ->assertSee('Fotografía del producto')
        ->assertSee('#GL-101')
        ->assertSee('#GL-509');

    $this->post(route('inventario.store'), [
        'nombre' => 'Vestido Lumière',
        'composicion_tela' => '100% Seda Natural',
        'categoria_id' => $categoria->id,
        'talla' => 'S / 36',
        'tarifa_alquiler_dia' => 195000,
        'imagen' => validPngUpload('vestido-lumiere.png'),
    ])->assertRedirect();

    $prenda = Prenda::where('slug', 'vestido-lumiere')->firstOrFail();
    Storage::disk('public')->assertExists($prenda->url_imagen);
    $unidad = $prenda->unidades()->firstOrFail();
    expect($unidad->estado)->toBe('disponible')
        ->and($unidad->color)->toBe('Estándar')
        ->and($prenda->descripcion)->toContain('100% Seda Natural');

    $this->patch(route('inventario.update', $unidad), [
        'estado' => 'tintoreria_mantenimiento',
    ])->assertRedirect();

    expect($unidad->fresh()->estado)->toBe('tintoreria_mantenimiento');
});

test('el catálogo rechaza el alta de productos sin una imagen válida', function (): void {
    $this->actingAs(User::role('administrador')->firstOrFail());

    $this->post(route('inventario.store'), [
        'nombre' => 'Producto sin fotografía',
        'composicion_tela' => 'Seda',
        'categoria_id' => Categoria::firstOrFail()->id,
        'talla' => 'M',
        'tarifa_alquiler_dia' => 180000,
    ])->assertSessionHasErrors('imagen');

    expect(Prenda::where('nombre', 'Producto sin fotografía')->exists())->toBeFalse();
});

test('el personal puede editar los datos y la fotografía de un producto', function (): void {
    $this->actingAs(User::role('administrador')->firstOrFail());
    Storage::fake('public');
    $prenda = Prenda::where('slug', 'vestido-colonne')->firstOrFail();

    $this->get(route('inventario.prendas.edit', $prenda))
        ->assertOk()
        ->assertSee('Editar producto')
        ->assertSee('Cambiar fotografía');

    $this->put(route('inventario.prendas.update', $prenda), [
        'nombre' => 'Vestido Colonne Renovado',
        'categoria_id' => $prenda->categoria_id,
        'composicion_tela' => 'Seda italiana',
        'tarifa_alquiler_dia' => 205000,
        'deposito_garantia' => 50000,
        'descripcion' => 'Descripción actualizada.',
        'activo' => '0',
        'imagen' => validPngUpload('colonne-renovado.png'),
    ])->assertRedirect(route('inventario.index'));

    $prenda->refresh();
    expect($prenda->nombre)->toBe('Vestido Colonne Renovado')
        ->and($prenda->slug)->toBe('vestido-colonne-renovado')
        ->and((float) $prenda->tarifa_alquiler_dia)->toBe(205000.0)
        ->and($prenda->activo)->toBeFalse();
    Storage::disk('public')->assertExists($prenda->url_imagen);
});

test('solo el administrador puede ver y guardar los ajustes del atelier', function (): void {
    $this->actingAs(User::role('administrador')->firstOrFail());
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

    expect(AjusteAtelier::firstOrFail()->nombre_comercial)->toBe('GalaSoft Maison Privée');
});

test('los formularios muestran errores de validación en español', function (): void {
    $this->from(route('catalogo.index'))
        ->post(route('citas.store'), [])
        ->assertSessionHasErrors([
            'nombre_contacto' => 'El campo nombre del cliente es obligatorio.',
            'telefono_contacto' => 'El campo teléfono es obligatorio.',
        ]);
});

test('las rutas privadas redirigen a invitados y bloquean roles no autorizados', function (): void {
    $this->get(route('citas.index'))->assertRedirect(route('login'));
    $this->get(route('inventario.index'))->assertRedirect(route('login'));
    $this->get(route('ajustes.index'))->assertRedirect(route('login'));
    $this->get(route('login'))->assertOk();

    $this->actingAs(User::role('cliente')->firstOrFail())
        ->get(route('inventario.index'))
        ->assertForbidden();

    $prenda = Prenda::firstOrFail();
    $this->get(route('inventario.prendas.edit', $prenda))->assertForbidden();
    $this->put(route('inventario.prendas.update', $prenda), [])->assertForbidden();
    $this->get(route('ajustes.index'))->assertForbidden();
});

test('el menú solo muestra las opciones permitidas por rol', function (): void {
    $this->actingAs(User::role('modista_sastre')->firstOrFail())
        ->get(route('catalogo.index'))
        ->assertSee(route('citas.index'), false)
        ->assertSee(route('inventario.index'), false)
        ->assertDontSee('href="'.route('ajustes.index').'"', false);

    $this->actingAs(User::role('cliente')->firstOrFail())
        ->get(route('catalogo.index'))
        ->assertDontSee('href="'.route('citas.index').'"', false)
        ->assertDontSee('href="'.route('inventario.index').'"', false)
        ->assertDontSee('href="'.route('ajustes.index').'"', false);
});

test('el menú de invitados presenta una sola entrada de inicio de sesión', function (): void {
    $response = $this->get(route('catalogo.index'));

    expect(substr_count($response->getContent(), 'href="'.route('login').'"'))->toBe(1);
});

test('Spatie asigna permisos de atelier según el rol', function (): void {
    $administrador = User::role('administrador')->firstOrFail();
    $modista = User::role('modista_sastre')->firstOrFail();
    $cliente = User::role('cliente')->firstOrFail();

    expect($administrador->can('gestionar-ajustes'))->toBeTrue()
        ->and($modista->can('gestionar-citas'))->toBeTrue()
        ->and($modista->can('gestionar-ajustes'))->toBeFalse()
        ->and($cliente->can('ver-citas'))->toBeFalse();
});

test('la migración conserva los roles existentes al pasar a Spatie', function (): void {
    Schema::table('users', function (Blueprint $table): void {
        $table->string('rol')->default('cliente');
    });

    $user = User::factory()->create();
    DB::table('users')->where('id', $user->id)->update(['rol' => 'modista_sastre']);

    $migration = require database_path('migrations/2026_12_03_124600_migrate_legacy_user_roles_to_spatie_roles.php');
    $migration->up();

    expect($user->fresh()->hasRole('modista_sastre'))->toBeTrue()
        ->and(Schema::hasColumn('users', 'rol'))->toBeFalse();
});

test('el usuario puede iniciar y cerrar sesión', function (): void {
    $this->get(route('login'))->assertOk();

    $this->post(route('login.store'), [
        'email' => 'admin@galasoft.co',
        'password' => 'test-admin-password',
    ])->assertRedirect(route('citas.index'));

    $this->post(route('logout'))
        ->assertRedirect(route('catalogo.index'))
        ->assertSessionHas('status');

    $this->assertGuest();
});

test('todas las cuentas utilizan el mismo inicio de sesión y se redirigen por rol', function (): void {
    $this->get(route('login'))
        ->assertOk()
        ->assertSee('Accede con tu cuenta de administrador, empleado o cliente.')
        ->assertDontSee('/cliente/login');
    $this->get('/cliente/login')->assertNotFound();

    $this->post(route('login.store'), [
        'email' => 'camila.restrepo@correo.com',
        'password' => 'test-client-password',
    ])->assertRedirect(route('catalogo.index'));

    $this->assertAuthenticatedAs(User::role('cliente')->firstOrFail());
    $this->get(route('citas.index'))->assertForbidden();
    $this->post(route('logout'));

    $this->post(route('login.store'), [
        'email' => 'modista@galasoft.co',
        'password' => 'test-staff-password',
    ])->assertRedirect(route('citas.index'));

    $this->assertAuthenticatedAs(User::role('modista_sastre')->firstOrFail());
    $this->post(route('logout'));

    $this->post(route('login.store'), [
        'email' => 'admin@galasoft.co',
        'password' => 'test-admin-password',
    ])->assertRedirect(route('citas.index'));

    $this->assertAuthenticatedAs(User::role('administrador')->firstOrFail());
});

test('el inicio de sesión limita intentos fallidos', function (): void {
    for ($attempt = 0; $attempt < 5; $attempt++) {
        $this->post(route('login.store'), [
            'email' => 'incorrecto@galasoft.co',
            'password' => 'incorrecta',
        ])->assertSessionHasErrors('email');
    }

    $this->post(route('login.store'), [
        'email' => 'incorrecto@galasoft.co',
        'password' => 'incorrecta',
    ])->assertStatus(429);
});
