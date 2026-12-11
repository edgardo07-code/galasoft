<?php

use App\Mail\ResetPasswordMail;
use App\Models\Empresa;
use App\Models\User;
use App\Services\AtelierRolePermissions;
use App\Support\TenantContext;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

uses(RefreshDatabase::class);

beforeEach(function (): void {
    $this->seed(DatabaseSeeder::class);
});

function resetMailFor(User $user): ResetPasswordMail
{
    $mail = null;

    Mail::assertSent(ResetPasswordMail::class, function (ResetPasswordMail $sent) use ($user, &$mail): bool {
        if (! $sent->hasTo($user->email)) {
            return false;
        }

        $mail = $sent;

        return true;
    });

    return $mail ?? throw new RuntimeException('No se capturó el correo de recuperación.');
}

test('los accesos muestran el enlace para recuperar la contraseña', function (): void {
    $this->get(route('login'))
        ->assertOk()
        ->assertSee('¿Olvidaste tu contraseña?');

    $this->get(route('platform.login'))
        ->assertOk()
        ->assertSee('¿Olvidaste tu contraseña?');
});

test('un cliente solicita y usa el enlace de recuperación dentro de su empresa', function (): void {
    Mail::fake();

    $client = User::where('email', 'camila.restrepo@correo.com')
        ->where('tipo_cuenta', User::ACCOUNT_CUSTOMER)
        ->firstOrFail();
    $empresa = $client->empresa;

    $this->from(route('password.request'))
        ->post(route('password.email', ['empresa' => $empresa->slug]), [
            'email' => $client->email,
        ])
        ->assertRedirect(route('password.request', ['empresa' => $empresa->slug]))
        ->assertSessionHas('status', __('passwords.sent'));

    $mail = resetMailFor($client);
    $clave = $client->empresa_id.'|cliente|'.$client->email;

    expect(DB::table('password_reset_tokens')->where('email', $clave)->exists())->toBeTrue();

    $this->get(route('password.reset', [
        'empresa' => $empresa->slug,
        'user' => $client->getRouteKey(),
        'token' => $mail->token,
    ]))
        ->assertOk()
        ->assertSee('Crea una nueva contraseña')
        ->assertSee($client->email);

    $this->post(route('password.store', [
        'empresa' => $empresa->slug,
        'user' => $client->getRouteKey(),
        'token' => $mail->token,
    ]), [
        'password' => 'NuevaClave2026!',
        'password_confirmation' => 'NuevaClave2026!',
    ])
        ->assertRedirect(route('login', ['empresa' => $empresa->slug]))
        ->assertSessionHas('status', __('passwords.reset'));

    $actualizado = User::withoutGlobalScopes()->findOrFail($client->id);

    expect(Hash::check('NuevaClave2026!', $actualizado->password))->toBeTrue()
        ->and(DB::table('password_reset_tokens')->where('email', $clave)->exists())->toBeFalse();
});

test('un miembro del equipo solicita y usa el enlace de recuperación', function (): void {
    Mail::fake();

    $staff = User::where('email', 'admin@galasoft.co')
        ->where('tipo_cuenta', User::ACCOUNT_STAFF)
        ->firstOrFail();

    $this->post(route('platform.password.email'), [
        'email' => $staff->email,
    ])
        ->assertRedirect(route('platform.password.request'))
        ->assertSessionHas('status', __('passwords.sent'));

    $mail = resetMailFor($staff);
    $clave = $staff->empresa_id.'|personal|'.$staff->email;

    $this->get(route('platform.password.reset', [
        'user' => $staff->getRouteKey(),
        'token' => $mail->token,
    ]))
        ->assertOk()
        ->assertSee('Crea una nueva contraseña')
        ->assertSee($staff->email);

    $this->post(route('platform.password.store', [
        'user' => $staff->getRouteKey(),
        'token' => $mail->token,
    ]), [
        'password' => 'EquipoClave2026!',
        'password_confirmation' => 'EquipoClave2026!',
    ])
        ->assertRedirect(route('platform.login'))
        ->assertSessionHas('status', __('passwords.reset'));

    $actualizado = User::withoutGlobalScopes()->findOrFail($staff->id);

    expect(Hash::check('EquipoClave2026!', $actualizado->password))->toBeTrue()
        ->and(DB::table('password_reset_tokens')->where('email', $clave)->exists())->toBeFalse();
});

