<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Support\TenantContext;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Spatie\Permission\PermissionRegistrar;

class PlatformSessionController extends Controller
{
    private const PLATFORM_PERMISSIONS = [
        'ver-citas',
        'ver-inventario',
        'ver-pedidos',
        'gestionar-ajustes',
        'gestionar-usuarios',
    ];

    public function create(TenantContext $tenant): View|RedirectResponse
    {
        if ($tenant->empresa() !== null) {
            return redirect()->route('login', ['empresa' => $tenant->empresa()->slug]);
        }

        return view('auth.platform-login');
    }

    public function store(Request $request, TenantContext $tenant): RedirectResponse
    {
        abort_if($tenant->empresa() !== null, 404);

        $credentials = $request->validate([
            'empresa' => ['nullable', 'string', 'max:80'],
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $users = User::withoutGlobalScopes()
            ->where('email', $credentials['email'])
            ->where('activo', true)
            ->where('tipo_cuenta', User::ACCOUNT_STAFF)
            ->with('empresa')
            ->when(
                filled($credentials['empresa'] ?? null),
                fn ($query) => $query->whereHas(
                    'empresa',
                    fn ($empresaQuery) => $empresaQuery
                        ->where('slug', $credentials['empresa'])
                        ->where('activa', true),
                ),
            )
            ->get();

        $matchingUsers = [];

        try {
            foreach ($users as $user) {
                if ($user->empresa === null || ! $user->empresa->activa) {
                    continue;
                }

                if (! Hash::check($credentials['password'], $user->password)) {
                    continue;
                }

                $tenant->set($user->empresa);
                // Spatie's role cache is shared, but role names are scoped by tenant.
                app(PermissionRegistrar::class)->forgetCachedPermissions();

                if ($user->hasAnyPermission(self::PLATFORM_PERMISSIONS)) {
                    $matchingUsers[] = $user;
                }
            }
        } finally {
            $tenant->clear();
        }

        if (count($matchingUsers) > 1) {
            throw ValidationException::withMessages([
                'empresa' => __('auth.platform_ambiguous'),
            ]);
        }

        if ($matchingUsers === []) {
            throw ValidationException::withMessages([
                'email' => __('auth.failed'),
            ]);
        }

        $user = $matchingUsers[0];
        $tenant->set($user->empresa);
        app(PermissionRegistrar::class)->forgetCachedPermissions();
        $destination = $this->dashboardUrl($user);
        $tenant->clear();

        Auth::login($user, $request->boolean('remember'));
        $request->session()->regenerate();

        return redirect()->to($destination);
    }

    public function destroy(Request $request, TenantContext $tenant): RedirectResponse
    {
        abort_if($tenant->empresa() !== null, 404);

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('platform.home')->with('status', 'Sesión cerrada correctamente.');
    }

    private function dashboardUrl(User $user): string
    {
        $route = match (true) {
            $user->can('ver-citas') => 'citas.index',
            $user->can('ver-inventario') => 'inventario.index',
            $user->can('ver-pedidos') => 'pedidos.index',
            $user->can('gestionar-ajustes') => 'ajustes.index',
            default => 'usuarios.index',
        };

        return route($route, ['empresa' => $user->empresa->slug]);
    }
}
