<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\Prenda;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CatalogoController extends Controller
{
    public function index(Request $request): View
    {
        $query = Prenda::with([
            'categoria',
            'unidades' => function ($q): void {
                $q->orderBy('id');
            },
        ])
            ->where('activo', true)
            ->orderBy('id');

        if ($search = trim((string) $request->query('q', ''))) {
            $query->where(function ($sub) use ($search): void {
                $sub->where('nombre', 'like', "%{$search}%")
                    ->orWhere('composicion_tela', 'like', "%{$search}%")
                    ->orWhere('descripcion', 'like', "%{$search}%");
            });
        }

        $categoriaActiva = $request->query('categoria', 'todos');

        if ($categoriaActiva && $categoriaActiva !== 'todos') {
            $query->whereHas('categoria', function ($q) use ($categoriaActiva): void {
                $q->where('slug', $categoriaActiva);
            });
        }

        return view('catalogo.index', [
            'prendas' => $query->get(),
            'categorias' => Categoria::orderBy('id')->get(),
            'categoriaActiva' => $categoriaActiva ?: 'todos',
        ]);
    }
}
