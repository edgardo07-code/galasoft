<?php

use App\Http\Controllers\AjustesController;
use App\Http\Controllers\AuthenticatedSessionController;
use App\Http\Controllers\CarritoController;
use App\Http\Controllers\CatalogoController;
use App\Http\Controllers\CitaController;
use App\Http\Controllers\CustomerPasswordResetLinkController;
use App\Http\Controllers\EmpresaDominioController;
use App\Http\Controllers\InventarioController;
use App\Http\Controllers\NewPasswordController;
use App\Http\Controllers\PedidosController;
use App\Http\Controllers\PlatformPasswordResetLinkController;
use App\Http\Controllers\PlatformSessionController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RegisteredUserController;
use App\Http\Controllers\RoleManagementController;
use App\Http\Controllers\TenantRegistrationController;
use App\Http\Controllers\UserManagementController;
use App\Support\TenantContext;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\View\View;

Route::get('/', function (TenantContext $tenant, Request $request, CatalogoController $catalogo): View {
    if ($tenant->empresa() !== null) {
        return app()->call([$catalogo, 'index'], [
            'request' => $request,
            'empresa' => $tenant->empresa()->slug,
        ]);
    }

    return view('platform.home');
})->name('platform.home');

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [PlatformSessionController::class, 'create'])->name('platform.login');
    Route::post('/login', [PlatformSessionController::class, 'store'])
        ->middleware('throttle:login')
        ->name('platform.login.store');
});
Route::post('/logout', [PlatformSessionController::class, 'destroy'])
    ->middleware('auth')
    ->name('platform.logout');

Route::middleware('guest')->group(function (): void {
    Route::get('/registro-empresa', [TenantRegistrationController::class, 'create'])->name('empresas.register');
    Route::post('/registro-empresa', [TenantRegistrationController::class, 'store'])
        ->middleware('throttle:6,1')
        ->name('empresas.register.store');
});

Route::middleware('guest')->group(function (): void {
    Route::get('/recuperar-contrasena', [PlatformPasswordResetLinkController::class, 'create'])
        ->name('platform.password.request');
    Route::post('/recuperar-contrasena', [PlatformPasswordResetLinkController::class, 'store'])
        ->middleware('throttle:6,1')
        ->name('platform.password.email');
    Route::get('/restablecer-contrasena/{user}/{token}', [NewPasswordController::class, 'editStaff'])
        ->name('platform.password.reset');
    Route::post('/restablecer-contrasena/{user}/{token}', [NewPasswordController::class, 'updateStaff'])
        ->middleware('throttle:6,1')
        ->name('platform.password.store');
});

