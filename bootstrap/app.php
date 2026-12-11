<?php

use App\Http\Middleware\IdentifyEmpresa;
use Illuminate\Contracts\Auth\Middleware\AuthenticatesRequests;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Spatie\Permission\Middleware\PermissionMiddleware;
use Spatie\Permission\Middleware\RoleMiddleware;
use Spatie\Permission\Middleware\RoleOrPermissionMiddleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->web(append: [IdentifyEmpresa::class]);
        $middleware->redirectGuestsTo(function (Request $request): string {
            if ($request->routeIs('citas.*', 'inventario.*', 'pedidos.index', 'pedidos.show', 'pedidos.update', 'ajustes.*', 'usuarios.*')) {
                return route('platform.login');
            }

            return route('login');
        });
        $middleware->redirectUsersTo(function (Request $request): string {
            $empresaSlug = $request->route('empresa') ?? $request->user()?->empresa?->slug;

            return $empresaSlug === null
                ? route('platform.home')
                : route('catalogo.index', ['empresa' => $empresaSlug]);
        });
        $middleware->prependToPriorityList(
            [AuthenticatesRequests::class, SubstituteBindings::class],
            IdentifyEmpresa::class,
        );
        $middleware->alias([
            'role' => RoleMiddleware::class,
            'permission' => PermissionMiddleware::class,
            'role_or_permission' => RoleOrPermissionMiddleware::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
