<?php

namespace App\Http\Controllers;

use App\Models\AjusteAtelier;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AjustesController extends Controller
{
    public function index(): View
    {
        return view('ajustes.index', [
            'ajustes' => AjusteAtelier::actual(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nombre_comercial' => ['required', 'string', 'max:120'],
            'estilista_principal' => ['required', 'string', 'max:120'],
            'direccion_salon' => ['required', 'string', 'max:200'],
            'telefono_conserjeria' => ['required', 'string', 'max:40'],
            'horario_atencion' => ['required', 'string', 'max:80'],
            'porcentaje_anticipo' => ['required', 'integer', 'min:10', 'max:100'],
            'dias_alquiler_sugeridos' => ['required', 'integer', 'min:1', 'max:14'],
            'duracion_cita_minutos' => ['required', 'integer', 'min:15', 'max:180'],
        ]);

        $ajustes = AjusteAtelier::first();

        if ($ajustes) {
            $ajustes->update($validated);
        } else {
            AjusteAtelier::create($validated);
        }

        return back()->with('status', 'Ajustes del atelier guardados correctamente.');
    }
}