test('la recuperación de tienda solo usa la cuenta cliente de esa empresa', function (): void {
    Mail::fake();

    $tenant = app(TenantContext::class);
    $empresaA = Empresa::where('slug', config('galasoft.tenant_default_slug'))->firstOrFail();
    $clienteA = User::where('email', 'camila.restrepo@correo.com')
        ->where('tipo_cuenta', User::ACCOUNT_CUSTOMER)
        ->firstOrFail();

    $empresaB = Empresa::create([
        'nombre_comercial' => 'Atelier Segundo',
        'slug' => 'atelier-segundo',
        'email_contacto' => 'contacto@atelier-segundo.example.test',
    ]);

    $tenant->set($empresaB);
    app(AtelierRolePermissions::class)->ensureAll();

    $clienteB = User::create([
        'name' => 'Cliente de Atelier Segundo',
        'email' => $clienteA->email,
        'password' => 'OtraClave2026!',
        'tipo_cuenta' => User::ACCOUNT_CUSTOMER,
    ]);
    $clienteB->assignRole('cliente');

    $tenant->set($empresaA);

    $this->post(route('password.email', ['empresa' => $empresaA->slug]), [
        'email' => $clienteA->email,
    ])->assertRedirect(route('password.request', ['empresa' => $empresaA->slug]));

    Mail::assertSent(ResetPasswordMail::class, 1);
    Mail::assertSent(ResetPasswordMail::class, function (ResetPasswordMail $mail) use ($clienteA, $empresaA): bool {
        return (int) $mail->user->empresa_id === (int) $empresaA->id
            && $mail->hasTo($clienteA->email);
    });

    expect(DB::table('password_reset_tokens')
        ->where('email', $empresaA->id.'|cliente|'.$clienteA->email)
        ->exists())->toBeTrue()
        ->and(DB::table('password_reset_tokens')
            ->where('email', $empresaB->id.'|cliente|'.$clienteB->email)
            ->exists())->toBeFalse();
});

test('un correo repetido entre empresas exige elegir la empresa antes de enviar el enlace', function (): void {
    Mail::fake();

    $tenant = app(TenantContext::class);
    $empresaA = Empresa::where('slug', config('galasoft.tenant_default_slug'))->firstOrFail();
    $empresaB = Empresa::create([
        'nombre_comercial' => 'Atelier Segundo',
        'slug' => 'atelier-segundo',
        'email_contacto' => 'contacto@atelier-segundo.example.test',
    ]);

    $tenant->set($empresaB);
    app(AtelierRolePermissions::class)->ensureAll();

    $staffB = User::create([
        'name' => 'Administradora B',
        'email' => 'admin@galasoft.co',
        'password' => 'EquipoClave2026!',
        'tipo_cuenta' => User::ACCOUNT_STAFF,
    ]);
    $staffB->assignRole('administrador');
    $tenant->clear();

    $this->from(route('platform.password.request'))
        ->post(route('platform.password.email'), [
            'email' => 'admin@galasoft.co',
        ])
        ->assertRedirect(route('platform.password.request'))
        ->assertSessionHasErrors([
            'empresa' => __('passwords.ambiguous'),
        ]);

    Mail::assertNothingSent();

    $this->followingRedirects()
        ->from(route('platform.password.request'))
        ->post(route('platform.password.email'), [
            'email' => 'admin@galasoft.co',
        ])
        ->assertOk()
        ->assertSee('Selecciona tu empresa')
        ->assertSee('Atelier Segundo');

    Mail::assertNothingSent();

    $this->post(route('platform.password.email'), [
        'email' => 'admin@galasoft.co',
        'empresa' => $empresaB->slug,
    ])->assertRedirect(route('platform.password.request'));

    Mail::assertSent(ResetPasswordMail::class, function (ResetPasswordMail $mail) use ($staffB, $empresaB): bool {
        return $mail->hasTo($staffB->email)
            && (int) $mail->user->empresa_id === (int) $empresaB->id;
    });

    expect($empresaA->slug)->not->toBe($empresaB->slug)
        ->and(DB::table('password_reset_tokens')
            ->where('email', $empresaB->id.'|personal|'.$staffB->email)
            ->exists())->toBeTrue();
});

