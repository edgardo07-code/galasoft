@extends('layouts.app')

@section('title', 'GalaSoft — Carrito de alquiler')

@section('content')
<section class="w-full max-w-6xl mx-auto">
    <div class="mb-space-xl">
        <span class="text-[11px] font-semibold uppercase text-secondary tracking-[0.12em]">Reserva de prendas</span>
        <h1 class="font-serif text-[30px] leading-tight font-semibold text-on-surface mt-1">Tu carrito</h1>
        <p class="text-sm text-on-surface-variant mt-2">
            Puedes continuar como invitado. Las unidades se retienen temporalmente durante 30 minutos.
        </p>
        @if (auth()->guest())
            <p class="text-xs text-on-surface-variant mt-1">
                <a href="{{ route('login') }}" class="underline font-semibold text-secondary">Inicia sesión</a>
                para asociar este carrito a tu cuenta.
            </p>
        @endif
    </div>

    @if ($errors->any())
        <div class="mb-space-lg rounded bg-error-container p-space-md text-sm text-on-error-container" role="alert">
            <ul class="list-disc pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if (session('status'))
        <div class="mb-space-lg rounded bg-tertiary-container p-space-md text-sm text-on-tertiary-container" role="status">
            {{ session('status') }}
        </div>
    @endif

    @if ($lineas->isEmpty())
        <div class="rounded-lg border border-outline-variant/30 bg-surface-container-lowest p-space-xl text-center">
            <span class="material-symbols-outlined text-4xl text-outline">shopping_bag</span>
            <h2 class="font-serif text-xl text-on-surface mt-2">Todavía no agregas prendas</h2>
            <p class="text-sm text-on-surface-variant mt-1">Elige una unidad y las fechas de alquiler en el catálogo.</p>
            <a href="{{ route('catalogo.index') }}" class="inline-flex mt-space-md px-space-lg py-space-sm rounded bg-primary text-on-primary text-xs font-semibold">
                Volver al catálogo
            </a>
        </div>
    @else
        <div class="grid grid-cols-1 lg:grid-cols-[minmax(0,1.5fr)_minmax(300px,0.8fr)] gap-space-lg items-start">
            <div class="flex flex-col gap-space-md">
                @foreach ($lineas as $linea)
                    @php
                        $item = $linea['item'];
                        $unidad = $item->unidadPrenda;
                        $prenda = $unidad->prenda;
                    @endphp
                    <article class="rounded-lg border border-outline-variant/30 bg-surface-container-lowest p-space-md sm:p-space-lg flex flex-col sm:flex-row gap-space-md">
                        <img
                            src="{{ $prenda->imagenUrl() }}"
                            alt="{{ $prenda->nombre }}"
                            class="w-full sm:w-28 aspect-[4/3] sm:aspect-[3/4] object-cover rounded bg-surface-container-low"
                        />
                        <div class="min-w-0 flex-1">
                            <div class="flex flex-wrap justify-between gap-2">
                                <div>
                                    <h2 class="font-serif text-lg font-semibold text-on-surface">{{ $prenda->nombre }}</h2>
                                    <p class="text-xs text-on-surface-variant">
                                        {{ $unidad->sku }} · Talla {{ $unidad->talla }} · {{ $unidad->color ?? 'Estándar' }}
                                    </p>
                                </div>
                                <form action="{{ route('carrito.items.destroy', ['item' => $item]) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-xs font-semibold text-error hover:underline cursor-pointer">
                                        Quitar
                                    </button>
                                </form>
                            </div>
                            <div class="mt-space-md grid grid-cols-2 gap-y-2 text-xs">
                                <span class="text-on-surface-variant">Período</span>
                                <span class="text-right text-on-surface">{{ $item->fecha_inicio->format('d/m/Y') }} – {{ $item->fecha_fin->format('d/m/Y') }}</span>
                                <span class="text-on-surface-variant">{{ $linea['dias'] }} días × {{ '$'.number_format($linea['tarifa_diaria'], 0, ',', '.') }}</span>
                                <span class="text-right font-semibold text-on-surface">${{ number_format($linea['alquiler'], 0, ',', '.') }}</span>
                                <span class="text-on-surface-variant">Depósito de garantía</span>
                                <span class="text-right text-on-surface">${{ number_format($linea['deposito'], 0, ',', '.') }}</span>
                                <span class="text-on-surface-variant">Retención hasta</span>
                                <span class="text-right text-on-surface">{{ $item->expira_en->format('d/m/Y H:i') }}</span>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>

            <form action="{{ route('carrito.checkout') }}" method="POST" class="rounded-lg border border-outline-variant/30 bg-surface-container-lowest p-space-md sm:p-space-lg flex flex-col gap-space-md">
                @csrf
                <h2 class="font-serif text-xl font-semibold text-on-surface">Datos del pedido</h2>
                <div class="flex flex-col gap-1">
                    <label for="nombre_cliente" class="text-[11px] font-semibold uppercase tracking-[0.08em] text-on-surface-variant">Nombre completo</label>
                    <input id="nombre_cliente" name="nombre_cliente" required maxlength="150" value="{{ auth()->user()?->name ?? old('nombre_cliente') }}" @if (auth()->check()) readonly @endif class="h-10 px-3 rounded bg-surface-container-low text-sm" />
                </div>
                <div class="flex flex-col gap-1">
                    <label for="correo_cliente" class="text-[11px] font-semibold uppercase tracking-[0.08em] text-on-surface-variant">Correo electrónico</label>
                    <input id="correo_cliente" name="correo_cliente" type="email" required maxlength="150" value="{{ auth()->user()?->email ?? old('correo_cliente') }}" @if (auth()->check()) readonly @endif class="h-10 px-3 rounded bg-surface-container-low text-sm" />
                </div>
                <div class="flex flex-col gap-1">
                    <label for="telefono_cliente" class="text-[11px] font-semibold uppercase tracking-[0.08em] text-on-surface-variant">Teléfono</label>
                    <input id="telefono_cliente" name="telefono_cliente" type="tel" required maxlength="25" value="{{ auth()->user()?->telefono ?? old('telefono_cliente') }}" @if (auth()->user()?->telefono) readonly @endif class="h-10 px-3 rounded bg-surface-container-low text-sm" />
                </div>
                <div class="flex flex-col gap-1">
                    <label for="metodo_entrega" class="text-[11px] font-semibold uppercase tracking-[0.08em] text-on-surface-variant">Método de entrega</label>
                    <select id="metodo_entrega" name="metodo_entrega" required class="h-10 px-3 rounded bg-surface-container-low text-sm">
                        <option value="retiro_boutique" @selected(old('metodo_entrega', 'retiro_boutique') === 'retiro_boutique')>Retiro en boutique — sin costo</option>
                        <option value="domicilio_vip" @selected(old('metodo_entrega') === 'domicilio_vip')>Domicilio — ${{ number_format($costoDomicilio, 0, ',', '.') }} COP</option>
                    </select>
                </div>
                <div class="flex flex-col gap-1">
                    <label for="direccion_envio" class="text-[11px] font-semibold uppercase tracking-[0.08em] text-on-surface-variant">Dirección de entrega (si aplica)</label>
                    <textarea id="direccion_envio" name="direccion_envio" rows="2" maxlength="255" class="px-3 py-2 rounded bg-surface-container-low text-sm">{{ old('direccion_envio') }}</textarea>
                </div>

                <div class="border-t border-outline-variant/30 pt-space-md flex flex-col gap-2 text-sm">
                    <div class="flex justify-between gap-3">
                        <span class="text-on-surface-variant">Alquileres</span>
                        <span class="font-semibold">${{ number_format($subtotal, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between gap-3">
                        <span class="text-on-surface-variant">Depósitos de garantía</span>
                        <span class="font-semibold">${{ number_format($deposito, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between gap-3">
                        <span class="text-on-surface-variant">Abono inicial ({{ $anticipoPorcentaje }}% del alquiler)</span>
                        <span class="font-semibold">${{ number_format($anticipo, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between gap-3 border-t border-outline-variant/30 pt-2">
                        <span class="font-semibold text-on-surface">Total estimado</span>
                        <span
                            id="cart-estimated-total"
                            class="font-semibold text-on-surface"
                            data-base="{{ $subtotal + $deposito }}"
                            data-shipping="{{ $costoDomicilio }}"
                        >${{ number_format($subtotal + $deposito, 0, ',', '.') }} COP</span>
                    </div>
                    <p class="text-xs text-on-surface-variant">
                        El domicilio se suma al total si lo seleccionas. No se cobra en línea: el pedido queda pendiente de confirmación manual del atelier.
                    </p>
                </div>

                <button type="submit" class="w-full px-space-lg py-space-md rounded bg-primary text-on-primary text-xs font-semibold uppercase tracking-[0.08em] hover:bg-primary-container transition-colors cursor-pointer">
                    Confirmar pedido
                </button>
            </form>
        </div>
    @endif
</section>
@endsection

@push('scripts')
<script>
    (function () {
        const delivery = document.getElementById('metodo_entrega');
        const address = document.getElementById('direccion_envio');
        const total = document.getElementById('cart-estimated-total');
        if (!delivery || !address || !total) return;

        function updateCheckoutFields() {
            const homeDelivery = delivery.value === 'domicilio_vip';
            address.required = homeDelivery;

            const amount = Number(total.dataset.base) + (homeDelivery ? Number(total.dataset.shipping) : 0);
            total.textContent = '$' + new Intl.NumberFormat('es-CO').format(amount) + ' COP';
        }

        delivery.addEventListener('change', updateCheckoutFields);
        updateCheckoutFields();
    })();
</script>
@endpush
