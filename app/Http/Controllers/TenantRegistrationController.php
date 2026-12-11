<?php

namespace App\Http\Controllers;

use App\Models\AjusteAtelier;
use App\Models\Categoria;
use App\Models\Empresa;
use App\Models\User;
use App\Services\AtelierRolePermissions;
use App\Support\TenantContext;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class TenantRegistrationController extends Controller
{
    private const RESERVED_SLUGS = [
        'api',
        'ajustes',
        'build',
        'carrito',
        'catalogo',
        'citas',
        'favicon-ico',
        'images',
        'inventario',
        'login',
        'logout',
        'mis-pedidos',
        'pedidos',
        'perfil',
        'registro',
        'registro-empresa',
        'storage',
        'usuarios',
        'up',
        'www',
    ];

    public function create(): View
    {
        return view('empresas.register');
    }

    public function store(Request $request, AtelierRolePermissions $roles, TenantContext $tenant): RedirectResponse
    {
        $data = $request->validate([
            'nombre_comercial' => ['required', 'string', 'max:120'],
            'slug' => ['nullable', 'string', 'regex:/^[a-z0-9-]+$/', 'min:3', 'max:80', 'unique:empresas,slug'],
            'identificacion' => ['nullable', 'string', 'max:50'],
            'email_contacto' => ['required', 'email', 'max:150'],
            'telefono' => ['nullable', 'string', 'max:40'],
            'name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:150'],
            'telefono_usuario' => ['nullable', 'string', 'max:25'],
            'password' => [
                'required',
                'confirmed',
                Password::min(12)->letters()->mixedCase()->numbers()->symbols(),
            ],
        ], [], [
            'nombre_comercial' => 'nombre comercial',
            'slug' => 'identificador web',
            'identificacion' => 'NIT o identificación',
            'email_contacto' => 'correo de la empresa',
            'telefono' => 'teléfono de la empresa',
            'name' => 'nombre completo',
            'email' => 'correo de acceso',
            'telefono_usuario' => 'teléfono del administrador',
            'password' => 'contraseña',
        ]);

        $slug = Str::slug(($data['slug'] ?? null) ?: $data['nombre_comercial']);
        $slug = $this->uniqueSlug($slug);

        $empresa = DB::transaction(function () use ($data, $slug, $roles, $tenant): Empresa {
            $empresa = Empresa::create([
                'nombre_comercial' => $data['nombre_comercial'],
                'slug' => $slug,
                'identificacion' => $data['identificacion'] ?? null,
                'email_contacto' => $data['email_contacto'],
                'telefono' => $data['telefono'] ?? null,
            ]);
            $tenant->set($empresa);
            URL::defaults(['empresa' => $empresa->slug]);
            $roles->ensureAll();
            foreach ([
                ['nombre' => 'Vestidos', 'slug' => 'vestidos'],
                ['nombre' => 'Trajes & Smokings', 'slug' => 'trajes-smokings'],
                ['nombre' => 'Alta Costura', 'slug' => 'alta-costura'],
            ] as $category) {
                Categoria::create($category);
            }
            AjusteAtelier::create([
                'nombre_comercial' => $empresa->nombre_comercial,
                'estilista_principal' => 'Equipo del atelier',
                'direccion_salon' => $empresa->direccion ?: 'Dirección pendiente de configurar',
                'telefono_conserjeria' => $empresa->telefono ?: '+57 000 000 0000',
                'horario_atencion' => 'Lun – Sáb · 10:00 a 19:00',
                'porcentaje_anticipo' => 30,
                'dias_alquiler_sugeridos' => 2,
                'duracion_cita_minutos' => 45,
            ]);

            $owner = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'telefono' => $data['telefono_usuario'] ?? null,
                'password' => $data['password'],
                'tipo_cuenta' => User::ACCOUNT_STAFF,
            ]);
            $owner->assignRole('administrador');

            return $empresa;
        });

        $owner = User::where('email', $data['email'])
            ->where('tipo_cuenta', User::ACCOUNT_STAFF)
            ->firstOrFail();
        Auth::login($owner);
        $request->session()->regenerate();

        return redirect()
            ->route('catalogo.index', ['empresa' => $empresa->slug])
            ->with('status', 'Empresa registrada. La cuenta inicial tiene el rol administrador.');
    }

    private function uniqueSlug(string $base): string
    {
        $base = $base !== '' ? $base : 'atelier';
        $slug = $base;
        $suffix = 2;

        while (Empresa::where('slug', $slug)->exists() || in_array($slug, self::RESERVED_SLUGS, true)) {
            $slug = $base.'-'.$suffix++;
        }

        return $slug;
    }
}
