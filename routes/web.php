<?php

use App\Http\Controllers\AjustesController;
use App\Http\Controllers\AuthenticatedSessionController;
use App\Http\Controllers\CarritoController;
use App\Http\Controllers\CatalogoController;
use App\Http\Controllers\CitaController;
use App\Http\Controllers\InventarioController;
use App\Http\Controllers\PedidosController;
use Illuminate\Support\Facades\Route;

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
});

Route::post('/citas', [CitaController::class, 'store'])
    ->middleware('throttle:6,1')
    ->name('citas.store');

Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

Route::middleware(['auth', 'permission:ver-mis-pedidos'])->group(function (): void {
    Route::get('/mis-pedidos', [PedidosController::class, 'mine'])->name('pedidos.mine');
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
});
