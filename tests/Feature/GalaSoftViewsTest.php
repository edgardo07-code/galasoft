<?php

use App\Models\AjusteAtelier;
use App\Models\Categoria;
use App\Models\Cita;
use App\Models\Empresa;
use App\Models\EmpresaDominio;
use App\Models\ItemCarrito;
use App\Models\Pedido;
use App\Models\Prenda;
use App\Models\Role;
use App\Models\UnidadPrenda;
use App\Models\User;
use App\Services\AtelierRolePermissions;
use App\Services\DomainTxtVerifier;
use App\Support\TenantContext;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Permission;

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
        ->assertSee('GalaSoft Atelier')
        ->assertSee('data-navbar-style="classic"', false)
        ->assertSee('aria-controls="mobile-nav"', false)
        ->assertSee('Vestido Colonne')
        ->assertSee('Smoking Savile')
        ->assertSee('class="catalog-image-skeleton skeleton-block"', false)
        ->assertSee('Imagen no disponible')
        ->assertSee('loading="lazy"', false)
        ->assertSee('Trajes & Smokings')
        ->assertSee('Alta Costura');
});

test('las vistas de plataforma y tienda usan el favicon SVG de GalaSoft', function (): void {
    $iconLink = 'rel="icon" type="image/svg+xml" href="'.asset('favicon-afc44eb1.svg').'"';
    $logoPath = asset('images/galasoft-isotipo-afc44eb1.svg');

    $this->get('/')
        ->assertOk()
        ->assertSee($iconLink, false)
        ->assertSee($logoPath, false);

    $this->get(route('catalogo.index', ['empresa' => 'gala-atelier']))
        ->assertOk()
        ->assertSee($iconLink, false);
});

test('la raíz muestra la página comercial de GalaSoft y no mezcla el catálogo del tenant', function (): void {
    $this->get('/')
        ->assertOk()
        ->assertSee('Tu atelier,')
        ->assertSee('Crear mi espacio')
        ->assertDontSee('Vestido Colonne');
});

test('el subdominio resuelve su tienda y rechaza una ruta de otra empresa', function (): void {
    config(['galasoft.platform_domain' => 'galasoft.test']);
    $empresaA = Empresa::where('slug', 'gala-atelier')->firstOrFail();
    $empresaB = Empresa::create([
        'nombre_comercial' => 'Atelier B',
        'slug' => 'atelier-b',
    ]);

    $this->get('http://atelier-b.galasoft.test/')
        ->assertOk()
        ->assertDontSee('Crear mi espacio');

    $this->get('http://atelier-b.galasoft.test/'.$empresaA->slug)
        ->assertNotFound();

    $this->get('http://tienda-inexistente.galasoft.test/')
        ->assertNotFound();
});

test('un dominio propio solo resuelve después de verificar su TXT', function (): void {
    $empresa = Empresa::where('slug', 'gala-atelier')->firstOrFail();
    $admin = User::role('administrador')->firstOrFail();
    $dominio = $empresa->dominios()->create([
        'hostname' => 'miatelier.example.test',
        'verification_token' => 'token-verificacion-prueba',
    ]);

    $this->get('http://miatelier.example.test/')->assertNotFound();

    $this->actingAs($admin)
        ->get('http://localhost/gala-atelier/ajustes/dominios')
        ->assertOk()
        ->assertSee('_galasoft-verification.miatelier.example.test')
        ->assertSee('galasoft-verification=token-verificacion-prueba');

    $this->mock(DomainTxtVerifier::class, function ($mock) use ($dominio): void {
        $mock->shouldReceive('hasVerificationToken')
            ->once()
            ->with($dominio->hostname, $dominio->verification_token)
            ->andReturnTrue();
    });

    $this->post('http://localhost/gala-atelier/ajustes/dominios/'.$dominio->id.'/verificar')
        ->assertRedirect()
        ->assertSessionHas('status');

    expect($dominio->fresh()->verified_at)->not->toBeNull();

    $this->get('http://miatelier.example.test/')
        ->assertOk()
        ->assertSee('Vestido Colonne');

    $this->delete('http://localhost/gala-atelier/ajustes/dominios/'.$dominio->id)
        ->assertRedirect()
        ->assertSessionHas('status');
    expect(EmpresaDominio::whereKey($dominio->id)->exists())->toBeFalse();
    $this->get('http://miatelier.example.test/')->assertNotFound();
});

test('el alta de dominio normaliza nombres y evita dominios reservados o duplicados', function (): void {
    $admin = User::role('administrador')->firstOrFail();
    $this->actingAs($admin);

    $this->post(route('ajustes.dominios.store'), ['hostname' => ' MiAtelier.Example.Test.'])
        ->assertRedirect()
        ->assertSessionHas('status');
    expect(EmpresaDominio::where('hostname', 'miatelier.example.test')->exists())->toBeTrue();

    $this->post(route('ajustes.dominios.store'), ['hostname' => 'galasoft.ocus.com.co'])
        ->assertSessionHasErrors('hostname');

    $this->post(route('ajustes.dominios.store'), ['hostname' => 'miatelier.example.test'])
        ->assertSessionHasErrors('hostname');

    $this->post(route('ajustes.dominios.store'), ['hostname' => 'https://otra-tienda.example.test'])
        ->assertSessionHasErrors('hostname');
});

test('los filtros del catálogo mantienen todas las tarjetas disponibles para Todos', function (): void {
    $this->get(route('catalogo.list', ['categoria' => 'trajes-smokings', 'q' => 'Savile']))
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

    $this->patch(route('citas.update', ['cita' => $cita]), [
        'estado' => 'asistida',
        'notas_modista' => 'Ajuste confirmado.',
    ])->assertRedirect();

    expect($cita->fresh()->estado)->toBe('asistida');

    $this->delete(route('citas.destroy', ['cita' => $cita]))->assertRedirect();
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
            'unidad_prenda_id' => $unidad->getRouteKey(),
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
        'categoria_id' => $categoria->getRouteKey(),
        'talla' => 'S / 36',
        'tarifa_alquiler_dia' => 195000,
        'imagen' => validPngUpload('vestido-lumiere.png'),
    ])->assertRedirect()->assertSessionHasNoErrors();

    $prenda = Prenda::where('slug', 'vestido-lumiere')->firstOrFail();
    Storage::disk('public')->assertExists($prenda->url_imagen);
    $unidad = $prenda->unidades()->firstOrFail();
    expect($unidad->estado)->toBe('disponible')
        ->and($unidad->color)->toBe('Estándar')
        ->and($prenda->descripcion)->toContain('100% Seda Natural');

    $this->patch(route('inventario.update', ['inventario' => $unidad]), [
        'estado' => 'tintoreria_mantenimiento',
    ])->assertRedirect();

    expect($unidad->fresh()->estado)->toBe('tintoreria_mantenimiento');
});

