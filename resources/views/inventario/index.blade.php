@extends('layouts.app')

@section('title', 'GalaSoft — Inventario de Prendas')

@section('content')
<div class="flex flex-col w-full">
    <section class="w-full pt-space-md pb-space-lg">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-space-lg">
            <div class="flex flex-col gap-space-xs max-w-xl">
                <span class="text-[11px] font-semibold uppercase text-secondary tracking-[0.12em]">
                    Control de Archivo
                </span>
                <h1 class="font-serif text-[28px] md:text-[32px] leading-[1.25] font-semibold tracking-[-0.01em] text-on-surface">
                    Inventario de Prendas
                </h1>
            </div>

            <div class="flex flex-wrap items-center gap-3 w-full md:w-auto">
                <form action="{{ route('inventario.index') }}" method="GET" class="flex-1 md:w-72">
                    @if (($estadoActivo ?? 'todos') !== 'todos')
                        <input type="hidden" name="estado" value="{{ $estadoActivo }}" />
                    @endif
                    <div class="flex items-center gap-2 bg-surface-container-lowest px-4 h-11 rounded-lg shadow-sm border border-outline-variant/25 focus-within:border-secondary transition-colors">
                        <span class="material-symbols-outlined text-on-surface-variant text-[18px]">search</span>
                        <input
                            type="text"
                            name="q"
                            value="{{ request('q') }}"
                            placeholder="Buscar SKU, talla o prenda..."
                            aria-label="Buscar SKU, talla o prenda"
                            class="w-full bg-transparent text-[13px] text-on-surface placeholder:text-outline focus:outline-none"
                        />
                    </div>
                </form>

                <button
                    type="button"
                    id="open-garment-modal"
                    class="h-11 px-5 rounded bg-primary text-on-primary text-xs font-semibold tracking-[0.06em] hover:bg-primary-container transition-colors inline-flex items-center justify-center whitespace-nowrap cursor-pointer"
                >
                    + Incorporar Prenda
                </button>
            </div>
        </div>

        {{-- Métricas rápidas / Filtros por estado --}}
        <div class="mt-8 grid grid-cols-2 lg:grid-cols-4 gap-4 border-y border-outline-variant/40 py-6">
            <a href="{{ route('inventario.index', array_filter(['q' => request('q')])) }}" class="group block">
                <span class="text-[11px] font-semibold uppercase tracking-[0.1em] {{ ($estadoActivo ?? 'todos') === 'todos' ? 'text-secondary' : 'text-outline group-hover:text-on-surface' }} block">
                    Total Unidades
                </span>
                <span class="font-serif text-3xl text-on-surface tabular-nums mt-1 block">{{ $metricas['total'] ?? 0 }}</span>
            </a>
            <a href="{{ route('inventario.index', array_filter(['estado' => 'disponible', 'q' => request('q')])) }}" class="group block">
                <span class="text-[11px] font-semibold uppercase tracking-[0.1em] {{ ($estadoActivo ?? 'todos') === 'disponible' ? 'text-secondary' : 'text-outline group-hover:text-on-surface' }} block">
                    Disponibles
                </span>
                <span class="font-serif text-3xl text-on-surface tabular-nums mt-1 block">{{ $metricas['disponibles'] ?? 0 }}</span>
            </a>
            <a href="{{ route('inventario.index', array_filter(['estado' => 'en_alquiler', 'q' => request('q')])) }}" class="group block">
                <span class="text-[11px] font-semibold uppercase tracking-[0.1em] {{ ($estadoActivo ?? 'todos') === 'en_alquiler' ? 'text-secondary' : 'text-outline group-hover:text-on-surface' }} block">
                    En Alquiler / Reservadas
                </span>
                <span class="font-serif text-3xl text-on-surface tabular-nums mt-1 block">{{ $metricas['en_alquiler'] ?? 0 }}</span>
            </a>
            <a href="{{ route('inventario.index', array_filter(['estado' => 'tintoreria_mantenimiento', 'q' => request('q')])) }}" class="group block">
                <span class="text-[11px] font-semibold uppercase tracking-[0.1em] {{ ($estadoActivo ?? 'todos') === 'tintoreria_mantenimiento' ? 'text-secondary' : 'text-outline group-hover:text-on-surface' }} block">
                    En Tintorería
                </span>
                <span class="font-serif text-3xl text-on-surface tabular-nums mt-1 block">{{ $metricas['tintoreria'] ?? 0 }}</span>
            </a>
        </div>
    </section>

    <section class="w-full pb-space-xl overflow-x-auto">
        <div class="bg-surface-container-lowest rounded-lg shadow-sm border border-outline-variant/25 overflow-hidden min-w-[760px]">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-outline-variant/40 bg-surface-container-low/60 text-[11px] font-semibold uppercase tracking-[0.08em] text-on-surface-variant">
                        <th class="py-3.5 px-5">Prenda</th>
                        <th class="py-3.5 px-4">SKU</th>
                        <th class="py-3.5 px-4">Categoría</th>
                        <th class="py-3.5 px-4">Talla &amp; Color</th>
                        <th class="py-3.5 px-4">Tarifa / Día</th>
                        <th class="py-3.5 px-5 text-right">Estado en Taller</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant/30 text-[13px]">
                    @forelse ($unidades as $unidad)
                        <tr class="hover:bg-surface-container-low/40 transition-colors">
                            <td class="py-3.5 px-5">
                                <div class="flex items-center gap-3.5">
                                    <img
                                        src="{{ $unidad->prenda->imagenUrl() }}"
                                        alt="{{ $unidad->prenda->nombre }}"
                                        referrerpolicy="no-referrer"
                                        class="w-11 h-14 object-cover rounded bg-surface-container-low shrink-0"
                                    />
                                    <div class="min-w-0">
                                        <p class="font-serif text-base font-medium text-on-surface truncate">{{ $unidad->prenda->nombre }}</p>
                                        <p class="text-xs text-on-surface-variant truncate">{{ $unidad->prenda->composicion_tela }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="py-3.5 px-4 font-mono text-xs text-on-surface-variant tabular-nums">{{ $unidad->sku }}</td>
                            <td class="py-3.5 px-4 text-on-surface-variant">{{ $unidad->prenda->categoria?->nombre ?? '—' }}</td>
                            <td class="py-3.5 px-4 text-on-surface">
                                <span>{{ $unidad->talla }}</span>
                                @if ($unidad->color)
                                    <span class="block text-xs text-on-surface-variant">{{ $unidad->color }}</span>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 font-semibold text-on-surface tabular-nums">
                                ${{ number_format((float) $unidad->prenda->tarifa_alquiler_dia, 0, ',', '.') }}
                            </td>
                            <td class="py-3.5 px-5 text-right">
                                <form action="{{ route('inventario.update', $unidad) }}" method="POST" class="inline-block">
                                    @csrf
                                    @method('PATCH')
                                    <select
                                        name="estado"
                                        aria-label="Estado en taller para {{ $unidad->sku }}"
                                        onchange="this.form.submit()"
                                        class="px-3 py-1.5 rounded bg-surface-container-low text-xs font-semibold text-on-surface cursor-pointer focus:outline-none"
                                    >
                                        @foreach (\App\Models\UnidadPrenda::ESTADOS as $valor => $etiqueta)
                                            <option value="{{ $valor }}" @selected($unidad->estado === $valor)>
                                                {{ $etiqueta }}
                                            </option>
                                        @endforeach
                                    </select>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-12 text-center text-on-surface-variant">
                                No hay unidades registradas con los filtros seleccionados.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</div>

{{-- Modal para incorporar prenda al inventario --}}
<div class="hidden fixed inset-0 z-50 bg-primary/35 backdrop-blur-sm items-center justify-center p-space-md" id="garment-modal" role="dialog" aria-modal="true" aria-labelledby="garment-modal-title">
    <div class="bg-surface-container-lowest rounded-lg shadow-xl max-w-lg w-full p-space-xl flex flex-col gap-space-lg">
        <div class="flex items-start justify-between gap-space-md">
            <div>
                <span class="text-[11px] font-semibold uppercase tracking-[0.1em] text-secondary">
                    Alta en Archivo
                </span>
                <h3 id="garment-modal-title" class="font-serif text-[24px] leading-8 font-medium text-on-surface mt-space-xs">
                    Incorporar Prenda al Inventario
                </h3>
            </div>
            <button type="button" id="close-garment-modal" aria-label="Cerrar" class="text-on-surface-variant hover:text-on-surface cursor-pointer">
                <span class="material-symbols-outlined text-[20px]">close</span>
            </button>
        </div>

        <form action="{{ route('inventario.store') }}" method="POST" class="flex flex-col gap-space-md">
            @csrf

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-space-md">
                <div class="flex flex-col gap-1.5">
                    <label for="nombre" class="text-[11px] font-semibold uppercase tracking-[0.08em] text-on-surface-variant">
                        Nombre de la prenda
                    </label>
                    <input
                        id="nombre"
                        name="nombre"
                        type="text"
                        required
                        maxlength="180"
                        placeholder="Ej. Vestido Lumière"
                        class="w-full h-11 px-space-md rounded bg-surface-container-low text-[13px] text-on-surface focus:outline-none focus:ring-1 focus:ring-secondary"
                    />
                </div>

                <div class="flex flex-col gap-1.5">
                    <label for="categoria_id" class="text-[11px] font-semibold uppercase tracking-[0.08em] text-on-surface-variant">
                        Categoría
                    </label>
                    <select
                        id="categoria_id"
                        name="categoria_id"
                        required
                        class="w-full h-11 px-space-md rounded bg-surface-container-low text-[13px] text-on-surface focus:outline-none focus:ring-1 focus:ring-secondary"
                    >
                        @foreach ($categorias as $categoria)
                            <option value="{{ $categoria->id }}">{{ $categoria->nombre }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="flex flex-col gap-1.5">
                <label for="composicion_tela" class="text-[11px] font-semibold uppercase tracking-[0.08em] text-on-surface-variant">
                    Composición del tejido
                </label>
                <input
                    id="composicion_tela"
                    name="composicion_tela"
                    type="text"
                    required
                    maxlength="150"
                    placeholder="Ej. 100% Seda Natural"
                    class="w-full h-11 px-space-md rounded bg-surface-container-low text-[13px] text-on-surface focus:outline-none focus:ring-1 focus:ring-secondary"
                />
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-space-md">
                <div class="flex flex-col gap-1.5">
                    <label for="talla" class="text-[11px] font-semibold uppercase tracking-[0.08em] text-on-surface-variant">
                        Talla
                    </label>
                    <input
                        id="talla"
                        name="talla"
                        type="text"
                        required
                        maxlength="20"
                        placeholder="Ej. M / 38"
                        class="w-full h-11 px-space-md rounded bg-surface-container-low text-[13px] text-on-surface focus:outline-none focus:ring-1 focus:ring-secondary"
                    />
                </div>

                <div class="flex flex-col gap-1.5">
                    <label for="color" class="text-[11px] font-semibold uppercase tracking-[0.08em] text-on-surface-variant">
                        Color (opcional)
                    </label>
                    <input
                        id="color"
                        name="color"
                        type="text"
                        maxlength="60"
                        placeholder="Ej. Marfil"
                        class="w-full h-11 px-space-md rounded bg-surface-container-low text-[13px] text-on-surface focus:outline-none focus:ring-1 focus:ring-secondary"
                    />
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-space-md">
                <div class="flex flex-col gap-1.5">
                    <label for="tarifa_alquiler_dia" class="text-[11px] font-semibold uppercase tracking-[0.08em] text-on-surface-variant">
                        Tarifa diaria (COP)
                    </label>
                    <input
                        id="tarifa_alquiler_dia"
                        name="tarifa_alquiler_dia"
                        type="number"
                        required
                        min="50000"
                        step="1000"
                        value="180000"
                        class="w-full h-11 px-space-md rounded bg-surface-container-low text-[13px] text-on-surface tabular-nums focus:outline-none focus:ring-1 focus:ring-secondary"
                    />
                </div>

                <div class="flex flex-col gap-1.5">
                    <label for="deposito_garantia" class="text-[11px] font-semibold uppercase tracking-[0.08em] text-on-surface-variant">
                        Depósito garantía (COP)
                    </label>
                    <input
                        id="deposito_garantia"
                        name="deposito_garantia"
                        type="number"
                        min="0"
                        step="1000"
                        value="50000"
                        class="w-full h-11 px-space-md rounded bg-surface-container-low text-[13px] text-on-surface tabular-nums focus:outline-none focus:ring-1 focus:ring-secondary"
                    />
                </div>
            </div>

            <div class="flex flex-col gap-1.5">
                <label for="descripcion" class="text-[11px] font-semibold uppercase tracking-[0.08em] text-on-surface-variant">
                    Descripción (opcional)
                </label>
                <textarea
                    id="descripcion"
                    name="descripcion"
                    rows="2"
                    placeholder="Detalles de corte, escote o confección..."
                    class="w-full px-space-md py-2.5 rounded bg-surface-container-low text-[13px] text-on-surface focus:outline-none focus:ring-1 focus:ring-secondary"
                ></textarea>
            </div>

            <div class="flex items-center justify-end gap-space-md pt-space-sm">
                <button
                    type="button"
                    id="cancel-garment-modal"
                    class="px-space-md py-space-sm text-[12px] font-semibold text-on-surface-variant hover:text-on-surface cursor-pointer"
                >
                    Cancelar
                </button>
                <button
                    type="submit"
                    class="px-space-lg py-space-sm rounded bg-primary text-on-primary text-[12px] font-semibold tracking-[0.06em] hover:bg-primary-container transition-colors cursor-pointer"
                >
                    Guardar Prenda
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    (function () {
        const openBtn = document.getElementById('open-garment-modal');
        const modal = document.getElementById('garment-modal');
        const closeBtn = document.getElementById('close-garment-modal');
        const cancelBtn = document.getElementById('cancel-garment-modal');

        if (!openBtn || !modal) return;

        function close() {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        openBtn.addEventListener('click', () => {
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        });
        closeBtn.addEventListener('click', close);
        cancelBtn.addEventListener('click', close);
        modal.addEventListener('click', (e) => {
            if (e.target === modal) close();
        });
    })();
</script>
@endpush
