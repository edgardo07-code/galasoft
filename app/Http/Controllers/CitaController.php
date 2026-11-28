<?php

namespace App\Http\Controllers;

use App\Models\Cita;
use App\Models\Reserva;
use App\Models\UnidadPrenda;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class CitaController extends Controller
{
    public function index(): View
    {
        $citas = Cita::with(['unidadPrenda.prenda', 'usuario', 'reserva'])
            ->orderBy('fecha_cita')
            ->orderBy('hora_cita')
            ->get();

        $unidadesDisponibles = UnidadPrenda::with('prenda')
            ->where('estado', 'disponible')
            ->get();

        return view('citas.index', [
            'citas' => $citas,
            'unidades' => $unidadesDisponibles,
            'metricas' => [
                'activas' => $citas->whereIn('estado', ['agendada', 'reprogramada'])->count(),
                'asistidas' => $citas->where('estado', 'asistida')->count(),
                'canceladas' => $citas->where('estado', 'cancelada')->count(),
                'ingresos_proyectados' => Reserva::whereIn('estado', ['confirmada', 'en_curso'])
                    ->sum('monto_total_alquiler'),
            ],
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'unidad_prenda_id' => ['nullable', 'exists:unidades_prenda,id'],
            'nombre_contacto' => ['required', 'string', 'max:150'],
            'telefono_contacto' => ['required', 'string', 'max:25'],
            'fecha_cita' => ['required', 'date', 'after_or_equal:today'],
            'hora_cita' => ['required', 'date_format:H:i'],
            'tipo_servicio' => ['nullable', 'string', 'max:80'],
            'notas_modista' => ['nullable', 'string'],
        ]);

        $cita = Cita::create([
            'usuario_id' => Auth::id(), // Null automáticamente si es invitado sin sesión
            'unidad_prenda_id' => $data['unidad_prenda_id'] ?? null,
            'reserva_id' => null,
            'nombre_contacto' => $data['nombre_contacto'],
            'telefono_contacto' => $data['telefono_contacto'],
            'fecha_cita' => $data['fecha_cita'],
            'hora_cita' => $data['hora_cita'].':00',
            'tipo_servicio' => $data['tipo_servicio'] ?? 'Prueba y entalle presencial',
            'estado' => 'agendada',
            'notas_modista' => $data['notas_modista'] ?? null,
        ]);

        $detallePrenda = $cita->unidadPrenda
            ? " ({$cita->unidadPrenda->prenda->nombre})"
            : '';

        return redirect()
            ->route('citas.index')
            ->with('status', "Cita agendada para {$data['nombre_contacto']}{$detallePrenda}.");
    }

    public function update(Request $request, Cita $cita): RedirectResponse
    {
        $validated = $request->validate([
            'estado' => ['required', 'in:agendada,asistida,reprogramada,cancelada'],
            'notas_modista' => ['nullable', 'string'],
        ]);

        $cita->update($validated);

        return back()->with('status', 'Estado de la cita actualizado.');
    }

    public function destroy(Cita $cita): RedirectResponse
    {
        $cita->delete();

        return back()->with('status', 'Cita eliminada de la agenda.');
    }
}
