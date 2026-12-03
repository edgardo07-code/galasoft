@extends('layouts.app')

@section('title', 'GalaSoft — Mis pedidos')

@section('content')
<section class="w-full max-w-5xl mx-auto">
    <div class="mb-space-xl">
        <span class="text-[11px] font-semibold uppercase text-secondary tracking-[0.12em]">Cuenta de cliente</span>
        <h1 class="font-serif text-[30px] leading-tight font-semibold text-on-surface mt-1">Mis pedidos</h1>
    </div>

    @if ($pedidos->isEmpty())
        <div class="rounded-lg border border-outline-variant/30 bg-surface-container-lowest p-space-xl text-center">
            <p class="font-serif text-xl text-on-surface">Aún no tienes pedidos</p>
            <a href="{{ route('catalogo.index') }}" class="inline-flex mt-space-md px-space-lg py-space-sm rounded bg-primary text-on-primary text-xs font-semibold">
                Explorar catálogo
            </a>
        </div>
    @else
        <div class="flex flex-col gap-space-md">
            @foreach ($pedidos as $pedido)
                <article class="rounded-lg border border-outline-variant/30 bg-surface-container-lowest p-space-md sm:p-space-lg flex flex-col sm:flex-row sm:items-center justify-between gap-space-md">
                    <div>
                        <h2 class="font-serif text-lg font-semibold text-on-surface">{{ $pedido->codigo_pedido }}</h2>
                        <p class="text-xs text-on-surface-variant mt-1">{{ $pedido->created_at->format('d/m/Y H:i') }} · {{ $pedido->reservas_count }} prendas</p>
                        <p class="text-sm text-on-surface mt-2">
                            {{ \App\Models\Pedido::ESTADOS[$pedido->estado] ?? $pedido->estado }}
                            @if ($pedido->metodo_entrega === 'domicilio_vip')
                                · Envío: {{ \App\Models\Pedido::ESTADOS_ENVIO[$pedido->estado_envio] ?? $pedido->estado_envio }}
                            @endif
                        </p>
                    </div>
                    <div class="flex items-center justify-between sm:justify-end gap-space-lg">
                        <span class="font-semibold tabular-nums text-on-surface">${{ number_format((float) $pedido->total, 0, ',', '.') }} COP</span>
                        <a href="{{ route('pedidos.seguimiento', $pedido->token_seguimiento) }}" class="px-space-md py-space-sm rounded bg-primary text-on-primary text-xs font-semibold whitespace-nowrap">
                            Ver seguimiento
                        </a>
                    </div>
                </article>
            @endforeach
        </div>
        <div class="mt-space-lg">{{ $pedidos->links() }}</div>
    @endif
</section>
@endsection
