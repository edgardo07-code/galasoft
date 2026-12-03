<?php

use App\Http\Controllers\AjustesController;
use App\Http\Controllers\AuthenticatedSessionController;
use App\Http\Controllers\CatalogoController;
use App\Http\Controllers\CitaController;
use App\Http\Controllers\InventarioController;
use Illuminate\Support\Facades\Route;

Route::get('/', [CatalogoController::class, 'index'])->name('catalogo.index');
Route::get('/catalogo', [CatalogoController::class, 'index'])->name('catalogo.list');

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store'])
        ->middleware('throttle:login')
        ->name('login.store');

    Route::get('/cliente/login', [AuthenticatedSessionController::class, 'createClient'])
        ->name('cliente.login');
    Route::post('/cliente/login', [AuthenticatedSessionController::class, 'storeClient'])
        ->middleware('throttle:login')
        ->name('cliente.login.store');
});

Route::post('/citas', [CitaController::class, 'store'])
    ->middleware('throttle:6,1')
    ->name('citas.store');

Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

Route::middleware(['auth', 'role:administrador,modista_sastre'])->group(function (): void {
    Route::get('/citas', [CitaController::class, 'index'])->name('citas.index');
    Route::patch('/citas/{cita}', [CitaController::class, 'update'])->name('citas.update');
    Route::delete('/citas/{cita}', [CitaController::class, 'destroy'])->name('citas.destroy');

    Route::get('/inventario', [InventarioController::class, 'index'])->name('inventario.index');
    Route::post('/inventario', [InventarioController::class, 'store'])->name('inventario.store');
    Route::patch('/inventario/{inventario}', [InventarioController::class, 'update'])->name('inventario.update');
    Route::get('/inventario/prendas/{prenda}/editar', [InventarioController::class, 'edit'])
        ->name('inventario.prendas.edit');
    Route::put('/inventario/prendas/{prenda}', [InventarioController::class, 'updatePrenda'])
        ->name('inventario.prendas.update');
});

Route::middleware(['auth', 'role:administrador'])->group(function (): void {
    Route::get('/ajustes', [AjustesController::class, 'index'])->name('ajustes.index');
    Route::put('/ajustes', [AjustesController::class, 'update'])->name('ajustes.update');
});
