<?php

use App\Models\Categoria;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;

uses(RefreshDatabase::class);

beforeEach(function (): void {
    $this->seed(DatabaseSeeder::class);
});

test('el registro de empresa conserva old y muestra errores y acciones tras fallar la validación', function (): void {
    $this->followingRedirects()
        ->from(route('empresas.register'))
        ->post(route('empresas.register.store'), [
            'nombre_comercial' => 'Atelier Prueba',
            'slug' => 'Mi Atelier!',
            'email_contacto' => 'contacto@atelier-prueba.example.test',
            'name' => 'Administradora Prueba',
            'email' => 'admin-prueba@example.test',
            'password' => 'corta',
            'password_confirmation' => 'otra',
        ])
        ->assertOk()
        ->assertSee('Atelier Prueba')
        ->assertSee('Mi Atelier!')
        ->assertSee('El identificador web solo admite letras minúsculas, números y guiones (sin espacios ni caracteres especiales).')
        ->assertSee('Crear empresa y cuenta administradora')
        ->assertSee('Volver al inicio')
        ->assertDontSee('value="corta"', false);
});

test('el alta de prenda reabre el modal y muestra errores por campo', function (): void {
    $this->actingAs(User::role('administrador')->firstOrFail());
    $categoria = Categoria::where('slug', 'vestidos')->firstOrFail();

    $this->followingRedirects()
        ->from(route('inventario.index'))
        ->post(route('inventario.store'), [
            'nombre' => 'Prenda con error',
            'composicion_tela' => 'Seda',
            'categoria_id' => $categoria->getRouteKey(),
            'talla' => 'M',
            'tarifa_alquiler_dia' => 100,
            'imagen' => UploadedFile::fake()->create('documento.pdf', 100, 'application/pdf'),
        ])
        ->assertOk()
        ->assertSee('Prenda con error')
        ->assertSee('Revisa los datos de la prenda:')
        ->assertSee('La fotografía del producto debe estar en formato JPG, PNG o WebP.')
        ->assertSee('Guardar Prenda');
});
