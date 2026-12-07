<?php

namespace App\Http\Controllers;

use App\Models\Pedido;
use App\Models\SeguimientoEnvio;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class PedidosController extends Controller
{
    public function index(Request $request, string $empresa): View
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'estado' => ['nullable', Rule::in(array_keys(Pedido::ESTADOS))],
            'estado_envio' => ['nullable', Rule::in(array_keys(Pedido::ESTADOS_ENVIO))],
        ]);

        $query = Pedido::with('usuario')
            ->withCount('reservas')
            ->when($filters['q'] ?? null, function ($query, string $term): void {
                $query->where(function ($query) use ($term): void {
                    $query->where('codigo_pedido', 'like', '%'.$term.'%')
                        ->orWhere('nombre_cliente', 'like', '%'.$term.'%')
                        ->orWhere('correo_cliente', 'like', '%'.$term.'%');
                });
            })
            ->when($filters['estado'] ?? null, fn ($query, string $state) => $query->where('estado', $state))
            ->when($filters['estado_envio'] ?? null, fn ($query, string $state) => $query->where('estado_envio', $state));

        return view('pedidos.index', [
            'pedidos' => $query->latest()->paginate(15)->withQueryString(),
            'filters' => $filters,
        ]);
    }

    public function show(string $empresa, Pedido $pedido): View
    {
        $pedido->load(['usuario', 'reservas.unidadPrenda.prenda', 'seguimientos.usuario']);

        return view('pedidos.show', ['pedido' => $pedido]);
    }

    public function mine(Request $request, string $empresa): View
    {
        return view('pedidos.cliente', [
            'pedidos' => $request->user()->pedidos()
                ->withCount('reservas')
                ->latest()
                ->paginate(10),
        ]);
    }

    public function tracking(string $empresa, string $token): View
    {
        $pedido = Pedido::where('token_seguimiento', $token)
            ->with(['reservas.unidadPrenda.prenda', 'seguimientos.usuario'])
            ->firstOrFail();

        return view('pedidos.seguimiento', ['pedido' => $pedido]);
    }

    public function update(Request $request, string $empresa, Pedido $pedido): RedirectResponse
    {
        $shipmentChanged = $request->input('estado_envio') !== $pedido->estado_envio
            || $request->input('transportadora') !== $pedido->transportadora
            || $request->input('numero_guia') !== $pedido->numero_guia;
        $orderChanged = $request->input('estado') !== $pedido->estado;

        $data = $request->validate([
            'estado' => ['required', Rule::in(array_keys(Pedido::ESTADOS))],
            'estado_envio' => ['required', Rule::in(array_keys(Pedido::ESTADOS_ENVIO))],
            'transportadora' => ['nullable', 'string', 'max:100'],
            'numero_guia' => [
                Rule::requiredIf(in_array($request->input('estado_envio'), ['despachado', 'en_transito', 'entregado'], true)),
                'nullable',
                'string',
                'max:100',
            ],
            'descripcion_seguimiento' => [
                Rule::requiredIf($shipmentChanged || $orderChanged),
                'nullable',
                'string',
                'max:255',
            ],
        ]);

        if ($data['estado'] === 'cancelada'
            && in_array($pedido->estado_envio, ['despachado', 'en_transito', 'entregado'], true)) {
            throw ValidationException::withMessages([
                'estado' => 'No se puede cancelar un pedido que ya fue despachado.',
            ]);
        }

        if ($data['estado_envio'] !== 'pendiente' && $pedido->metodo_entrega !== 'domicilio_vip') {
            throw ValidationException::withMessages([
                'estado_envio' => 'El seguimiento de envío solo aplica a pedidos a domicilio.',
            ]);
        }

        DB::transaction(function () use ($data, $pedido, $shipmentChanged, $orderChanged, $request): void {
            $pedido->update([
                'estado' => $data['estado'],
                'estado_envio' => $data['estado_envio'],
                'transportadora' => $data['transportadora'] ?? null,
                'numero_guia' => $data['numero_guia'] ?? null,
                'enviado_en' => in_array($data['estado_envio'], ['despachado', 'en_transito', 'entregado'], true)
                    ? ($pedido->enviado_en ?? now())
                    : null,
                'entregado_en' => $data['estado_envio'] === 'entregado'
                    ? ($pedido->entregado_en ?? now())
                    : null,
            ]);

            if ($orderChanged) {
                $pedido->reservas()->update(['estado' => $data['estado']]);
            }

            if ($shipmentChanged || $orderChanged) {
                SeguimientoEnvio::create([
                    'pedido_id' => $pedido->id,
                    'usuario_id' => $request->user()->id,
                    'estado' => $data['estado_envio'],
                    'descripcion' => $data['descripcion_seguimiento'],
                ]);
            }
        });

        return redirect()
            ->route('pedidos.show', ['pedido' => $pedido])
            ->with('status', 'El pedido y su seguimiento fueron actualizados.');
    }
}
