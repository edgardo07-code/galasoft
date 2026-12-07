@extends('layouts.app')

@section('title', "GalaSoft — Pedido {$pedido->codigo_pedido}")

@section('content')
<section class="w-full max-w-6xl mx-auto">
    <a href="{{ route('pedidos.index') }}" class="text-xs font-semibold text-secondary underline">← Volver a pedidos</a>
    <div class="mt-space-md mb-space-lg flex flex-col sm:flex-row sm:items-end sm:justify-between gap-3">
        <div>
            <span class="text-[11px] font-semibold uppercase text-secondary tracking-[0.12em]">Administración de pedido</span>
            <h1 class="font-serif text-[30px] leading-tight font-semibold text-on-surface mt-1">{{ $pedido->codigo_pedido }}</h1>
            <p class="text-xs text-on-surface-variant mt-1">Creado {{ $pedido->created_at->format('d/m/Y H:i') }}</p>
        </div>
        <a href="{{ route('pedidos.seguimiento', ['token' => $pedido->token_seguimiento]) }}" class="text-xs font-semibold text-secondary underline" target="_blank" rel="noopener">
            Ver seguimiento del cliente
        </a>
    </div>

    @if (session('status'))
        <div class="mb-space-lg rounded bg-tertiary-container p-space-md text-sm text-on-tertiary-container" role="status">{{ session('status') }}</div>
    @endif
    @if ($errors->any())
        <div class="mb-space-lg rounded bg-error-container p-space-md text-sm text-on-error-container" role="alert">
            <ul class="list-disc pl-5">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-[minmax(0,1.3fr)_minmax(320px,0.8fr)] gap-space-lg items-start">
        <div class="flex flex-col gap-space-lg">
            <section class="rounded-lg border border-outline-variant/30 bg-surface-container-lowest p-space-md sm:p-space-lg">
                <h2 class="font-serif text-xl font-semibold text-on-surface">Cliente y entrega</h2>
                <dl class="mt-space-md grid grid-cols-1 sm:grid-cols-2 gap-space-md text-sm">
                    <div><dt class="text-[11px] uppercase font-semibold text-on-surface-variant">Cliente</dt><dd class="mt-1 text-on-surface">{{ $pedido->nombre_cliente }}</dd></div>
                    <div><dt class="text-[11px] uppercase font-semibold text-on-surface-variant">Cuenta</dt><dd class="mt-1 text-on-surface">{{ $pedido->usuario ? $pedido->usuario->email : 'Invitado · '.$pedido->correo_cliente }}</dd></div>
                    <div><dt class="text-[11px] uppercase font-semibold text-on-surface-variant">Teléfono</dt><dd class="mt-1 text-on-surface">{{ $pedido->telefono_cliente }}</dd></div>
                    <div><dt class="text-[11px] uppercase font-semibold text-on-surface-variant">Entrega</dt><dd class="mt-1 text-on-surface">{{ $pedido->metodo_entrega === 'domicilio_vip' ? 'Domicilio' : 'Retiro en boutique' }}</dd></div>
                    @if ($pedido->direccion_envio)
                        <div class="sm:col-span-2"><dt class="text-[11px] uppercase font-semibold text-on-surface-variant">Dirección</dt><dd class="mt-1 text-on-surface">{{ $pedido->direccion_envio }}</dd></div>
                    @endif
                </dl>
            </section>

            <section class="rounded-lg border border-outline-variant/30 bg-surface-container-lowest p-space-md sm:p-space-lg">
                <h2 class="font-serif text-xl font-semibold text-on-surface">Prendas reservadas</h2>
                <div class="mt-space-md flex flex-col divide-y divide-outline-variant/30">
                    @foreach ($pedido->reservas as $reserva)
                        <article class="py-space-md first:pt-0 last:pb-0 flex flex-col sm:flex-row sm:items-center justify-between gap-space-md">
                            <div>
                                <h3 class="font-semibold text-on-surface">{{ $reserva->unidadPrenda->prenda->nombre }}</h3>
                                <p class="text-xs text-on-surface-variant">{{ $reserva->unidadPrenda->sku }} · Talla {{ $reserva->unidadPrenda->talla }}</p>
                                <p class="text-xs text-on-surface-variant mt-1">
                                    {{ $reserva->fecha_inicio->format('d/m/Y') }} – {{ $reserva->fecha_fin->format('d/m/Y') }}
                                    · {{ $reserva->codigo_reserva }}
                                </p>
                            </div>
                            <div class="text-left sm:text-right text-xs">
                                <p class="font-semibold text-on-surface">Alquiler ${{ number_format((float) $reserva->monto_total_alquiler, 0, ',', '.') }}</p>
                                <p class="text-on-surface-variant">Depósito ${{ number_format((float) $reserva->monto_deposito_garantia, 0, ',', '.') }}</p>
                            </div>
                        </article>
                    @endforeach
                </div>
                <div class="mt-space-md border-t border-outline-variant/30 pt-space-md flex flex-col gap-1.5 text-sm">
                    <div class="flex justify-between"><span>Alquiler</span><span>${{ number_format((float) $pedido->subtotal_alquiler, 0, ',', '.') }}</span></div>
                    <div class="flex justify-between"><span>Depósitos</span><span>${{ number_format((float) $pedido->monto_deposito_garantia, 0, ',', '.') }}</span></div>
                    <div class="flex justify-between"><span>Envío</span><span>${{ number_format((float) $pedido->costo_envio, 0, ',', '.') }}</span></div>
                    <div class="flex justify-between font-semibold border-t border-outline-variant/30 pt-2"><span>Total</span><span>${{ number_format((float) $pedido->total, 0, ',', '.') }} COP</span></div>
                    <div class="flex justify-between text-xs text-on-surface-variant"><span>Abono de alquiler pendiente</span><span>${{ number_format((float) $pedido->monto_abono, 0, ',', '.') }}</span></div>
                    <div class="flex justify-between text-xs text-on-surface-variant"><span>Saldo pendiente</span><span>${{ number_format((float) $pedido->saldo_pendiente, 0, ',', '.') }}</span></div>
                </div>
            </section>

            <section class="rounded-lg border border-outline-variant/30 bg-surface-container-lowest p-space-md sm:p-space-lg">
                <h2 class="font-serif text-xl font-semibold text-on-surface">Historial de seguimiento</h2>
                <ol class="mt-space-md flex flex-col gap-space-md">
                    @forelse ($pedido->seguimientos as $evento)
                        <li class="border-l-2 border-secondary pl-space-md">
                            <p class="text-sm font-semibold text-on-surface">{{ \App\Models\Pedido::ESTADOS_ENVIO[$evento->estado] ?? $evento->estado }}</p>
                            <p class="text-sm text-on-surface-variant">{{ $evento->descripcion }}</p>
                            <p class="text-[11px] text-outline mt-1">{{ $evento->created_at->format('d/m/Y H:i') }} · {{ $evento->usuario?->name ?? 'Sistema' }}</p>
                        </li>
                    @empty
                        <li class="text-sm text-on-surface-variant">Todavía no hay actualizaciones.</li>
                    @endforelse
                </ol>
            </section>
        </div>

        <form action="{{ route('pedidos.update', ['pedido' => $pedido]) }}" method="POST" class="rounded-lg border border-outline-variant/30 bg-surface-container-lowest p-space-md sm:p-space-lg flex flex-col gap-space-md">
            @csrf
            @method('PATCH')
            <h2 class="font-serif text-xl font-semibold text-on-surface">Actualizar pedido y envío</h2>
            <div class="flex flex-col gap-1">
                <label for="estado" class="text-[11px] font-semibold uppercase text-on-surface-variant">Estado del pedido</label>
                <select id="estado" name="estado" required class="h-10 px-3 rounded bg-surface-container-low text-sm">
                    @foreach (\App\Models\Pedido::ESTADOS as $value => $label)
                        <option value="{{ $value }}" @selected(old('estado', $pedido->estado) === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            @if ($pedido->metodo_entrega === 'domicilio_vip')
                <div class="flex flex-col gap-1">
                    <label for="estado_envio" class="text-[11px] font-semibold uppercase text-on-surface-variant">Estado del envío</label>
                    <select id="estado_envio" name="estado_envio" required class="h-10 px-3 rounded bg-surface-container-low text-sm">
                        @foreach (\App\Models\Pedido::ESTADOS_ENVIO as $value => $label)
                            <option value="{{ $value }}" @selected(old('estado_envio', $pedido->estado_envio) === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="flex flex-col gap-1">
                    <label for="transportadora" class="text-[11px] font-semibold uppercase text-on-surface-variant">Transportadora</label>
                    <input id="transportadora" name="transportadora" maxlength="100" value="{{ old('transportadora', $pedido->transportadora) }}" class="h-10 px-3 rounded bg-surface-container-low text-sm" />
                </div>
                <div class="flex flex-col gap-1">
                    <label for="numero_guia" class="text-[11px] font-semibold uppercase text-on-surface-variant">Número de guía</label>
                    <input id="numero_guia" name="numero_guia" maxlength="100" value="{{ old('numero_guia', $pedido->numero_guia) }}" class="h-10 px-3 rounded bg-surface-container-low text-sm" />
                </div>
            @else
                <input type="hidden" name="estado_envio" value="pendiente" />
                <input type="hidden" name="transportadora" value="" />
                <input type="hidden" name="numero_guia" value="" />
                <p class="text-xs text-on-surface-variant">Este pedido se retira en boutique; no requiere guía de envío.</p>
            @endif
            <div class="flex flex-col gap-1">
                <label for="descripcion_seguimiento" class="text-[11px] font-semibold uppercase text-on-surface-variant">Nota del cambio</label>
                <textarea id="descripcion_seguimiento" name="descripcion_seguimiento" rows="3" maxlength="255" class="px-3 py-2 rounded bg-surface-container-low text-sm" placeholder="Describe la confirmación o novedad del envío">{{ old('descripcion_seguimiento') }}</textarea>
            </div>
            <button type="submit" class="w-full px-space-lg py-space-md rounded bg-primary text-on-primary text-xs font-semibold uppercase tracking-[0.08em] hover:bg-primary-container cursor-pointer">
                Guardar actualización
            </button>
        </form>
    </div>
</section>
@endsection
