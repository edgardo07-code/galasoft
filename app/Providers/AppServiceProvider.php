<?php

namespace App\Providers;

use App\Models\AjusteAtelier;
use App\Models\ItemCarrito;
use App\Support\TenantContext;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->scoped(TenantContext::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        URL::defaults(['empresa' => config('galasoft.tenant_default_slug')]);

        RateLimiter::for('login', function (Request $request): Limit {
            $key = Str::transliterate(Str::lower((string) $request->input('email')).'|'.$request->ip());

            return Limit::perMinute(5)->by($key);
        });

        View::composer([
            'partials.footer',
            'layouts.app',
            'auth.login',
            'auth.passwords.tienda-email',
            'auth.passwords.tienda-reset',
        ], function ($view): void {
            $ajustesAtelier = Schema::hasTable('ajustes_atelier')
                ? AjusteAtelier::actual()
                : null;
            $atelierNombre = $ajustesAtelier?->nombre_comercial
                ?? app(TenantContext::class)->empresa()?->nombre_comercial
                ?? 'GalaSoft Atelier';
            $tenantId = app(TenantContext::class)->id();
            $cookiePolicyVersion = hash('sha256', implode('|', [
                (string) $tenantId,
                $ajustesAtelier?->cookies_analitica ? '1' : '0',
                $ajustesAtelier?->cookies_marketing ? '1' : '0',
                $ajustesAtelier?->url_politica_privacidad ?? '',
            ]));

            $view->with('atelierNombre', $atelierNombre);
            $view->with('ajustesAtelier', $ajustesAtelier);
            $view->with('tenantId', $tenantId);
            $view->with('cookiePolicyVersion', $cookiePolicyVersion);
        });

        View::composer('partials.header', function ($view): void {
            $cartCount = 0;

            if (Schema::hasTable('items_carrito')) {
                $query = ItemCarrito::where('expira_en', '>', now());

                if (auth()->check()) {
                    $query->where('usuario_id', auth()->id());
                } else {
                    $query->whereNull('usuario_id')
                        ->where('sesion_id', session()->getId());
                }

                $cartCount = $query->count();
            }

            $view->with('cartCount', $cartCount);
        });
    }
}
