<?php

namespace App\Http\Controllers;

use App\Models\AjusteAtelier;
use App\Models\ItemCarrito;
use App\Models\Pedido;
use App\Models\Reserva;
use App\Models\SeguimientoEnvio;
use App\Models\UnidadPrenda;
use App\Services\GarmentAvailabilityService;
use App\Services\RentalCartService;
use App\Support\EncryptedId;
use App\Support\TenantContext;
use Carbon\CarbonImmutable;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class CarritoController extends Controller
{
    public function index(Request $request, string $empresa, RentalCartService $cart): View
    {
        $this->ensureCustomerOrGuest($request);
        $cart->removeExpired();

        $lines = $cart->itemsFor($request)->map(function (ItemCarrito $item) use ($cart): array {
            return ['item' => $item] + $cart->quote($item);
        });
        $subtotal = round($lines->sum('alquiler'), 2);
        $deposito = round($lines->sum('deposito'), 2);
        $anticipo = (int) AjusteAtelier::actual()->porcentaje_anticipo;

        return view('carrito.index', [
            'lineas' => $lines,
            'subtotal' => $subtotal,
            'deposito' => $deposito,
            'anticipo' => round($subtotal * $anticipo / 100, 2),
            'costoDomicilio' => (float) config('galasoft.shipping_fee_cop', 35000),
            'anticipoPorcentaje' => $anticipo,
        ]);
    }

    public function store(
        Request $request,
        string $empresa,
        RentalCartService $cart,
        GarmentAvailabilityService $availability,
    ): RedirectResponse {
        $this->ensureCustomerOrGuest($request);
        $request->merge(['unidad_prenda_id' => EncryptedId::decode($request->input('unidad_prenda_id'))]);
        $empresaId = app(TenantContext::class)->requireId();
        $data = $request->validate([
            'unidad_prenda_id' => [
                'required',
                'integer',
                Rule::exists('unidades_prenda', 'id')->where('empresa_id', $empresaId),
            ],
            'fecha_inicio' => ['required', 'date_format:Y-m-d', 'after_or_equal:today'],
            'fecha_fin' => ['required', 'date_format:Y-m-d', 'after:fecha_inicio'],
        ]);

        try {
            $cart->add(
                $request,
                (int) $data['unidad_prenda_id'],
                $data['fecha_inicio'],
                $data['fecha_fin']
            );
        } catch (ValidationException $exception) {
            $this->flashUnavailableAttempt(
                $availability,
                (int) $data['unidad_prenda_id'],
                $data['fecha_inicio'],
                $data['fecha_fin'],
                $exception
            );

            throw $exception;
        }

        return redirect()->route('carrito.index')->with('status', 'La prenda se agregó al carrito por 30 minutos.');
    }

    private function flashUnavailableAttempt(
        GarmentAvailabilityService $availability,
        int $unidadId,
        string $startDate,
        string $endDate,
        ValidationException $exception,
    ): void {
        $message = $exception->errors()['unidad_prenda_id'][0] ?? null;

        if ($message !== 'La prenda no está disponible para las fechas seleccionadas.') {
            return;
        }

        $unidad = UnidadPrenda::with('prenda')->find($unidadId);

        if (! $unidad || ! $unidad->prenda) {
            return;
        }

        $disponibilidad = $availability->forPrendas(collect([$unidad->prenda]));
        $datosUnidad = $disponibilidad[$unidad->prenda->id]['unidades'][$unidad->id] ?? [
            'intervalos' => [],
            'proxima' => null,
        ];

        session()->flash('unavailable_attempt', [
            'garment' => $unidad->prenda->nombre,
            'attemptStart' => $startDate,
            'attemptEnd' => $endDate,
            'ranges' => collect($datosUnidad['intervalos'])
                ->map(fn (array $intervalo): array => [
                    'label' => $intervalo['etiqueta'],
                    'tipo' => $intervalo['tipo'],
                    'inicio' => $intervalo['inicio'],
                    'bloqueado_hasta' => $intervalo['bloqueado_hasta'],
                ])
                ->values()
                ->all(),
            'nextAvailable' => $datosUnidad['proxima'],
        ]);
    }

    public function destroy(Request $request, string $empresa, ItemCarrito $item, RentalCartService $cart): RedirectResponse
    {
        $this->ensureCustomerOrGuest($request);

        $cart->queryFor($request)->whereKey($item->id)->firstOrFail()->delete();

        return redirect()->route('carrito.index')->with('status', 'La prenda se quitó del carrito.');
    }

    public function checkout(Request $request, string $empresa, RentalCartService $cart): RedirectResponse
    {
        $this->ensureCustomerOrGuest($request);
        $contactRules = $request->user()
            ? []
            : [
                'nombre_cliente' => ['required', 'string', 'max:150'],
                'correo_cliente' => ['required', 'email', 'max:150'],
            ];
        $data = $request->validate([
            ...$contactRules,
            'telefono_cliente' => ['required', 'string', 'max:25'],
            'metodo_entrega' => ['required', Rule::in(['retiro_boutique', 'domicilio_vip'])],
            'direccion_envio' => ['nullable', 'required_if:metodo_entrega,domicilio_vip', 'string', 'max:255'],
        ]);

        $pedido = DB::transaction(function () use ($request, $data, $cart): Pedido {
            $customer = $request->user();

            if ($customer && ! $customer->telefono) {
                $customer->update(['telefono' => $data['telefono_cliente']]);
            }

            $customerContact = $customer
                ? [
                    'nombre_cliente' => $customer->name,
                    'correo_cliente' => $customer->email,
                    'telefono_cliente' => $customer->telefono,
                ]
                : [
                    'nombre_cliente' => $data['nombre_cliente'],
                    'correo_cliente' => $data['correo_cliente'],
                    'telefono_cliente' => $data['telefono_cliente'],
                ];

            $items = $cart->queryFor($request)
                ->with('unidadPrenda.prenda')
                ->orderBy('id')
                ->lockForUpdate()
                ->get();

            if ($items->isEmpty()) {
                throw ValidationException::withMessages([
                    'carrito' => 'El carrito está vacío o sus reservas temporales vencieron.',
                ]);
            }

            $unitIds = $items->pluck('unidad_prenda_id')->unique()->sort()->values();
            $units = UnidadPrenda::with('prenda')
                ->whereIn('id', $unitIds)
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            foreach ($items as $item) {
                $unit = $units->get($item->unidad_prenda_id);

                if (! $unit) {
                    throw ValidationException::withMessages([
                        'carrito' => 'Una de las prendas del carrito ya no está disponible.',
                    ]);
                }

                $cart->ensureAvailable(
                    $unit,
                    CarbonImmutable::parse($item->fecha_inicio),
                    CarbonImmutable::parse($item->bloqueado_hasta),
                    $item->id
                );
            }

            $lines = $items->map(fn (ItemCarrito $item): array => [
                'item' => $item,
                'unit' => $units->get($item->unidad_prenda_id),
            ])->map(function (array $line) use ($cart): array {
                return $line + $cart->quote($line['item']);
            });

            $subtotal = round($lines->sum('alquiler'), 2);
            $deposito = round($lines->sum('deposito'), 2);
            $costoEnvio = $data['metodo_entrega'] === 'domicilio_vip'
                ? (float) config('galasoft.shipping_fee_cop', 35000)
                : 0.0;
            $total = round($subtotal + $deposito + $costoEnvio, 2);
            $porcentajeAnticipo = (int) AjusteAtelier::actual()->porcentaje_anticipo;
            $abono = round($subtotal * $porcentajeAnticipo / 100, 2);
            $pedido = Pedido::create([
                'codigo_pedido' => $this->uniqueOrderCode(),
                'token_seguimiento' => Str::random(64),
                'usuario_id' => $customer?->id,
                ...$customerContact,
                'metodo_entrega' => $data['metodo_entrega'],
                'direccion_envio' => $data['metodo_entrega'] === 'domicilio_vip'
                    ? ($data['direccion_envio'] ?? null)
                    : null,
                'subtotal_alquiler' => $subtotal,
                'monto_deposito_garantia' => $deposito,
                'costo_envio' => $costoEnvio,
                'total' => $total,
                'monto_abono' => $abono,
                'saldo_pendiente' => round($total - $abono, 2),
                'estado' => 'pendiente_abono',
                'estado_envio' => 'pendiente',
            ]);

            foreach ($lines as $line) {
                $rentBalance = round($line['alquiler'] * (100 - $porcentajeAnticipo) / 100, 2);

                Reserva::create([
                    'codigo_reserva' => 'RES-'.Str::upper(Str::random(12)),
                    'usuario_id' => $pedido->usuario_id,
                    'pedido_id' => $pedido->id,
                    'unidad_prenda_id' => $line['unit']->id,
                    'fecha_inicio' => $line['item']->fecha_inicio,
                    'fecha_fin' => $line['item']->fecha_fin,
                    'bloqueado_hasta' => $line['item']->bloqueado_hasta,
                    'monto_total_alquiler' => $line['alquiler'],
                    'monto_deposito_garantia' => $line['deposito'],
                    'monto_abono' => round($line['alquiler'] * $porcentajeAnticipo / 100, 2),
                    'saldo_pendiente' => $rentBalance,
                    'costo_envio' => 0,
                    'direccion_envio' => $pedido->direccion_envio,
                    'estado' => 'pendiente_abono',
                    'metodo_entrega' => $pedido->metodo_entrega,
                ]);
            }

            SeguimientoEnvio::create([
                'pedido_id' => $pedido->id,
                'usuario_id' => $pedido->usuario_id,
                'estado' => 'pendiente',
                'descripcion' => 'Pedido recibido; pendiente de confirmación del abono por el atelier.',
            ]);

            $cart->queryFor($request)->delete();

            return $pedido;
        });

        return redirect()
            ->route('pedidos.seguimiento', ['token' => $pedido->token_seguimiento])
            ->with('status', "Pedido {$pedido->codigo_pedido} recibido. El pago queda pendiente de confirmación manual.");
    }

    private function ensureCustomerOrGuest(Request $request): void
    {
        abort_if($request->user() && ! $request->user()->hasRole('cliente'), 403);
    }

    private function uniqueOrderCode(): string
    {
        do {
            $code = 'PED-'.now()->format('ymd').'-'.Str::upper(Str::random(6));
        } while (Pedido::where('codigo_pedido', $code)->exists());

        return $code;
    }
}
