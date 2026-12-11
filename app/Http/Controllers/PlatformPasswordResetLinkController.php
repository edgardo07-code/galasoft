<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\PasswordResetService;
use App\Support\TenantContext;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PlatformPasswordResetLinkController extends Controller
{
    public function create(TenantContext $tenant): View|RedirectResponse
    {
        if ($tenant->empresa() !== null) {
            return redirect()->route('password.request', [
                'empresa' => $tenant->empresa()->slug,
            ]);
        }

        return view('auth.passwords.equipo-email');
    }

    public function store(
        Request $request,
        TenantContext $tenant,
        PasswordResetService $service,
    ): RedirectResponse {
        abort_if($tenant->empresa() !== null, 404);

        $data = $request->validate([
            'email' => ['required', 'string', 'email', 'max:150'],
            'empresa' => ['nullable', 'string', 'max:80'],
        ]);

        $empresaSlug = filled($data['empresa'] ?? null) ? $data['empresa'] : null;

        $candidates = $service->candidates(
            $data['email'],
            User::ACCOUNT_STAFF,
            empresaSlug: $empresaSlug,
        );

        if ($candidates->count() > 1) {
            $empresas = $candidates
                ->map(fn (User $user): array => [
                    'slug' => $user->empresa->slug,
                    'nombre' => $user->empresa->nombre_comercial,
                ])
                ->unique('slug')
                ->values()
                ->all();

            return redirect()
                ->route('platform.password.request')
                ->withInput($request->only('email', 'empresa'))
                ->withErrors(['empresa' => __('passwords.ambiguous')])
                ->with('empresasDisponibles', $empresas);
        }

        if ($candidates->count() === 1) {
            $service->sendResetLink($candidates->first());
        }

        return redirect()
            ->route('platform.password.request')
            ->with('status', __('passwords.sent'));
    }
}
