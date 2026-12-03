@extends('layouts.app')

@section('title', "GalaSoft — Seguimiento {$pedido->codigo_pedido}")

@section('content')
<section class="w-full max-w-4xl mx-auto">
    @if (session('status'))
        <div class="mb-space-lg rounded bg-tertiary-container p-space-md text-sm text-on-tertiary-container" role="status">{{ session('status') }}</div>
    @endif
    <div class="rounded-lg border border-outline-variant/30 bg-surface-container-lowest p-space-md sm:p-space-xl">
        <span class="text-[11px] font-semibold uppercase text-secondary tracking-[0.12em]">Seguimiento de alquiler</span>
        <h1 class="font-serif text-[30px] leading-tight font-semibold text-on-surface mt-1">{{ $pedido->codigo_pedido }}</h1>
        <div class="mt-space-md grid grid-cols-1 sm:grid-cols-2 gap-space-md text-sm">
            <div>
                <p class="text-[11px] uppercase font-semibold text-on-surface-variant">Estado del pedido</p>
                <p class="mt-1 font-semibold text-on-surface">{{ \App\Models\Pedido::ESTADOS[$pedido->estado] ?? $pedido->estado }}</p>
            </div>
            <div>
                <p class="text-[11px] uppercase font-semibold text-on-surface-variant">Entrega</p>
                <p class="mt-1 text-on-surface">
                    {{ $pedido->metodo_entrega === 'domicilio_vip' ? 'Domicilio' : 'Retiro en boutique' }}
                    @if ($pedido->metodo_entrega === 'domicilio_vip')
                        · {{ \App\Models\Pedido::ESTADOS_ENVIO[$pedido->estado_envio] ?? $pedido->estado_envio }}
                    @endif
                </p>
            </div>
        </div>
        @if ($pedido->transportadora || $pedido->numero_guia)
            <div class="mt-space-md rounded bg-surface-container-low p-space-md text-sm">
                <p class="font-semibold text-on-surface">{{ $pedido->transportadora }}</p>
                <p class="text-on-surface-variant">Guía: {{ $pedido->numero_guia }}</p>
            </div>
        @endif
        <div class="mt-space-lg border-t border-outline-variant/30 pt-space-lg">
            <h2 class="font-serif text-xl font-semibold text-on-surface">Prendas del pedido</h2>
            <ul class="mt-space-sm flex flex-col gap-2">
                @foreach ($pedido->reservas as $reserva)
                    <li class="flex flex-col sm:flex-row sm:justify-between gap-1 text-sm">
                        <span class="text-on-surface">{{ $reserva->unidadPrenda->prenda->nombre }} · Talla {{ $reserva->unidadPrenda->talla }}</span>
                        <span class="text-on-surface-variant">{{ $reserva->fecha_inicio->format('d/m/Y') }} – {{ $reserva->fecha_fin->format('d/m/Y') }}</span>
                    </li>
                @endforeach
            </ul>
            <p class="mt-space-md text-sm font-semibold text-on-surface">Total: ${{ number_format((float) $pedido->total, 0, ',', '.') }} COP</p>
        </div>
        <div class="mt-space-lg border-t border-outline-variant/30 pt-space-lg">
            <h2 class="font-serif text-xl font-semibold text-on-surface">Historial de envío</h2>
            <ol class="mt-space-md flex flex-col gap-space-md">
                @forelse ($pedido->seguimientos as $evento)
                    <li class="border-l-2 border-secondary pl-space-md">
                        <p class="text-sm font-semibold text-on-surface">{{ \App\Models\Pedido::ESTADOS_ENVIO[$evento->estado] ?? $evento->estado }}</p>
                        <p class="text-sm text-on-surface-variant">{{ $evento->descripcion }}</p>
                        <p class="text-[11px] text-outline mt-1">{{ $evento->created_at->format('d/m/Y H:i') }}</p>
                    </li>
                @empty
                    <li class="text-sm text-on-surface-variant">El atelier aún no registra actualizaciones.</li>
                @endforelse
            </ol>
        </div>
        @if (auth()->check() && auth()->user()->can('ver-mis-pedidos'))
            <a href="{{ route('pedidos.mine') }}" class="inline-flex mt-space-lg text-xs font-semibold text-secondary underline">Ir a mis pedidos</a>
        @endif
    </div>
</section>
@endsection
