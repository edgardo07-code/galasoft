<?php

namespace App\Http\Controllers;

use App\Models\Cita;
use App\Models\Reserva;
use App\Models\UnidadPrenda;
use App\Support\EncryptedId;
use App\Support\TenantContext;
use Carbon\Carbon;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class CitaController extends Controller
{
    public function index(string $empresa): View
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

    public function store(Request $request, string $empresa): RedirectResponse
    {
        $request->merge(['unidad_prenda_id' => EncryptedId::decode($request->input('unidad_prenda_id'))]);
        $empresaId = app(TenantContext::class)->requireId();
        $data = $request->validate([
            'unidad_prenda_id' => [
                'nullable',
                Rule::exists('unidades_prenda', 'id')
                    ->where('empresa_id', $empresaId)
                    ->where('estado', 'disponible'),
            ],
            'nombre_contacto' => ['required', 'string', 'max:150'],
            'telefono_contacto' => ['required', 'string', 'max:25'],
            'fecha_cita' => ['required', 'date', 'after_or_equal:today'],
            'hora_cita' => ['required', 'date_format:H:i', Rule::in(Cita::TURNOS)],
            'tipo_servicio' => ['nullable', 'string', 'max:80'],
            'notas_modista' => ['nullable', 'string'],
        ]);

        $fechaHora = Carbon::createFromFormat(
            'Y-m-d H:i',
            $data['fecha_cita'].' '.$data['hora_cita'],
            config('app.timezone')
        );

        if ($fechaHora->lessThanOrEqualTo(now())) {
            throw ValidationException::withMessages([
                'hora_cita' => __('validation.custom.hora_cita.pasada'),
            ]);
        }

        $slotActivo = $data['fecha_cita'].' '.$data['hora_cita'].':00';

        if (Cita::where('slot_activo', $slotActivo)->exists()) {
            throw ValidationException::withMessages([
                'hora_cita' => __('validation.custom.hora_cita.ocupada'),
            ]);
        }

        try {
            $cita = DB::transaction(fn (): Cita => Cita::create([
                'usuario_id' => Auth::id(),
                'unidad_prenda_id' => $data['unidad_prenda_id'] ?? null,
                'reserva_id' => null,
                'nombre_contacto' => $data['nombre_contacto'],
                'telefono_contacto' => $data['telefono_contacto'],
                'fecha_cita' => $data['fecha_cita'],
                'hora_cita' => $data['hora_cita'].':00',
                'tipo_servicio' => $data['tipo_servicio'] ?? 'Prueba y entalle presencial',
                'estado' => 'agendada',
                'notas_modista' => $data['notas_modista'] ?? null,
                'slot_activo' => $slotActivo,
            ]));
        } catch (QueryException $exception) {
            if (Cita::where('slot_activo', $slotActivo)->exists()) {
                throw ValidationException::withMessages([
                    'hora_cita' => __('validation.custom.hora_cita.ocupada'),
                ]);
            }

            throw $exception;
        }

        $detallePrenda = $cita->unidadPrenda
            ? " ({$cita->unidadPrenda->prenda->nombre})"
            : '';

        return back()->with(
            'status',
            "La solicitud de cita fue registrada{$detallePrenda}. El atelier confirmará el turno."
        );
    }

    public function update(Request $request, string $empresa, Cita $cita): RedirectResponse
    {
        $validated = $request->validate([
            'estado' => ['required', 'in:agendada,asistida,reprogramada,cancelada'],
            'notas_modista' => ['nullable', 'string'],
        ]);

        $slotActivo = in_array($validated['estado'], ['agendada', 'reprogramada'], true)
            ? $cita->fecha_cita->format('Y-m-d').' '.substr((string) $cita->hora_cita, 0, 8)
            : null;

        if ($slotActivo && Cita::where('slot_activo', $slotActivo)->whereKeyNot($cita->getKey())->exists()) {
            throw ValidationException::withMessages([
                'estado' => __('validation.custom.hora_cita.ocupada'),
            ]);
        }

        $cita->update([...$validated, 'slot_activo' => $slotActivo]);

        return back()->with('status', 'Estado de la cita actualizado.');
    }

    public function destroy(string $empresa, Cita $cita): RedirectResponse
    {
        $cita->delete();

        return back()->with('status', 'Cita eliminada de la agenda.');
    }
}
