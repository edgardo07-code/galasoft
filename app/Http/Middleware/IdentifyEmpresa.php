<?php

namespace App\Http\Middleware;

use App\Models\Empresa;
use App\Models\EmpresaDominio;
use App\Models\User;
use App\Support\TenantContext;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\URL;
use Symfony\Component\HttpFoundation\Response;

class IdentifyEmpresa
{
    public function handle(Request $request, Closure $next): Response
    {
        app(TenantContext::class)->clear();

        $routeEmpresa = $request->route('empresa');
        $hostEmpresa = $this->empresaFromHost($request->getHost());
        $pathEmpresa = $routeEmpresa instanceof Empresa
            ? $routeEmpresa
            : (is_string($routeEmpresa)
                ? Empresa::query()->where('slug', $routeEmpresa)->where('activa', true)->firstOrFail()
                : null);

        abort_if(
            $pathEmpresa !== null && $hostEmpresa !== null && $pathEmpresa->isNot($hostEmpresa),
            404,
        );

        $empresa = $pathEmpresa ?? $hostEmpresa;

        if ($empresa === null) {
            $this->restorePlatformUser($request, app(TenantContext::class));

            if (auth()->check()) {
                $sessionEmpresa = Empresa::query()->find(auth()->user()->empresa_id);

                if ($sessionEmpresa !== null) {
                    URL::defaults(['empresa' => $sessionEmpresa->slug]);
                }
            }

            return $next($request);
        }

        abort_unless($empresa->activa, 404);
        if (auth()->check() && ! auth()->user()->activo) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login', ['empresa' => $empresa->slug]);
        }
        abort_if(auth()->check() && (int) auth()->user()->empresa_id !== (int) $empresa->id, 404);

        app(TenantContext::class)->set($empresa);
        URL::defaults(['empresa' => $empresa->slug]);

        return $next($request);
    }

    private function empresaFromHost(string $host): ?Empresa
    {
        $host = strtolower(rtrim($host, '.'));
        $platformDomain = strtolower((string) config('galasoft.platform_domain'));

        if ($host === $platformDomain || $host === 'www.'.$platformDomain || in_array($host, config('galasoft.platform_hosts', []), true)) {
            return null;
        }

        if (str_ends_with($host, '.'.$platformDomain)) {
            $slug = substr($host, 0, -strlen('.'.$platformDomain));
            abort_if($slug === '' || str_contains($slug, '.') || $slug === 'www', 404);

            return Empresa::query()->where('slug', $slug)->where('activa', true)->firstOrFail();
        }

        $domain = EmpresaDominio::query()
            ->where('hostname', $host)
            ->whereNotNull('verified_at')
            ->with('empresa')
            ->first();

        abort_unless($domain !== null && $domain->empresa->activa, 404);

        return $domain->empresa;
    }

    private function restorePlatformUser(Request $request, TenantContext $tenant): void
    {
        $guard = Auth::guard();
        $userId = $request->session()->get($guard->getName());

        if (! is_numeric($userId)) {
            return;
        }

        $candidate = User::withoutGlobalScopes()->find($userId);
        $empresa = $candidate === null
            ? null
            : Empresa::query()->find($candidate->empresa_id);

        if ($candidate === null || $empresa === null || ! $empresa->activa || ! $candidate->activo) {
            $guard->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return;
        }

        if ($candidate->tipo_cuenta !== User::ACCOUNT_STAFF) {
            return;
        }

        $tenant->set($empresa);
        try {
            $user = $guard->user();
        } finally {
            $tenant->clear();
        }

        if ($user === null || (int) $user->empresa_id !== (int) $empresa->id) {
            $guard->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
        }
    }
}
