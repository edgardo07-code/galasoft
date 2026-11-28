<?php

namespace App\Providers;

use App\Models\AjusteAtelier;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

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
        View::composer(['partials.footer', 'layouts.app'], function ($view): void {
            $atelierNombre = 'GalaSoft Atelier';

            if (Schema::hasTable('ajustes_atelier')) {
                $atelierNombre = AjusteAtelier::actual()->nombre_comercial;
            }

            $view->with('atelierNombre', $atelierNombre);
        });
    }
}