test('el catálogo rechaza el alta de productos sin una imagen válida', function (): void {
    $this->actingAs(User::role('administrador')->firstOrFail());

    $this->post(route('inventario.store'), [
        'nombre' => 'Producto sin fotografía',
        'composicion_tela' => 'Seda',
        'categoria_id' => Categoria::firstOrFail()->getRouteKey(),
        'talla' => 'M',
        'tarifa_alquiler_dia' => 180000,
    ])->assertSessionHasErrors('imagen');

    expect(Prenda::where('nombre', 'Producto sin fotografía')->exists())->toBeFalse();
});

test('el inventario rechaza tarifas fuera del rango decimal admitido', function (): void {
    $this->actingAs(User::role('administrador')->firstOrFail());
    Storage::fake('public');
    $categoria = Categoria::where('slug', 'vestidos')->firstOrFail();

    $this->post(route('inventario.store'), [
        'nombre' => 'Tarifa inválida',
        'composicion_tela' => 'Seda',
        'categoria_id' => $categoria->getRouteKey(),
        'talla' => 'M',
        'tarifa_alquiler_dia' => 49999,
        'deposito_garantia' => -1,
        'imagen' => validPngUpload('tarifa-invalida.png'),
    ])->assertSessionHasErrors(['tarifa_alquiler_dia', 'deposito_garantia']);

    $this->post(route('inventario.store'), [
        'nombre' => 'Tarifa excesiva',
        'composicion_tela' => 'Seda',
        'categoria_id' => $categoria->getRouteKey(),
        'talla' => 'M',
        'tarifa_alquiler_dia' => 100000000,
        'deposito_garantia' => 100000000,
        'imagen' => validPngUpload('tarifa-excesiva.png'),
    ])->assertSessionHasErrors(['tarifa_alquiler_dia', 'deposito_garantia']);

    expect(Prenda::whereIn('nombre', ['Tarifa inválida', 'Tarifa excesiva'])->exists())->toBeFalse();
});

