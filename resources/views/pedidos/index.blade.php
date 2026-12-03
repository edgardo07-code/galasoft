@extends('layouts.app')

@section('title', 'GalaSoft — Pedidos de clientes')

@section('content')
<section class="w-full max-w-6xl mx-auto">
    <div class="mb-space-xl">
        <span class="text-[11px] font-semibold uppercase text-secondary tracking-[0.12em]">Operación del atelier</span>
        <h1 class="font-serif text-[30px] leading-tight font-semibold text-on-surface mt-1">Pedidos de alquiler</h1>
        <p class="text-sm text-on-surface-variant mt-2">Consulta el cliente, el estado del pedido y administra el despacho.</p>
    </div>

    @if (session('status'))
        <div class="mb-space-lg rounded bg-tertiary-container p-space-md text-sm text-on-tertiary-container" role="status">{{ session('status') }}</div>
    @endif

    @if ($pedidos->isEmpty())
        <div class="rounded-lg border border-outline-variant/30 bg-surface-container-lowest p-space-xl text-center">
            <p class="font-serif text-xl text-on-surface">Aún no hay pedidos</p>
        </div>
    @else
        <div class="flex flex-col gap-space-md">
            @foreach ($pedidos as $pedido)
                <article class="rounded-lg border border-outline-variant/30 bg-surface-container-lowest p-space-md sm:p-space-lg flex flex-col lg:flex-row lg:items-center gap-space-md">
                    <div class="min-w-0 flex-1">
                        <div class="flex flex-wrap items-center gap-2">
                            <h2 class="font-serif text-lg font-semibold text-on-surface">{{ $pedido->codigo_pedido }}</h2>
                            <span class="rounded-full bg-surface-container-low px-2.5 py-1 text-[11px] font-semibold text-on-surface-variant">
                                {{ \App\Models\Pedido::ESTADOS[$pedido->estado] ?? $pedido->estado }}
                            </span>
                            @if ($pedido->metodo_entrega === 'domicilio_vip')
                                <span class="rounded-full bg-secondary-container px-2.5 py-1 text-[11px] font-semibold text-on-secondary-container">
                                    Envío: {{ \App\Models\Pedido::ESTADOS_ENVIO[$pedido->estado_envio] ?? $pedido->estado_envio }}
                                </span>
                            @endif
                        </div>
                        <p class="text-sm font-semibold text-on-surface mt-1">{{ $pedido->nombre_cliente }}</p>
                        <p class="text-xs text-on-surface-variant">{{ $pedido->correo_cliente }} · {{ $pedido->telefono_cliente }}</p>
                        <p class="text-xs text-on-surface-variant mt-1">
                            {{ $pedido->usuario_id ? 'Cuenta registrada' : 'Compra como invitado' }} ·
                            {{ $pedido->reservas_count }} {{ $pedido->reservas_count === 1 ? 'prenda' : 'prendas' }} ·
                            {{ $pedido->created_at->format('d/m/Y H:i') }}
                        </p>
                    </div>
                    <div class="flex items-center justify-between lg:justify-end gap-space-lg">
                        <span class="text-base font-semibold tabular-nums text-on-surface">${{ number_format((float) $pedido->total, 0, ',', '.') }} COP</span>
                        <a href="{{ route('pedidos.show', $pedido) }}" class="px-space-md py-space-sm rounded bg-primary text-on-primary text-xs font-semibold whitespace-nowrap">
                            Administrar pedido
                        </a>
                    </div>
                </article>
            @endforeach
        </div>
        <div class="mt-space-lg">{{ $pedidos->links() }}</div>
    @endif
</section>
@endsection