test('el enlace de recuperación vence y no cambia la contraseña', function (): void {
    Mail::fake();

    $client = User::where('email', 'camila.restrepo@correo.com')
        ->where('tipo_cuenta', User::ACCOUNT_CUSTOMER)
        ->firstOrFail();
    $empresa = $client->empresa;

    $this->post(route('password.email', ['empresa' => $empresa->slug]), [
        'email' => $client->email,
    ]);

    $mail = resetMailFor($client);
    $clave = $client->empresa_id.'|cliente|'.$client->email;

    DB::table('password_reset_tokens')
        ->where('email', $clave)
        ->update(['created_at' => now()->subMinutes(61)]);

    $this->get(route('password.reset', [
        'empresa' => $empresa->slug,
        'user' => $client->getRouteKey(),
        'token' => $mail->token,
    ]))
        ->assertRedirect(route('password.request', ['empresa' => $empresa->slug]))
        ->assertSessionHasErrors('token');

    $this->post(route('password.store', [
        'empresa' => $empresa->slug,
        'user' => $client->getRouteKey(),
        'token' => $mail->token,
    ]), [
        'password' => 'NuevaClave2026!',
        'password_confirmation' => 'NuevaClave2026!',
    ])
        ->assertRedirect(route('password.request', ['empresa' => $empresa->slug]))
        ->assertSessionHasErrors('token');

    $sinCambios = User::withoutGlobalScopes()->findOrFail($client->id);

    expect(Hash::check('test-client-password', $sinCambios->password))->toBeTrue()
        ->and(DB::table('password_reset_tokens')->where('email', $clave)->exists())->toBeFalse();
});

test('la nueva contraseña respeta la política y el enlace no cruza tipos de cuenta', function (): void {
    Mail::fake();

    $client = User::where('email', 'camila.restrepo@correo.com')
        ->where('tipo_cuenta', User::ACCOUNT_CUSTOMER)
        ->firstOrFail();
    $staff = User::where('email', 'admin@galasoft.co')
        ->where('tipo_cuenta', User::ACCOUNT_STAFF)
        ->firstOrFail();
    $empresa = $client->empresa;

    $this->post(route('password.email', ['empresa' => $empresa->slug]), [
        'email' => $client->email,
    ]);

    $mail = resetMailFor($client);

    $this->post(route('password.store', [
        'empresa' => $empresa->slug,
        'user' => $client->getRouteKey(),
        'token' => $mail->token,
    ]), [
        'password' => 'weak',
        'password_confirmation' => 'weak',
    ])->assertSessionHasErrors('password');

    expect(Hash::check('test-client-password', User::withoutGlobalScopes()->findOrFail($client->id)->password))->toBeTrue();

    $this->get(route('platform.password.reset', [
        'user' => $client->getRouteKey(),
        'token' => $mail->token,
    ]))->assertNotFound();

    $this->get(route('password.reset', [
        'empresa' => $empresa->slug,
        'user' => $staff->getRouteKey(),
        'token' => $mail->token,
    ]))->assertNotFound();
});

test('el correo de recuperación incluye el nombre, el enlace y el vencimiento', function (): void {
    $client = User::where('email', 'camila.restrepo@correo.com')
        ->where('tipo_cuenta', User::ACCOUNT_CUSTOMER)
        ->firstOrFail();

    $html = (new ResetPasswordMail(
        $client,
        'token-seguro',
        'https://example.test/restablecer-contrasena/token-seguro',
        60,
    ))->render();

    expect($html)->toContain('Restablece tu contraseña')
        ->toContain($client->name)
        ->toContain($client->empresa->nombre_comercial)
        ->toContain('token-seguro')
        ->toContain('60 minutos');
});

test('un correo desconocido no envía enlace ni revela si existe', function (): void {
    Mail::fake();

    $this->post(route('platform.password.email'), [
        'email' => 'nadie@example.test',
    ])
        ->assertRedirect(route('platform.password.request'))
        ->assertSessionHas('status', __('passwords.sent'));

    Mail::assertNothingSent();
    expect(DB::table('password_reset_tokens')->count())->toBe(0);
});