Route::prefix('{empresa}')->group(function (): void {
    Route::get('/', [CatalogoController::class, 'index'])->name('catalogo.index');
    Route::get('/catalogo', [CatalogoController::class, 'index'])->name('catalogo.list');
    Route::get('/carrito', [CarritoController::class, 'index'])->name('carrito.index');
    Route::post('/carrito/articulos', [CarritoController::class, 'store'])->name('carrito.items.store');
    Route::delete('/carrito/articulos/{item}', [CarritoController::class, 'destroy'])->name('carrito.items.destroy');
    Route::post('/carrito/confirmar', [CarritoController::class, 'checkout'])
        ->middleware('throttle:6,1')
        ->name('carrito.checkout');
    Route::get('/pedidos/seguimiento/{token}', [PedidosController::class, 'tracking'])
        ->where('token', '[A-Za-z0-9]{64}')
        ->name('pedidos.seguimiento');

    Route::middleware('guest')->group(function (): void {
        Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
        Route::post('/login', [AuthenticatedSessionController::class, 'store'])
            ->middleware('throttle:login')
            ->name('login.store');
        Route::get('/registro', [RegisteredUserController::class, 'create'])->name('register');
        Route::post('/registro', [RegisteredUserController::class, 'store'])
            ->middleware('throttle:6,1')
            ->name('register.store');
        Route::get('/recuperar-contrasena', [CustomerPasswordResetLinkController::class, 'create'])
            ->name('password.request');
        Route::post('/recuperar-contrasena', [CustomerPasswordResetLinkController::class, 'store'])
            ->middleware('throttle:6,1')
            ->name('password.email');
        Route::get('/restablecer-contrasena/{user}/{token}', [NewPasswordController::class, 'editCustomer'])
            ->name('password.reset');
        Route::post('/restablecer-contrasena/{user}/{token}', [NewPasswordController::class, 'updateCustomer'])
            ->middleware('throttle:6,1')
            ->name('password.store');
    });

    Route::post('/citas', [CitaController::class, 'store'])
        ->middleware('throttle:6,1')
        ->name('citas.store');

    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
        ->middleware('auth')
        ->name('logout');

    Route::middleware('auth')->group(function (): void {
        Route::get('/perfil', [ProfileController::class, 'edit'])->name('perfil.edit');
        Route::put('/perfil', [ProfileController::class, 'update'])->name('perfil.update');
    });

    Route::middleware(['auth', 'permission:ver-mis-pedidos'])->group(function (): void {
        Route::get('/mis-pedidos', [PedidosController::class, 'mine'])->name('pedidos.mine');
    });

    Route::middleware(['auth', 'permission:gestionar-usuarios'])->group(function (): void {
        Route::get('/usuarios', [UserManagementController::class, 'index'])->name('usuarios.index');
        Route::get('/usuarios/crear', [UserManagementController::class, 'create'])->name('usuarios.create');
        Route::post('/usuarios', [UserManagementController::class, 'store'])->name('usuarios.store');
        Route::patch('/usuarios/{user}/rol', [UserManagementController::class, 'updateRole'])->name('usuarios.role.update');
        Route::patch('/usuarios/{user}/estado', [UserManagementController::class, 'updateStatus'])->name('usuarios.status.update');
        Route::get('/usuarios/roles', [RoleManagementController::class, 'index'])->name('usuarios.roles');
        Route::post('/usuarios/roles', [RoleManagementController::class, 'store'])->name('usuarios.roles.store');
    });

    Route::middleware('auth')->group(function (): void {
        Route::get('/citas', [CitaController::class, 'index'])
            ->middleware('permission:ver-citas')
            ->name('citas.index');
        Route::patch('/citas/{cita}', [CitaController::class, 'update'])
            ->middleware('permission:gestionar-citas')
            ->name('citas.update');
        Route::delete('/citas/{cita}', [CitaController::class, 'destroy'])
            ->middleware('permission:gestionar-citas')
            ->name('citas.destroy');

        Route::get('/inventario', [InventarioController::class, 'index'])
            ->middleware('permission:ver-inventario')
            ->name('inventario.index');
        Route::post('/inventario', [InventarioController::class, 'store'])
            ->middleware('permission:gestionar-inventario')
            ->name('inventario.store');
        Route::patch('/inventario/{inventario}', [InventarioController::class, 'update'])
            ->middleware('permission:gestionar-inventario')
            ->name('inventario.update');
        Route::get('/inventario/prendas/{prenda}/editar', [InventarioController::class, 'edit'])
            ->middleware('permission:gestionar-inventario')
            ->name('inventario.prendas.edit');
        Route::put('/inventario/prendas/{prenda}', [InventarioController::class, 'updatePrenda'])
            ->middleware('permission:gestionar-inventario')
            ->name('inventario.prendas.update');

        Route::get('/pedidos', [PedidosController::class, 'index'])
            ->middleware('permission:ver-pedidos')
            ->name('pedidos.index');
        Route::get('/pedidos/{pedido}', [PedidosController::class, 'show'])
            ->middleware('permission:ver-pedidos')
            ->name('pedidos.show');
        Route::patch('/pedidos/{pedido}', [PedidosController::class, 'update'])
            ->middleware('permission:gestionar-pedidos')
            ->name('pedidos.update');

        Route::get('/ajustes', [AjustesController::class, 'index'])
            ->middleware('permission:gestionar-ajustes')
            ->name('ajustes.index');
        Route::put('/ajustes', [AjustesController::class, 'update'])
            ->middleware('permission:gestionar-ajustes')
            ->name('ajustes.update');
        Route::get('/ajustes/dominios', [EmpresaDominioController::class, 'index'])
            ->middleware('permission:gestionar-ajustes')
            ->name('ajustes.dominios.index');
        Route::post('/ajustes/dominios', [EmpresaDominioController::class, 'store'])
            ->middleware('permission:gestionar-ajustes')
            ->name('ajustes.dominios.store');
        Route::post('/ajustes/dominios/{dominio}/verificar', [EmpresaDominioController::class, 'verify'])
            ->middleware('permission:gestionar-ajustes')
            ->name('ajustes.dominios.verify');
        Route::delete('/ajustes/dominios/{dominio}', [EmpresaDominioController::class, 'destroy'])
            ->middleware('permission:gestionar-ajustes')
            ->name('ajustes.dominios.destroy');
    });
});
