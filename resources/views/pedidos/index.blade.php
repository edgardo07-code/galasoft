@extends('layouts.app')

@section('title', 'GalaSoft — Pedidos de clientes')

@section('content')
<section class="w-full max-w-6xl mx-auto">
    <div class="mb-space-xl">
        <span class="text-[11px] font-semibold uppercase text-secondary tracking-[0.12em]">Operación del atelier</span>
        <h1 class="font-serif text-[30px] leading-tight font-semibold text-on-surface mt-1">Pedidos de alquiler</h1>
        <p class="text-sm text-on-surface-variant mt-2">Consulta el cliente, el estado del pedido y administra el despacho.</p>
    </div>

    <form action="{{ route('pedidos.index') }}" method="GET" class="mb-space-lg grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-[minmax(220px,1fr)_200px_200px_auto_auto] gap-space-sm items-end">
        <div class="flex flex-col gap-1">
            <label for="q" class="text-[11px] font-semibold uppercase tracking-[0.08em] text-on-surface-variant">Buscar pedido o cliente</label>
            <input id="q" name="q" type="search" value="{{ $filters['q'] ?? '' }}" maxlength="100" placeholder="Código, nombre o correo" class="h-11 px-3 rounded bg-surface-container-low text-sm" />
        </div>
        <div class="flex flex-col gap-1">
            <label for="estado" class="text-[11px] font-semibold uppercase tracking-[0.08em] text-on-surface-variant">Estado</label>
            <select id="estado" name="estado" class="h-11 px-3 rounded bg-surface-container-low text-sm">
                <option value="">Todos los estados</option>
                @foreach (\App\Models\Pedido::ESTADOS as $value => $label)
                    <option value="{{ $value }}" @selected(($filters['estado'] ?? '') === $value)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div class="flex flex-col gap-1">
            <label for="estado_envio" class="text-[11px] font-semibold uppercase tracking-[0.08em] text-on-surface-variant">Envío</label>
            <select id="estado_envio" name="estado_envio" class="h-11 px-3 rounded bg-surface-container-low text-sm">
                <option value="">Todos los envíos</option>
                @foreach (\App\Models\Pedido::ESTADOS_ENVIO as $value => $label)
                    <option value="{{ $value }}" @selected(($filters['estado_envio'] ?? '') === $value)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="h-11 px-space-md rounded bg-primary text-on-primary text-xs font-semibold uppercase tracking-[0.08em] hover:bg-primary-container transition-colors cursor-pointer">
            Filtrar
        </button>
        <a href="{{ route('pedidos.index') }}" class="h-11 px-space-md inline-flex items-center justify-center rounded border border-outline-variant text-xs font-semibold text-on-surface-variant hover:bg-surface-container-low transition-colors">
            Limpiar
        </a>
    </form>

    @if (session('status'))
        <div class="mb-space-lg rounded bg-tertiary-container p-space-md text-sm text-on-tertiary-container" role="status">{{ session('status') }}</div>
    @endif

    @if ($pedidos->isEmpty())
        <div class="rounded-lg border border-outline-variant/30 bg-surface-container-lowest p-space-xl text-center">
            <p class="font-serif text-xl text-on-surface">
                {{ $filters !== [] ? 'No hay pedidos que coincidan con los filtros' : 'Aún no hay pedidos' }}
            </p>
            @if ($filters !== [])
                <a href="{{ route('pedidos.index') }}" class="inline-flex mt-space-md text-xs font-semibold text-secondary underline">Quitar filtros</a>
            @endif
        </div>
    @else
        <div class="flex flex-col gap-space-md">
            @foreach ($pedidos as $pedido)
                @php
                    $estadoClase = match ($pedido->estado) {
                        'confirmada', 'completada' => 'bg-tertiary-container text-on-tertiary-container',
                        'cancelada' => 'bg-error-container text-on-error-container',
                        default => 'bg-secondary-container text-on-secondary-container',
                    };
                    $envioClase = $pedido->estado_envio === 'entregado'
                        ? 'bg-tertiary-container text-on-tertiary-container'
                        : 'bg-surface-container-low text-on-surface-variant';
                @endphp
                <article class="rounded-lg border border-outline-variant/30 bg-surface-container-lowest p-space-md sm:p-space-lg flex flex-col lg:flex-row lg:items-center gap-space-md">
                    <div class="min-w-0 flex-1">
                        <div class="flex flex-wrap items-center gap-2">
                            <h2 class="font-serif text-lg font-semibold text-on-surface">{{ $pedido->codigo_pedido }}</h2>
                            <span class="rounded-full px-2.5 py-1 text-[11px] font-semibold {{ $estadoClase }}">
                                {{ \App\Models\Pedido::ESTADOS[$pedido->estado] ?? $pedido->estado }}
                            </span>
                            @if ($pedido->metodo_entrega === 'domicilio_vip')
                                <span class="rounded-full px-2.5 py-1 text-[11px] font-semibold {{ $envioClase }}">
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
                        <a href="{{ route('pedidos.show', ['pedido' => $pedido]) }}" class="px-space-md py-space-sm rounded bg-primary text-on-primary text-xs font-semibold whitespace-nowrap transition-colors hover:bg-primary-container">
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