test('el personal puede editar los datos y la fotografía de un producto', function (): void {
    $this->actingAs(User::role('administrador')->firstOrFail());
    Storage::fake('public');
    $prenda = Prenda::where('slug', 'vestido-colonne')->firstOrFail();

    $this->get(route('inventario.prendas.edit', ['prenda' => $prenda]))
        ->assertOk()
        ->assertSee('Editar producto')
        ->assertSee('Cambiar fotografía');

    $this->put(route('inventario.prendas.update', ['prenda' => $prenda]), [
        'nombre' => 'Vestido Colonne Renovado',
        'categoria_id' => $prenda->categoria->getRouteKey(),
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
        ->assertSee('GalaSoft Atelier')
        ->assertSee('Vista previa en vivo')
        ->assertSee('Vista previa del cargador de página')
        ->assertSee('Colores propios de tu marca')
        ->assertSee('Administrar roles y permisos')
        ->assertSee('Cookies y privacidad');

    $this->put(route('ajustes.update'), [
        'nombre_comercial' => 'GalaSoft Maison Privée',
        'estilista_principal' => 'Elena Morales · Directora',
        'direccion_salon' => 'Calle 93 # 12-45, Bogotá',
        'telefono_conserjeria' => '+57 300 999 0000',
        'horario_atencion' => 'Lun – Sáb · 09:00 a 19:00',
        'porcentaje_anticipo' => 35,
        'dias_alquiler_sugeridos' => 3,
        'duracion_cita_minutos' => 60,
        'tema' => 'bosque',
        'estilo_tarjetas' => 'soft',
        'estilo_navbar' => 'centered',
        'cookies_analitica' => '1',
        'cookies_marketing' => '1',
        'url_politica_privacidad' => 'https://marca.example/privacidad',
    ])->assertRedirect();

    expect(AjusteAtelier::firstOrFail()->nombre_comercial)->toBe('GalaSoft Maison Privée')
        ->and(AjusteAtelier::firstOrFail()->tema)->toBe('bosque')
        ->and(AjusteAtelier::firstOrFail()->estilo_tarjetas)->toBe('soft')
        ->and(AjusteAtelier::firstOrFail()->estilo_navbar)->toBe('centered')
        ->and(AjusteAtelier::firstOrFail()->cookies_analitica)->toBeTrue()
        ->and(AjusteAtelier::firstOrFail()->cookies_marketing)->toBeTrue()
        ->and(AjusteAtelier::firstOrFail()->url_politica_privacidad)->toBe('https://marca.example/privacidad');
});

test('el branding de catálogo guarda logo y tema por tenant y permite retirar el logo', function (): void {
    $empresaA = app(TenantContext::class)->empresa();
    $adminA = User::role('administrador')->firstOrFail();
    Storage::fake('public');
    $datos = [
        'nombre_comercial' => 'Marca Bosque',
        'estilista_principal' => 'Equipo A',
        'direccion_salon' => 'Calle 1, Bogotá',
        'telefono_conserjeria' => '+57 300 000 0001',
        'horario_atencion' => 'Lun a sáb',
        'porcentaje_anticipo' => 30,
        'dias_alquiler_sugeridos' => 2,
        'duracion_cita_minutos' => 45,
        'tema' => 'bosque',
        'estilo_tarjetas' => 'compact',
        'estilo_navbar' => 'dark',
        'cookies_analitica' => '1',
        'cookies_marketing' => '1',
        'url_politica_privacidad' => 'https://marca.example/privacidad',
    ];

    $this->actingAs($adminA)
        ->put(route('ajustes.update'), [
            ...$datos,
            'logo' => validPngUpload('marca-bosque.png'),
        ])
        ->assertRedirect()
        ->assertSessionHasNoErrors();

    $ajustesA = AjusteAtelier::firstOrFail();
    $logoPath = $ajustesA->logo_path;
    expect($logoPath)->not->toBeNull()
        ->and($ajustesA->tema)->toBe('bosque');
    Storage::disk('public')->assertExists($logoPath);

    $this->get(route('catalogo.index', ['empresa' => $empresaA->slug]))
        ->assertOk()
        ->assertSee('Marca Bosque')
        ->assertSee('data-brand-theme="bosque"', false)
        ->assertSee('data-card-style="compact"', false)
        ->assertSee('data-navbar-style="dark"', false)
        ->assertSee('alt="Marca Bosque"', false)
        ->assertSee('--color-primary: #29483d', false)
        ->assertSee('data-analytics-enabled="true"', false)
        ->assertSee('data-marketing-enabled="true"', false)
        ->assertSee('id="cookie-analytics"', false)
        ->assertSee('id="page-loader"', false)
        ->assertSee('class="page-loader-logo"', false)
        ->assertSee('https://marca.example/privacidad', false)
        ->assertSee('id="cookie-consent"', false);

    $empresaB = Empresa::create([
        'nombre_comercial' => 'Marca Empresa B',
        'slug' => 'marca-empresa-b',
    ]);

    $this->post(route('logout', ['empresa' => $empresaA->slug]));
    $this->get(route('catalogo.index', ['empresa' => $empresaB->slug]))
        ->assertOk()
        ->assertSee('Marca Empresa B')
        ->assertDontSee('Marca Bosque')
        ->assertDontSee($ajustesA->logoUrl())
        ->assertSee('data-brand-theme="atelier"', false)
        ->assertSee('data-card-style="editorial"', false)
        ->assertSee('data-analytics-enabled="false"', false)
        ->assertSee('data-marketing-enabled="false"', false)
        ->assertDontSee('id="cookie-analytics"', false)
        ->assertDontSee('https://marca.example/privacidad', false);

    $this->actingAs($adminA)
        ->put(route('ajustes.update', ['empresa' => $empresaA->slug]), [
            ...$datos,
            'tema' => 'url(https://attacker.example)',
        ])
        ->assertSessionHasErrors('tema');

    expect(AjusteAtelier::firstOrFail()->tema)->toBe('bosque');

    $this->actingAs($adminA)
        ->put(route('ajustes.update', ['empresa' => $empresaA->slug]), [
            ...$datos,
            'url_politica_privacidad' => 'javascript:alert(1)',
        ])
        ->assertSessionHasErrors('url_politica_privacidad');

    $this->actingAs($adminA)
        ->put(route('ajustes.update', ['empresa' => $empresaA->slug]), [
            ...$datos,
            'eliminar_logo' => '1',
        ])
        ->assertRedirect()
        ->assertSessionHasNoErrors();

    expect(AjusteAtelier::firstOrFail()->logo_path)->toBeNull();
    Storage::disk('public')->assertMissing($logoPath);
});

test('los colores de marca personalizados se guardan y se aplican al catálogo y cargador', function (): void {
    $this->actingAs(User::role('administrador')->firstOrFail())
        ->put(route('ajustes.update'), [
            'nombre_comercial' => 'Tienda Azul',
            'estilista_principal' => 'Equipo principal',
            'direccion_salon' => 'Calle 10, Bogotá',
            'telefono_conserjeria' => '+57 300 000 1000',
            'horario_atencion' => 'Lun a sáb',
            'porcentaje_anticipo' => 30,
            'dias_alquiler_sugeridos' => 2,
            'duracion_cita_minutos' => 45,
            'tema' => 'atelier',
            'color_primario' => '#123456',
            'color_acento' => '#D68723',
            'estilo_tarjetas' => 'editorial',
            'estilo_navbar' => 'classic',
        ])
        ->assertRedirect()
        ->assertSessionHasNoErrors();

    $ajustes = AjusteAtelier::firstOrFail();
    expect($ajustes->color_primario)->toBe('#123456')
        ->and($ajustes->color_acento)->toBe('#D68723');

    $this->get(route('catalogo.index'))
        ->assertOk()
        ->assertSee('--color-primary: #123456', false)
        ->assertSee('--color-secondary: #D68723', false)
        ->assertSee('--color-on-primary: #ffffff', false);
});

test('los colores de marca requieren un valor HEX válido', function (): void {
    $this->actingAs(User::role('administrador')->firstOrFail())
        ->from(route('ajustes.index'))
        ->put(route('ajustes.update'), [
            'nombre_comercial' => 'Tienda',
            'estilista_principal' => 'Equipo',
            'direccion_salon' => 'Calle 10',
            'telefono_conserjeria' => '+57 300 000 1000',
            'horario_atencion' => 'Lun a sáb',
            'porcentaje_anticipo' => 30,
            'dias_alquiler_sugeridos' => 2,
            'duracion_cita_minutos' => 45,
            'tema' => 'atelier',
            'color_primario' => 'azul',
            'color_acento' => '#D68723',
            'estilo_tarjetas' => 'editorial',
            'estilo_navbar' => 'classic',
        ])
        ->assertRedirect(route('ajustes.index'))
        ->assertSessionHasErrors('color_primario');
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
    $this->get(route('citas.index'))->assertRedirect(route('platform.login'));
    $this->get(route('inventario.index'))->assertRedirect(route('platform.login'));
    $this->get(route('ajustes.index'))->assertRedirect(route('platform.login'));
    $this->get(route('login'))->assertOk();

    $this->actingAs(User::role('cliente')->firstOrFail())
        ->get(route('inventario.index'))
        ->assertForbidden();
    $this->actingAs(User::role('modista_sastre')->firstOrFail())
        ->get(route('carrito.index'))
        ->assertForbidden();

    $this->actingAs(User::role('cliente')->firstOrFail());
    $prenda = Prenda::firstOrFail();
    $this->get(route('inventario.prendas.edit', ['prenda' => $prenda]))->assertForbidden();
    $this->put(route('inventario.prendas.update', ['prenda' => $prenda]), [])->assertForbidden();
    $this->get(route('ajustes.index'))->assertForbidden();
});

test('el menú solo muestra las opciones permitidas por rol', function (): void {
    $staff = User::role('modista_sastre')->firstOrFail();

    $this->actingAs($staff)
        ->get(route('catalogo.index'))
        ->assertSee(route('citas.index'), false)
        ->assertSee(route('inventario.index'), false)
        ->assertSee(route('pedidos.index'), false)
        ->assertDontSee('href="'.route('carrito.index').'"', false)
        ->assertDontSee('href="'.route('ajustes.index').'"', false);

    $this->actingAs(User::role('cliente')->firstOrFail())
        ->get(route('catalogo.index'))
        ->assertDontSee('href="'.route('citas.index').'"', false)
        ->assertDontSee('href="'.route('inventario.index').'"', false)
        ->assertDontSee('href="'.route('pedidos.index').'"', false)
        ->assertSee(route('pedidos.mine'), false)
        ->assertSee(route('carrito.index'), false)
        ->assertDontSee('href="'.route('ajustes.index').'"', false);
});

test('el menú de invitados presenta una sola entrada de inicio de sesión', function (): void {
    $response = $this->get(route('catalogo.index'));

    expect(substr_count($response->getContent(), 'href="'.route('login').'"'))->toBe(1)
        ->and($response->getContent())->toContain('href="'.route('carrito.index').'"');
});

test('Spatie asigna permisos de atelier según el rol', function (): void {
    $administrador = User::role('administrador')->firstOrFail();
    $modista = User::role('modista_sastre')->firstOrFail();
    $cliente = User::role('cliente')->firstOrFail();

    expect($administrador->can('gestionar-ajustes'))->toBeTrue()
        ->and($modista->can('ver-pedidos'))->toBeTrue()
        ->and($modista->can('gestionar-citas'))->toBeTrue()
        ->and($modista->can('gestionar-ajustes'))->toBeFalse()
        ->and($cliente->can('ver-citas'))->toBeFalse()
        ->and($cliente->can('ver-mis-pedidos'))->toBeTrue();
});

test('la migración habilita pedidos para roles existentes sin reemplazar sus permisos', function (): void {
    $administrador = Role::findByName('administrador', 'web');
    $personal = Role::findByName('modista_sastre', 'web');
    $cliente = Role::findByName('cliente', 'web');
    $rolSecundario = Role::findOrCreate('rol-secundario-prueba', 'web');
    $permisoPropio = Permission::findOrCreate('permiso-propio-prueba', 'web');
    $permisoPedidos = Permission::findOrCreate('ver-pedidos', 'web');

    $administrador->givePermissionTo($permisoPropio);
    $administrador->revokePermissionTo(['ver-pedidos', 'gestionar-pedidos']);
    $personal->revokePermissionTo(['ver-pedidos', 'gestionar-pedidos']);
    $cliente->revokePermissionTo('ver-mis-pedidos');
    $rolSecundario->givePermissionTo($permisoPedidos);

    $migration = require database_path('migrations/2026_12_03_130100_grant_order_permissions_to_existing_roles.php');
    $migration->up();

    expect($administrador->fresh()->hasPermissionTo('ver-pedidos'))->toBeTrue()
        ->and($administrador->fresh()->hasPermissionTo('gestionar-pedidos'))->toBeTrue()
        ->and($administrador->fresh()->hasPermissionTo('permiso-propio-prueba'))->toBeTrue()
        ->and($personal->fresh()->hasPermissionTo('ver-pedidos'))->toBeTrue()
        ->and($personal->fresh()->hasPermissionTo('gestionar-pedidos'))->toBeTrue()
        ->and($cliente->fresh()->hasPermissionTo('ver-mis-pedidos'))->toBeTrue();

    $migration->down();

    expect(Permission::findByName('ver-pedidos', 'web')->exists)->toBeTrue()
        ->and($rolSecundario->fresh()->hasPermissionTo('ver-pedidos'))->toBeTrue()
        ->and($administrador->fresh()->hasPermissionTo('ver-pedidos'))->toBeFalse();
});

test('una persona invitada puede crear y consultar un pedido desde su carrito', function (): void {
    $unit = UnidadPrenda::with('prenda')
        ->where('estado', 'disponible')
        ->where('sku', '!=', '#GL-101')
        ->firstOrFail();
    $start = now()->addDays(60);
    $end = $start->copy()->addDays(3);

    $this->post(route('carrito.items.store'), [
        'unidad_prenda_id' => $unit->getRouteKey(),
        'fecha_inicio' => $start->toDateString(),
        'fecha_fin' => $end->toDateString(),
    ])->assertRedirect(route('carrito.index'));

    $guestItem = ItemCarrito::whereNull('usuario_id')
        ->where('sesion_id', session()->getId())
        ->where('unidad_prenda_id', $unit->id)
        ->firstOrFail();
    expect($guestItem->fecha_inicio->toDateString())->toBe($start->toDateString());

    $this->withCookie(config('session.cookie'), $guestItem->sesion_id)
        ->post(route('carrito.checkout'), [
            'nombre_cliente' => 'Laura Invitada',
            'correo_cliente' => 'laura.invitada@example.test',
            'telefono_cliente' => '+57 311 111 2233',
            'metodo_entrega' => 'domicilio_vip',
            'direccion_envio' => 'Calle 10 # 20-30, Bogotá',
        ])->assertRedirect();

    $pedido = Pedido::where('correo_cliente', 'laura.invitada@example.test')->firstOrFail();
    expect($pedido->usuario_id)->toBeNull()
        ->and($pedido->estado)->toBe('pendiente_abono')
        ->and((float) $pedido->costo_envio)->toBe(35000.0)
        ->and($pedido->reservas()->count())->toBe(1);

    $this->assertDatabaseHas('reservas', [
        'pedido_id' => $pedido->id,
        'usuario_id' => null,
        'unidad_prenda_id' => $unit->id,
    ]);
    $this->assertDatabaseMissing('items_carrito', ['id' => $guestItem->id]);
    $this->get(route('pedidos.seguimiento', ['token' => $pedido->token_seguimiento]))
        ->assertOk()
        ->assertSee($pedido->codigo_pedido)
        ->assertSee($unit->prenda->nombre);
});

test('el checkout autenticado usa los datos de contacto de la cuenta y no los enviados por el cliente', function (): void {
    $customer = User::role('cliente')->firstOrFail();
    $unit = UnidadPrenda::where('estado', 'disponible')
        ->where('sku', '!=', '#GL-101')
        ->firstOrFail();
    $start = now()->addDays(80);

    $this->actingAs($customer)
        ->post(route('carrito.items.store'), [
            'unidad_prenda_id' => $unit->getRouteKey(),
            'fecha_inicio' => $start->toDateString(),
            'fecha_fin' => $start->copy()->addDays(3)->toDateString(),
        ])->assertRedirect(route('carrito.index'));

    $this->post(route('carrito.checkout'), [
        'nombre_cliente' => 'Identidad incorrecta',
        'correo_cliente' => 'otro@example.test',
        'telefono_cliente' => '+57 300 000 0000',
        'metodo_entrega' => 'retiro_boutique',
    ])->assertRedirect();

    $pedido = Pedido::latest('id')->firstOrFail();
    expect($pedido->usuario_id)->toBe($customer->id)
        ->and($pedido->nombre_cliente)->toBe($customer->name)
        ->and($pedido->correo_cliente)->toBe($customer->email)
        ->and($pedido->telefono_cliente)->toBe($customer->telefono);
});

test('clientes consultan solo sus pedidos y el personal puede filtrar pedidos', function (): void {
    $cliente = User::role('cliente')->firstOrFail();
    $otroCliente = User::role('cliente')->whereKeyNot($cliente->id)->firstOrFail();
    $crearPedido = function (User $usuario, string $codigo): Pedido {
        return Pedido::create([
            'codigo_pedido' => $codigo,
            'token_seguimiento' => str_repeat('T', 60).substr((string) $usuario->id, -4),
            'usuario_id' => $usuario->id,
            'nombre_cliente' => $usuario->name,
            'correo_cliente' => $usuario->email,
            'telefono_cliente' => '+57 300 000 1111',
            'subtotal_alquiler' => 100000,
            'total' => 100000,
            'monto_abono' => 30000,
            'saldo_pendiente' => 70000,
        ]);
    };

    $pedidoCliente = $crearPedido($cliente, 'PED-CLIENTE-001');
    $pedidoAjeno = $crearPedido($otroCliente, 'PED-AJENO-001');

    $this->actingAs($cliente)
        ->get(route('pedidos.mine'))
        ->assertOk()
        ->assertSee($pedidoCliente->codigo_pedido)
        ->assertDontSee($pedidoAjeno->codigo_pedido)
        ->assertSee(route('pedidos.seguimiento', ['token' => $pedidoCliente->token_seguimiento]), false);

    $this->actingAs(User::role('modista_sastre')->firstOrFail())
        ->get(route('pedidos.index', ['q' => 'PED-CLIENTE-001', 'estado' => 'pendiente_abono']))
        ->assertOk()
        ->assertSee($pedidoCliente->codigo_pedido)
        ->assertDontSee($pedidoAjeno->codigo_pedido)
        ->assertSee('Filtrar');

    $this->actingAs(User::role('administrador')->firstOrFail())
        ->get(route('pedidos.index'))
        ->assertOk()
        ->assertSee($pedidoCliente->codigo_pedido);
});

test('iniciar sesión asocia el carrito de invitado con la cuenta cliente', function (): void {
    $unit = UnidadPrenda::where('estado', 'disponible')
        ->where('sku', '!=', '#GL-101')
        ->firstOrFail();
    $start = now()->addDays(70);

    $this->post(route('carrito.items.store'), [
        'unidad_prenda_id' => $unit->getRouteKey(),
        'fecha_inicio' => $start->toDateString(),
        'fecha_fin' => $start->copy()->addDays(2)->toDateString(),
    ])->assertRedirect(route('carrito.index'));

    $guestItem = ItemCarrito::whereNull('usuario_id')
        ->where('unidad_prenda_id', $unit->id)
        ->firstOrFail();
    expect($guestItem->sesion_id)->toBe(session()->getId());

    $client = User::role('cliente')->where('email', 'camila.restrepo@correo.com')->firstOrFail();
    $this->withCookie(config('session.cookie'), $guestItem->sesion_id)
        ->post(route('login.store'), [
            'email' => $client->email,
            'password' => 'test-client-password',
        ])->assertRedirect(route('catalogo.index'));

    expect($guestItem->fresh()->usuario_id)->toBe($client->id);
    $this->assertDatabaseHas('items_carrito', [
        'usuario_id' => $client->id,
        'sesion_id' => null,
        'unidad_prenda_id' => $unit->id,
    ]);
    $this->actingAs($client)->get(route('carrito.index'))
        ->assertOk()
        ->assertSee($unit->sku);
    $this->get(route('pedidos.mine'))->assertOk();
});

test('administradores y empleados pueden actualizar pedidos y el tracking manual', function (): void {
    $client = User::role('cliente')->firstOrFail();
    $pedido = Pedido::create([
        'codigo_pedido' => 'PED-TEST-10001',
        'token_seguimiento' => str_repeat('T', 64),
        'usuario_id' => $client->id,
        'nombre_cliente' => $client->name,
        'correo_cliente' => $client->email,
        'telefono_cliente' => '+57 300 000 1111',
        'metodo_entrega' => 'domicilio_vip',
        'direccion_envio' => 'Carrera 10 # 20-30, Bogotá',
        'subtotal_alquiler' => 300000,
        'monto_deposito_garantia' => 0,
        'costo_envio' => 35000,
        'total' => 335000,
        'monto_abono' => 90000,
        'saldo_pendiente' => 245000,
        'estado' => 'pendiente_abono',
        'estado_envio' => 'pendiente',
    ]);

    $this->actingAs(User::role('modista_sastre')->firstOrFail())
        ->get(route('pedidos.show', ['pedido' => $pedido]))
        ->assertOk()
        ->assertSee($pedido->codigo_pedido)
        ->assertSee($client->email);

    $updateResponse = $this->patch(route('pedidos.update', ['pedido' => $pedido]), [
        'estado' => 'confirmada',
        'estado_envio' => 'en_transito',
        'transportadora' => 'Servientrega',
        'numero_guia' => 'GUIA-12345',
        'descripcion_seguimiento' => 'El paquete fue recibido por la transportadora.',
    ]);
    $updateResponse->assertRedirect();
    $this->get($updateResponse->headers->get('Location'))
        ->assertOk()
        ->assertSee($pedido->codigo_pedido);

    expect($pedido->fresh()->estado)->toBe('confirmada')
        ->and($pedido->fresh()->estado_envio)->toBe('en_transito')
        ->and($pedido->fresh()->numero_guia)->toBe('GUIA-12345');
    $this->assertDatabaseHas('seguimientos_envio', [
        'pedido_id' => $pedido->id,
        'estado' => 'en_transito',
        'descripcion' => 'El paquete fue recibido por la transportadora.',
    ]);

    $this->actingAs(User::role('administrador')->firstOrFail())
        ->get(route('pedidos.show', ['pedido' => $pedido]))
        ->assertOk()
        ->assertSee($pedido->codigo_pedido);

    $this->actingAs($client)->get(route('pedidos.index'))->assertForbidden();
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
    $this->get(route('platform.login'))->assertOk();

    $this->post(route('platform.login.store'), [
        'email' => 'admin@galasoft.co',
        'password' => 'test-admin-password',
    ])->assertRedirect(route('citas.index'));

    Auth::forgetGuards();
    $this->post(route('platform.logout'))
        ->assertRedirect(route('platform.home'))
        ->assertSessionHas('status');

    $this->assertGuest();
});

test('los formularios de logout usan el host correcto para plataforma y tienda', function (): void {
    config(['app.url' => 'http://localhost:8000']);

    $admin = User::role('administrador')->firstOrFail();
    $this->actingAs($admin)
        ->get('http://127.0.0.1:8000/gala-atelier')
        ->assertOk()
        ->assertSee('action="http://127.0.0.1:8000/logout"', false);

    $client = User::role('cliente')->firstOrFail();
    $this->actingAs($client)
        ->get('http://localhost:8000/gala-atelier')
        ->assertOk()
        ->assertSee('action="http://localhost:8000/gala-atelier/logout"', false);
});

test('el logout de clientes invalida la sesión y vuelve al catálogo de su empresa', function (): void {
    $empresa = app(TenantContext::class)->empresa();
    $client = User::role('cliente')->firstOrFail();

    $this->actingAs($client)
        ->post(route('logout', ['empresa' => $empresa->slug]))
        ->assertRedirect(route('catalogo.index', ['empresa' => $empresa->slug]))
        ->assertSessionHas('status', 'Sesión cerrada correctamente.');

    $this->assertGuest();
});

test('el registro público crea solo una cuenta cliente y valida la contraseña', function (): void {
    $this->get(route('register'))
        ->assertOk()
        ->assertSee('Crear cuenta');

    $admin = User::role('administrador')->firstOrFail();
    $this->from(route('register'))
        ->post(route('register.store'), [
            'name' => 'Cliente del mismo correo',
            'email' => $admin->email,
            'password' => 'ClienteSeguro2026!',
            'password_confirmation' => 'ClienteSeguro2026!',
            'role' => 'administrador',
        ])
        ->assertRedirect(route('catalogo.index'))
        ->assertSessionHasNoErrors();

    $client = User::where('email', $admin->email)
        ->where('tipo_cuenta', User::ACCOUNT_CUSTOMER)
        ->firstOrFail();
    expect(User::where('email', $admin->email)->count())->toBe(2)
        ->and($client->getRoleNames()->all())->toBe(['cliente'])
        ->and($client->tipo_cuenta)->toBe(User::ACCOUNT_CUSTOMER)
        ->and($admin->tipo_cuenta)->toBe(User::ACCOUNT_STAFF)
        ->and($client->can('ver-mis-pedidos'))->toBeTrue()
        ->and($client->can('gestionar-ajustes'))->toBeFalse()
        ->and($client->password)->not->toBe('ClienteSeguro2026!');
    $this->assertAuthenticatedAs($client);

    $this->post(route('logout'));
    $this->post(route('login.store'), [
        'email' => $admin->email,
        'password' => 'ClienteSeguro2026!',
    ])->assertRedirect(route('catalogo.index'));
    $this->assertAuthenticatedAs($client);
    $this->post(route('logout'));

    $this->post(route('platform.login.store'), [
        'email' => $admin->email,
        'password' => 'test-admin-password',
    ])->assertRedirect(route('citas.index'));
    $this->assertAuthenticatedAs($admin);
    $this->post(route('platform.logout'));

    $this->from(route('register'))
        ->post(route('register.store'), [
            'name' => 'Cliente duplicado',
            'email' => $admin->email,
            'password' => 'ClienteSeguro2026!',
            'password_confirmation' => 'ClienteSeguro2026!',
        ])
        ->assertRedirect(route('register'))
        ->assertSessionHasErrors([
            'email' => 'Este correo electrónico ya está registrado en esta tienda. Inicia sesión o usa otro correo.',
        ]);
    expect(User::where('email', $admin->email)->where('tipo_cuenta', User::ACCOUNT_CUSTOMER)->count())->toBe(1);

    $this->from(route('register'))
        ->post(route('register.store'), [
            'name' => 'Cliente débil',
            'email' => 'debil@example.test',
            'password' => 'weak',
            'password_confirmation' => 'weak',
        ])
        ->assertSessionHasErrors('password');
    expect(User::where('email', 'debil@example.test')->exists())->toBeFalse();
});

test('las empresas aíslan catálogo, roles, sesiones e IDs cifrados', function (): void {
    $tenant = app(TenantContext::class);
    $empresaA = $tenant->empresa();
    $clienteA = User::role('cliente')->where('email', 'camila.restrepo@correo.com')->firstOrFail();
    $adminA = User::role('administrador')->firstOrFail();
    $roles = app(AtelierRolePermissions::class);

    $empresaB = Empresa::create([
        'nombre_comercial' => 'Atelier B',
        'slug' => 'atelier-b',
        'email_contacto' => 'contacto@atelier-b.example.test',
    ]);
    $tenant->set($empresaB);
    $roles->ensureAll();

    $clienteB = User::create([
        'name' => 'Cliente de Atelier B',
        'email' => $clienteA->email,
        'password' => 'ClienteSeguro2026!',
        'tipo_cuenta' => User::ACCOUNT_CUSTOMER,
    ]);
    $clienteB->assignRole('cliente');

    $categoriaB = Categoria::create([
        'nombre' => 'Categoría privada B',
        'slug' => 'categoria-privada-b',
    ]);
    $prendaB = Prenda::create([
        'categoria_id' => $categoriaB->id,
        'nombre' => 'Prenda privada B',
        'slug' => 'prenda-privada-b',
        'descripcion' => 'Solo pertenece a Atelier B.',
        'composicion_tela' => 'Seda',
        'tarifa_alquiler_dia' => 150000,
        'deposito_garantia' => 0,
        'activo' => true,
    ]);
    $unidadB = UnidadPrenda::create([
        'prenda_id' => $prendaB->id,
        'sku' => 'ATL-B-001',
        'talla' => 'M',
        'estado' => 'disponible',
        'token_codigo_qr' => 'QR-ATELIER-B-001',
    ]);

    expect($clienteB->empresa_id)->toBe($empresaB->id)
        ->and($clienteA->empresa_id)->toBe($empresaA->id)
        ->and($clienteB->hasRole('cliente'))->toBeTrue();

    $tenant->set($empresaA);
    $this->actingAs($adminA)
        ->get(route('catalogo.index', ['empresa' => $empresaA->slug]))
        ->assertOk()
        ->assertDontSee('Prenda privada B');

    Storage::fake('public');
    $this->post(route('inventario.store', ['empresa' => $empresaA->slug]), [
        'nombre' => 'Referencia externa',
        'composicion_tela' => 'Seda',
        'categoria_id' => $categoriaB->getRouteKey(),
        'talla' => 'M',
        'tarifa_alquiler_dia' => 150000,
        'imagen' => validPngUpload('referencia-externa.png'),
    ])->assertSessionHasErrors('categoria_id');

    $this->post(route('logout', ['empresa' => $empresaA->slug]));
    $this->post(route('carrito.items.store', ['empresa' => $empresaA->slug]), [
        'unidad_prenda_id' => $unidadB->getRouteKey(),
        'fecha_inicio' => now()->addDays(30)->toDateString(),
        'fecha_fin' => now()->addDays(32)->toDateString(),
    ])->assertSessionHasErrors('unidad_prenda_id');

    $this->actingAs($adminA);
    $this->get(route('inventario.prendas.edit', [
        'empresa' => $empresaA->slug,
        'prenda' => $prendaB,
    ]))->assertNotFound();

    $this->get(route('catalogo.index', ['empresa' => $empresaB->slug]))
        ->assertNotFound();

    $this->post(route('logout', ['empresa' => $empresaA->slug]));
    $this->get(route('catalogo.index', ['empresa' => $empresaB->slug]))
        ->assertOk()
        ->assertSee('Prenda privada B');

    $this->actingAs($clienteB)
        ->get('/')
        ->assertOk()
        ->assertSee('Tu atelier,');
});

test('una empresa se registra con administrador aislado y correo reutilizable por tenant', function (): void {
    $this->get(route('empresas.register'))
        ->assertOk()
        ->assertSee('Crea el espacio de tu empresa');

    $this->post(route('empresas.register.store'), [
        'nombre_comercial' => 'Atelier Nuevo',
        'email_contacto' => 'contacto@atelier-nuevo.example.test',
        'name' => 'Administradora nueva',
        'email' => 'camila.restrepo@correo.com',
        'password' => 'AdminTenantSeguro2026!',
        'password_confirmation' => 'AdminTenantSeguro2026!',
    ])->assertRedirect();

    $empresa = Empresa::where('slug', 'atelier-nuevo')->firstOrFail();
    $owner = User::where('empresa_id', $empresa->id)
        ->where('email', 'camila.restrepo@correo.com')
        ->firstOrFail();

    expect($owner->hasRole('administrador'))->toBeTrue()
        ->and($owner->can('gestionar-usuarios'))->toBeTrue()
        ->and($owner->activo)->toBeTrue();
    $this->assertAuthenticatedAs($owner);
});

test('el administrador gestiona roles personalizados, perfiles y estado de cuenta', function (): void {
    $admin = User::role('administrador')->firstOrFail();
    $this->actingAs($admin)
        ->post(route('usuarios.roles.store'), [
            'name' => 'encargado_inventario',
            'permissions' => ['ver-inventario', 'gestionar-inventario'],
        ])->assertRedirect(route('usuarios.roles'));

    $this->from(route('usuarios.roles'))
        ->post(route('usuarios.roles.store'), [
            'name' => 'administrador_delegado',
            'permissions' => ['gestionar-usuarios'],
        ])->assertSessionHasErrors('permissions.0');

    $this->post(route('usuarios.store'), [
        'name' => 'Encargada de inventario',
        'email' => 'encargada@example.test',
        'role' => 'encargado_inventario',
        'password' => 'EncargadaSegura2026!',
        'password_confirmation' => 'EncargadaSegura2026!',
    ])->assertRedirect(route('usuarios.index'));

    $employee = User::where('email', 'encargada@example.test')->firstOrFail();
    expect($employee->can('gestionar-inventario'))->toBeTrue()
        ->and($employee->can('gestionar-ajustes'))->toBeFalse();

    $this->post(route('platform.logout'));
    $this->post(route('platform.login.store'), [
        'email' => $employee->email,
        'password' => 'EncargadaSegura2026!',
    ])->assertRedirect(route('inventario.index'));
    $this->assertAuthenticatedAs($employee);
    $this->post(route('platform.logout'));
    $this->actingAs($admin);

    $this->put(route('perfil.update'), [
        'name' => 'Administradora actualizada',
        'telefono' => '+57 300 000 1111',
    ])->assertRedirect();
    expect($admin->fresh()->name)->toBe('Administradora actualizada');

    $this->patch(route('usuarios.status.update', ['user' => $employee]), ['activo' => '0'])
        ->assertRedirect(route('usuarios.index'));
    expect($employee->fresh()->activo)->toBeFalse();

    $this->post(route('platform.logout'));
    $this->post(route('platform.login.store'), [
        'email' => $employee->email,
        'password' => 'EncargadaSegura2026!',
    ])->assertSessionHasErrors('email');
    $this->assertGuest();
});

test('solo el administrador puede crear cuentas y asignar roles autorizados', function (): void {
    $admin = User::role('administrador')->firstOrFail();
    $this->actingAs($admin)
        ->get(route('usuarios.index'))
        ->assertOk()
        ->assertSee($admin->email)
        ->assertDontSee('camila.restrepo@correo.com')
        ->assertSee('Usuarios y roles');
    $this->get(route('usuarios.create'))
        ->assertOk()
        ->assertDontSee('<option value="cliente"', false);
    $this->get(route('usuarios.roles'))
        ->assertOk()
        ->assertDontSee('<span>cliente</span>', false);

    $this->post(route('usuarios.store'), [
        'name' => 'Nueva modista',
        'email' => 'nueva.modista@example.test',
        'telefono' => '+57 300 555 1212',
        'role' => 'modista_sastre',
        'password' => 'ModistaSegura2026!',
        'password_confirmation' => 'ModistaSegura2026!',
    ])->assertRedirect(route('usuarios.index'));

    $created = User::where('email', 'nueva.modista@example.test')->firstOrFail();
    expect($created->hasRole('modista_sastre'))->toBeTrue()
        ->and($created->can('gestionar-citas'))->toBeTrue()
        ->and($created->can('gestionar-ajustes'))->toBeFalse();

    $this->actingAs(User::role('modista_sastre')->firstOrFail())
        ->get(route('usuarios.index'))
        ->assertForbidden();
    $this->post(route('usuarios.store'), [
        'name' => 'Intento público',
        'email' => 'intento@example.test',
        'role' => 'administrador',
        'password' => 'IntentoSeguro2026!',
        'password_confirmation' => 'IntentoSeguro2026!',
    ])->assertForbidden();
    expect(User::where('email', 'intento@example.test')->exists())->toBeFalse();

    $this->actingAs($admin)
        ->post(route('usuarios.store'), [
            'name' => 'Cliente fuera de sección',
            'email' => 'cliente.fuera@example.test',
            'role' => 'cliente',
            'password' => 'ClienteSeguro2026!',
            'password_confirmation' => 'ClienteSeguro2026!',
        ])
        ->assertSessionHasErrors('role');
    expect(User::where('email', 'cliente.fuera@example.test')->exists())->toBeFalse();
});

test('el acceso de tienda es para clientes y GalaSoft autentica al equipo', function (): void {
    $this->get(route('platform.login'))
        ->assertOk()
        ->assertSee('Acceso de equipo')
        ->assertSee('administradores y empleados')
        ->assertDontSee('Regístrate como cliente');
    $this->get(route('login'))
        ->assertOk()
        ->assertSee('Acceso de clientes')
        ->assertSee('GalaSoft Atelier')
        ->assertSee('Accede al panel de GalaSoft')
        ->assertDontSee('administrador, empleado o cliente');
    $client = User::role('cliente')->firstOrFail();
    $staff = User::role('modista_sastre')->firstOrFail();
    $admin = User::role('administrador')->firstOrFail();
    $this->get('/cliente/login')->assertNotFound();

    $this->post(route('login.store'), [
        'email' => 'camila.restrepo@correo.com',
        'password' => 'test-client-password',
    ])->assertRedirect(route('catalogo.index'));

    $this->assertAuthenticatedAs($client);
    $this->get(route('login'))->assertRedirect(route('catalogo.index'));
    $this->get(route('citas.index'))->assertForbidden();
    $this->post(route('logout'));

    $this->post(route('login.store'), [
        'email' => 'admin@galasoft.co',
        'password' => 'test-admin-password',
    ])->assertSessionHasErrors('email');
    $this->assertGuest();

    $this->post(route('platform.login.store'), [
        'email' => 'camila.restrepo@correo.com',
        'password' => 'test-client-password',
    ])->assertSessionHasErrors('email');
    $this->assertGuest();

    $this->post(route('platform.login.store'), [
        'email' => 'modista@galasoft.co',
        'password' => 'test-staff-password',
    ])->assertRedirect(route('citas.index'));

    $this->assertAuthenticatedAs($staff);
    $this->post(route('platform.logout'));

    $this->post(route('platform.login.store'), [
        'email' => 'admin@galasoft.co',
        'password' => 'test-admin-password',
    ])->assertRedirect(route('citas.index'));

    $this->assertAuthenticatedAs($admin);
});

test('GalaSoft detecta el tenant por credenciales y permite desambiguar cuentas repetidas', function (): void {
    $empresaA = Empresa::where('slug', config('galasoft.tenant_default_slug'))->firstOrFail();
    $empresaB = Empresa::create([
        'nombre_comercial' => 'Atelier Segundo',
        'slug' => 'atelier-segundo',
    ]);
    $tenant = app(TenantContext::class);
    $tenant->set($empresaB);
    app(AtelierRolePermissions::class)->ensureAll();

    $adminB = User::create([
        'name' => 'Administradora B',
        'email' => 'admin@galasoft.co',
        'password' => 'test-admin-password',
    ]);
    $adminB->assignRole('administrador');
    $tenant->clear();

    $this->post(route('platform.login.store'), [
        'email' => 'admin@galasoft.co',
        'password' => 'test-admin-password',
    ])->assertSessionHasErrors('empresa');
    $this->assertGuest();

    $this->post(route('platform.login.store'), [
        'empresa' => $empresaB->slug,
        'email' => 'admin@galasoft.co',
        'password' => 'test-admin-password',
    ])->assertRedirect(route('citas.index', ['empresa' => $empresaB->slug]));

    $this->assertAuthenticatedAs($adminB);
    $this->get(route('citas.index', ['empresa' => $empresaB->slug]))
        ->assertOk()
        ->assertSee('Atelier Segundo');
    $this->get(route('citas.index', ['empresa' => $empresaA->slug]))
        ->assertNotFound();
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
