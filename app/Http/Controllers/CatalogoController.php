<?php

namespace App\Http\Controllers;

use App\Models\AjusteAtelier;
use App\Models\Categoria;
use App\Models\Prenda;
use App\Services\GarmentAvailabilityService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CatalogoController extends Controller
{
    public function index(Request $request, string $empresa, GarmentAvailabilityService $availability): View
    {
        $prendas = Prenda::with([
            'categoria',
            'unidades' => function ($q): void {
                $q->orderBy('id');
            },
        ])
            ->where('activo', true)
            ->orderBy('id')
            ->get();

        $intentoNoDisponible = session('unavailable_attempt');

        return view('catalogo.index', [
            'ajustes' => AjusteAtelier::actual(),
            'prendas' => $prendas,
            'categorias' => Categoria::orderBy('id')->get(),
            'categoriaActiva' => $request->query('categoria', 'todos') ?: 'todos',
            'disponibilidad' => $availability->forPrendas($prendas),
            'intentoNoDisponible' => $intentoNoDisponible,
            'ocultarAvisoDisponibilidad' => $intentoNoDisponible !== null,
        ]);
    }
}
