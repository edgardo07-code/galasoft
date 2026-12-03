<?php

namespace App\Providers;

use App\Models\AjusteAtelier;
use App\Models\ItemCarrito;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Schema;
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
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        RateLimiter::for('login', function (Request $request): Limit {
            $key = Str::transliterate(Str::lower((string) $request->input('email')).'|'.$request->ip());

            return Limit::perMinute(5)->by($key);
        });

        View::composer(['partials.footer', 'layouts.app'], function ($view): void {
            $atelierNombre = 'GalaSoft Atelier';

            if (Schema::hasTable('ajustes_atelier')) {
                $atelierNombre = AjusteAtelier::actual()->nombre_comercial;
            }

            $view->with('atelierNombre', $atelierNombre);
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
