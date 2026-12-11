@extends('layouts.app')

@section('title', $ajustes->nombre_comercial.' — Catálogo')

@section('content')
<div class="flex flex-col w-full">
    {{-- Encabezado de colección y buscador --}}
    <section class="w-full pt-space-md pb-space-xl">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-space-lg">
            <div class="flex flex-col gap-space-xs max-w-xl">
                <span class="text-[11px] font-semibold uppercase text-secondary tracking-[0.12em]">
                    Catálogo {{ date('Y') }}
                </span>
                <h1 class="font-serif text-[28px] md:text-[32px] leading-[1.25] font-semibold tracking-[-0.01em] text-on-surface">
                    {{ $ajustes->nombre_comercial }}
                </h1>
            </div>

            <div class="w-full md:w-80">
                <div class="flex items-center gap-space-sm bg-surface-container-lowest px-space-md h-12 rounded-lg shadow-sm border border-outline-variant/25 focus-within:border-secondary transition-colors">
                    <span class="material-symbols-outlined text-on-surface-variant text-[18px]">search</span>
                    <input
                        id="catalog-search"
                        type="text"
                        value="{{ request('q') }}"
                        placeholder="Buscar por prenda o tejido..."
                        aria-label="Buscar por prenda o tejido"
                        class="w-full bg-transparent text-[13px] text-on-surface placeholder:text-outline focus:outline-none"
                    />
                </div>
            </div>
        </div>

        {{-- Pestañas de categoría y conteo --}}
        <div class="mt-space-xl flex flex-wrap items-center justify-between gap-space-md">
            <div class="flex flex-wrap items-center gap-space-xl" id="category-tabs">
                <button
                    type="button"
                    data-category="todos"
                    class="category-tab group flex flex-col items-start gap-space-xs cursor-pointer whitespace-nowrap shrink-0"
                >
                    <span class="text-[12px] font-semibold uppercase tracking-[0.08em] transition-colors {{ ($categoriaActiva ?? 'todos') === 'todos' ? 'text-on-surface' : 'text-on-surface-variant group-hover:text-on-surface' }}">
                        Todos
                    </span>
                    <span class="tab-underline h-px bg-secondary transition-all duration-300 {{ ($categoriaActiva ?? 'todos') === 'todos' ? 'w-full' : 'w-0' }}"></span>
                </button>

                @foreach ($categorias as $categoria)
                    <button
                        type="button"
                        data-category="{{ $categoria->slug }}"
                        class="category-tab group flex flex-col items-start gap-space-xs cursor-pointer whitespace-nowrap shrink-0"
                    >
                        <span class="text-[12px] font-semibold uppercase tracking-[0.08em] transition-colors {{ ($categoriaActiva ?? 'todos') === $categoria->slug ? 'text-on-surface' : 'text-on-surface-variant group-hover:text-on-surface' }}">
                            {{ $categoria->nombre }}
                        </span>
                        <span class="tab-underline h-px bg-secondary transition-all duration-300 {{ ($categoriaActiva ?? 'todos') === $categoria->slug ? 'w-full' : 'w-0' }}"></span>
                    </button>
                @endforeach
            </div>

            <span class="text-[13px] text-on-surface-variant tabular-nums" id="results-count">
                {{ $prendas->count() }} {{ $prendas->count() === 1 ? 'pieza disponible' : 'piezas disponibles' }}
            </span>
        </div>
    </section>

    {{-- Grilla de prendas --}}
    <section class="w-full pb-space-xl">
        <div class="grid grid-cols-1 sm:grid-cols-2 {{ $ajustes->estilo_tarjetas === 'compact' ? 'lg:grid-cols-5' : 'lg:grid-cols-4' }} gap-x-gutter gap-y-space-xl" id="catalog-grid">
            @foreach ($prendas as $prenda)
                @php
                    $cardStyle = $ajustes->estilo_tarjetas ?? 'editorial';
                    $cardClasses = match ($cardStyle) {
                        'soft' => 'rounded-3xl shadow-md hover:shadow-xl',
                        'compact' => 'rounded-md border border-outline-variant/30 shadow-none hover:shadow-sm',
                        default => 'rounded-lg shadow-sm hover:shadow-md',
                    };
                    $imageRatio = match ($cardStyle) {
                        'soft' => 'aspect-[4/5]',
                        'compact' => 'aspect-square',
                        default => 'aspect-[3/4]',
                    };
                    $contentPadding = $cardStyle === 'compact' ? 'p-space-md' : 'p-space-lg';
                    $buttonShape = $cardStyle === 'soft' ? 'rounded-full' : 'rounded';
                    $formattedRate = '$' . number_format((float) $prenda->tarifa_alquiler_dia, 0, ',', '.');
                    $unidadesDisponibles = $prenda->unidades->where('estado', 'disponible');
                    $primeraUnidad = $unidadesDisponibles->first() ?? $prenda->unidades->first();
                    $tallasLabel = $prenda->unidades->pluck('talla')->unique()->filter()->implode(' · ');
                    $tallasLabel = $tallasLabel !== '' ? 'Talla ' . $tallasLabel : 'A medida';
                    $estadoBadge = $unidadesDisponibles->isEmpty() && $primeraUnidad
                        ? $primeraUnidad->etiquetaEstado()
                        : null;
                    $disponibilidadPrenda = $disponibilidad[$prenda->id] ?? [
                        'unidades' => [],
                        'intervalos' => [],
                        'proxima' => null,
                    ];
                    $unidadIntervalos = fn ($u) => $disponibilidadPrenda['unidades'][$u->id]['intervalos'] ?? [];
                    $unidadProxima = fn ($u) => $disponibilidadPrenda['unidades'][$u->id]['proxima'] ?? null;
                    $unidadesPayload = $prenda->unidades->map(fn ($u) => [
                        'id' => $u->getRouteKey(),
                        'sku' => $u->sku,
                        'talla' => $u->talla,
                        'color' => $u->color ?? 'Estándar',
                        'estado' => $u->estado,
                        'etiqueta' => $u->etiquetaEstado(),
                        'intervalos' => $unidadIntervalos($u),
                        'proxima' => $unidadProxima($u),
                    ])->values();
                    $unidadesCarritoPayload = $unidadesDisponibles->map(fn ($u) => [
                        'id' => $u->getRouteKey(),
                        'sku' => $u->sku,
                        'talla' => $u->talla,
                        'color' => $u->color ?? 'Estándar',
                        'intervalos' => $unidadIntervalos($u),
                        'proxima' => $unidadProxima($u),
                    ])->values();
                    $unavailablePayload = [
                        'garment' => $prenda->nombre,
                        'nextAvailable' => $disponibilidadPrenda['proxima'],
                        'ranges' => collect($disponibilidadPrenda['intervalos'])
                            ->map(fn (array $intervalo) => [
                                'label' => $intervalo['etiqueta'],
                                'tipo' => $intervalo['tipo'],
                            ])
                            ->values()
                            ->all(),
                    ];
                @endphp
                <article
                    class="garment-card group flex flex-col bg-surface-container-lowest {{ $cardClasses }} overflow-hidden transition-all duration-300"
                    data-category="{{ $prenda->categoria?->slug ?? 'todos' }}"
                    data-search="{{ mb_strtolower($prenda->nombre . ' ' . $prenda->composicion_tela . ' ' . $prenda->descripcion . ' ' . ($prenda->categoria?->nombre ?? '')) }}"
                >
                    <div class="catalog-image-shell relative w-full {{ $imageRatio }} overflow-hidden bg-surface-container-low">
                        <div class="catalog-image-skeleton skeleton-block" aria-hidden="true">
                            <span class="catalog-image-fallback">Imagen no disponible</span>
                        </div>
                        <img
                            src="{{ $prenda->imagenUrl() }}"
                            alt="{{ $prenda->nombre }}"
                            referrerpolicy="no-referrer"
                            loading="lazy"
                            decoding="async"
                            class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-[1.02]"
                        />
                        <span class="absolute top-space-md left-space-md bg-surface/90 backdrop-blur-sm px-space-sm py-space-xs rounded text-[11px] font-semibold tracking-[0.1em] text-on-surface uppercase">
                            {{ $tallasLabel }}
                        </span>
                        @if ($estadoBadge)
                            <span class="absolute bottom-space-md left-space-md bg-primary/85 text-on-primary backdrop-blur-sm px-space-sm py-space-xs rounded text-[11px] font-medium tracking-[0.06em] uppercase">
                                {{ $estadoBadge }}
                            </span>
                        @endif
                    </div>

                    <div class="flex flex-col flex-1 justify-between {{ $contentPadding }} gap-space-md">
                        <div class="flex flex-col gap-space-xs">
                            <h2 class="font-serif text-[20px] leading-[28px] font-medium text-on-surface truncate">
                                {{ $prenda->nombre }}
                            </h2>
                            <p class="text-[13px] text-on-surface-variant truncate">
                                {{ $prenda->composicion_tela }}
                            </p>
                        </div>

                        <div class="flex flex-col gap-space-sm pt-space-sm">
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-[16px] font-semibold text-on-surface tabular-nums whitespace-nowrap">
                                    {{ $formattedRate }}
                                    <span class="text-[13px] font-normal text-on-surface-variant">/ día</span>
                                </span>

                                <button
                                    type="button"
                                    class="rent-btn px-space-md py-space-sm {{ $buttonShape }} text-[12px] font-semibold tracking-[0.06em] text-on-surface bg-surface-container-low hover:bg-primary hover:text-on-primary transition-colors cursor-pointer whitespace-nowrap shrink-0"
                                    data-garment="{{ $prenda->nombre }}"
                                    data-fabric="{{ $prenda->composicion_tela }}"
                                    data-rate="{{ $formattedRate }} / día"
                                    data-units='@json($unidadesPayload)'
                                >
                                    Agendar prueba
                                </button>
                            </div>
                            <button
                                type="button"
                                class="cart-add-btn w-full px-space-md py-space-sm {{ $buttonShape }} text-[12px] font-semibold tracking-[0.06em] text-on-primary bg-primary hover:bg-primary-container transition-colors cursor-pointer disabled:opacity-50 disabled:cursor-not-allowed"
                                data-garment="{{ $prenda->nombre }}"
                                data-rate="{{ $formattedRate }} / día"
                                data-units='@json($unidadesCarritoPayload)'
                                data-unavailable='@json($unavailablePayload)'
                            >
                                {{ $unidadesDisponibles->isEmpty() ? 'Consultar disponibilidad' : 'Agregar al carrito' }}
                            </button>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>

        <div class="{{ $prendas->isEmpty() ? '' : 'hidden' }} py-space-xl text-center bg-surface-container-lowest rounded-lg border border-outline-variant/30" id="empty-state">
            <p class="font-serif text-[20px] text-on-surface">No se encontraron piezas</p>
            <p class="text-[13px] text-on-surface-variant mt-space-xs">
                Intente con otro término o seleccione otra categoría.
            </p>
        </div>
    </section>

    @include('partials.rent-modal')
    @include('partials.cart-add-modal')
    @include('partials.garment-unavailable-modal')
</div>
@endsection

@push('scripts')
<script>
    (function () {
        const tabs = document.querySelectorAll('.category-tab');
        const cards = document.querySelectorAll('.garment-card');
        const searchInput = document.getElementById('catalog-search');
        const resultsCount = document.getElementById('results-count');
        const emptyState = document.getElementById('empty-state');

        const modal = document.getElementById('rent-modal');
        const modalUnidadSelect = document.getElementById('modal-unidad-id');
        const modalName = document.getElementById('modal-garment-name');
        const modalFabric = document.getElementById('modal-garment-fabric');
        const modalRate = document.getElementById('modal-garment-rate');
        const closeModalBtn = document.getElementById('close-modal');
        const cancelModalBtn = document.getElementById('cancel-modal');
        const rentForm = modal.querySelector('form');

        const cartModal = document.getElementById('cart-add-modal');
        const cartForm = cartModal.querySelector('form');
        const cartUnitSelect = document.getElementById('cart-unidad-prenda-id');
        const cartGarmentName = document.getElementById('cart-garment-name');
        const cartGarmentRate = document.getElementById('cart-garment-rate');
        const cartStartDate = document.getElementById('cart-fecha-inicio');
        const cartEndDate = document.getElementById('cart-fecha-fin');

        const unavailableModal = document.getElementById('garment-unavailable-modal');
        const unavailableName = document.getElementById('unavailable-garment');
        const unavailableAttempt = document.getElementById('unavailable-attempt');
        const unavailableRangesWrap = document.getElementById('unavailable-ranges-wrap');
        const unavailableRanges = document.getElementById('unavailable-ranges');
        const unavailableNextWrap = document.getElementById('unavailable-next-wrap');
        const unavailableNext = document.getElementById('unavailable-next');
        const unavailableAccept = document.getElementById('unavailable-accept');
        const unavailableOther = document.getElementById('unavailable-other');
        const closeUnavailableBtn = document.getElementById('close-unavailable-modal');

        let activeCategory = @json($categoriaActiva ?? 'todos');
        let modalUnits = [];
        let cartUnits = [];
        let unavailableTrigger = null;

        function formatIsoDate(iso) {
            if (!iso || !/^\d{4}-\d{2}-\d{2}$/.test(iso)) return '';
            const [year, month, day] = iso.split('-');
            return `${day}/${month}/${year}`;
        }

        function addDaysIso(iso, days) {
            const date = new Date(`${iso}T00:00:00`);
            date.setDate(date.getDate() + Number(days));
            const year = date.getFullYear();
            const month = String(date.getMonth() + 1).padStart(2, '0');
            const day = String(date.getDate()).padStart(2, '0');
            return `${year}-${month}-${day}`;
        }

        function releaseBodyScroll() {
            const anyOpen = [modal, cartModal, unavailableModal].some(
                (element) => element && !element.classList.contains('hidden')
            );

            if (!anyOpen) {
                document.body.classList.remove('overflow-hidden');
            }
        }

        function filterCatalog() {
            const query = (searchInput.value || '').trim().toLowerCase();
            let visibleCount = 0;

            cards.forEach((card) => {
                const category = card.getAttribute('data-category');
                const searchable = (card.getAttribute('data-search') || '').toLowerCase();
                const matchesCategory = activeCategory === 'todos' || category === activeCategory;
                const matchesSearch = !query || searchable.includes(query);

                if (matchesCategory && matchesSearch) {
                    card.classList.remove('hidden');
                    visibleCount++;
                } else {
                    card.classList.add('hidden');
                }
            });

            resultsCount.textContent = visibleCount === 1
                ? '1 pieza disponible'
                : visibleCount + ' piezas disponibles';

            emptyState.classList.toggle('hidden', visibleCount > 0);
        }

        tabs.forEach((tab) => {
            tab.addEventListener('click', () => {
                activeCategory = tab.getAttribute('data-category');
                if (activeCategory === 'todos') {
                    searchInput.value = '';
                }
                tabs.forEach((t) => {
                    const label = t.querySelector('span:first-child');
                    const underline = t.querySelector('.tab-underline');
                    const active = t === tab;
                    label.classList.toggle('text-on-surface', active);
                    label.classList.toggle('text-on-surface-variant', !active);
                    underline.classList.toggle('w-full', active);
                    underline.classList.toggle('w-0', !active);
                });
                filterCatalog();
            });
        });

        searchInput.addEventListener('input', filterCatalog);
        filterCatalog();

        function closeModal() {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
            releaseBodyScroll();
        }

        function closeCartModal() {
            cartModal.classList.add('hidden');
            cartModal.classList.remove('flex');
            releaseBodyScroll();
        }

        function closeUnavailableModal() {
            unavailableModal.classList.add('hidden');
            unavailableModal.classList.remove('flex');
            releaseBodyScroll();

            if (unavailableTrigger?.isConnected) {
                unavailableTrigger.focus();
            }
        }

        function openUnavailableModal(data, trigger) {
            const payload = data || {};
            const ranges = payload.ranges || [];

            unavailableTrigger = trigger || document.activeElement;
            unavailableName.textContent = payload.garment || 'Prenda seleccionada';

            if (payload.attemptStart && payload.attemptEnd) {
                unavailableAttempt.textContent = `Solicitaste la prenda del ${formatIsoDate(payload.attemptStart)} al ${formatIsoDate(payload.attemptEnd)}.`;
                unavailableAttempt.classList.remove('hidden');
            } else {
                unavailableAttempt.textContent = '';
                unavailableAttempt.classList.add('hidden');
            }

            let nextAvailable = payload.nextAvailable;

            if (payload.attemptStart && payload.attemptEnd) {
                nextAvailable = nextFreeAfter(ranges, payload.attemptStart, payload.attemptEnd) || nextAvailable;
            }

            unavailableRanges.innerHTML = '';

            if (ranges.length > 0) {
                ranges.forEach((range) => {
                    const item = document.createElement('li');
                    item.className = 'flex items-center justify-between gap-3';

                    const label = document.createElement('span');
                    label.textContent = range.label || range.etiqueta || '';

                    const badge = document.createElement('span');
                    badge.className = 'rounded-full bg-surface-container-lowest px-2 py-0.5 text-[10px] font-semibold uppercase tracking-[0.08em] text-secondary';
                    badge.textContent = range.tipo || 'Reserva';

                    item.append(label, badge);
                    unavailableRanges.appendChild(item);
                });

                unavailableRangesWrap.classList.remove('hidden');
                unavailableRangesWrap.classList.add('flex');
            } else {
                unavailableRangesWrap.classList.add('hidden');
                unavailableRangesWrap.classList.remove('flex');
            }

            if (nextAvailable) {
                unavailableNext.textContent = `el ${formatIsoDate(nextAvailable)}`;
                unavailableNextWrap.classList.remove('hidden');
                unavailableNextWrap.classList.add('flex');
            } else {
                unavailableNext.textContent = '';
                unavailableNextWrap.classList.add('hidden');
                unavailableNextWrap.classList.remove('flex');
            }

            closeModal();
            closeCartModal();

            unavailableModal.classList.remove('hidden');
            unavailableModal.classList.add('flex');
            document.body.classList.add('overflow-hidden');
            unavailableAccept.focus();
        }

        function unitConflict(unit, start, end) {
            const bufferDays = Number(cartForm.getAttribute('data-buffer-days') || 2);
            const blockedUntil = addDaysIso(end, bufferDays);

            return (unit.intervalos || []).find(
                (interval) => interval.inicio <= blockedUntil && interval.bloqueado_hasta >= start
            );
        }

        function nextFreeAfter(ranges, start, end) {
            const bufferDays = Number(cartForm.getAttribute('data-buffer-days') || 2);
            const blockedUntil = addDaysIso(end, bufferDays);
            const conflicts = ranges
                .filter((range) => range.inicio && range.bloqueado_hasta && range.inicio <= blockedUntil && range.bloqueado_hasta >= start)
                .sort((a, b) => a.inicio.localeCompare(b.inicio));

            if (conflicts.length === 0) {
                return null;
            }

            let cursor = addDaysIso(conflicts[0].bloqueado_hasta, 1);

            conflicts.slice(1).forEach((range) => {
                if (range.inicio <= cursor) {
                    const freeDate = addDaysIso(range.bloqueado_hasta, 1);
                    if (freeDate > cursor) {
                        cursor = freeDate;
                    }
                }
            });

            return cursor;
        }

        document.querySelectorAll('.rent-btn').forEach((btn) => {
            btn.addEventListener('click', () => {
                modalName.textContent = btn.getAttribute('data-garment');
                modalFabric.textContent = btn.getAttribute('data-fabric');
                modalRate.textContent = btn.getAttribute('data-rate');

                modalUnits = JSON.parse(btn.getAttribute('data-units') || '[]');
                modalUnidadSelect.innerHTML = '';

                if (modalUnits.length === 0) {
                    const fallbackOpt = document.createElement('option');
                    fallbackOpt.value = '';
                    fallbackOpt.textContent = 'Asesoría de estilismo (sin unidad asignada)';
                    modalUnidadSelect.appendChild(fallbackOpt);
                } else {
                    let selectedFirstAvailable = false;
                    modalUnits.forEach((unit) => {
                        const opt = document.createElement('option');
                        opt.value = unit.id;
                        opt.textContent = `${unit.sku} · Talla ${unit.talla} · ${unit.color} (${unit.etiqueta})`;
                        if (!selectedFirstAvailable && unit.estado === 'disponible') {
                            opt.selected = true;
                            selectedFirstAvailable = true;
                        }
                        modalUnidadSelect.appendChild(opt);
                    });
                }

                modal.classList.remove('hidden');
                modal.classList.add('flex');
                document.body.classList.add('overflow-hidden');
            });
        });

        document.querySelectorAll('.cart-add-btn').forEach((btn) => {
            btn.addEventListener('click', () => {
                cartUnits = JSON.parse(btn.getAttribute('data-units') || '[]');

                if (cartUnits.length === 0) {
                    openUnavailableModal(
                        JSON.parse(btn.getAttribute('data-unavailable') || '{}'),
                        btn
                    );

                    return;
                }

                cartGarmentName.textContent = btn.getAttribute('data-garment');
                cartGarmentRate.textContent = btn.getAttribute('data-rate');
                cartUnitSelect.innerHTML = '';

                cartUnits.forEach((unit) => {
                    const option = document.createElement('option');
                    option.value = unit.id;
                    option.textContent = `${unit.sku} · Talla ${unit.talla} · ${unit.color}`;
                    cartUnitSelect.appendChild(option);
                });

                cartStartDate.value = '';
                cartEndDate.value = '';
                cartModal.classList.remove('hidden');
                cartModal.classList.add('flex');
                document.body.classList.add('overflow-hidden');
            });
        });

        rentForm.addEventListener('submit', (event) => {
            const unit = modalUnits.find((candidate) => candidate.id === modalUnidadSelect.value);

            if (!unit || unit.estado === 'disponible') {
                return;
            }

            event.preventDefault();
            openUnavailableModal({
                garment: modalName.textContent,
                ranges: unit.intervalos || [],
                nextAvailable: unit.proxima,
            }, modalUnidadSelect);
        });

        cartForm.addEventListener('submit', (event) => {
            if (!cartStartDate.value || !cartEndDate.value) {
                return;
            }

            const unit = cartUnits.find((candidate) => candidate.id === cartUnitSelect.value);

            if (!unit || !unitConflict(unit, cartStartDate.value, cartEndDate.value)) {
                return;
            }

            event.preventDefault();
            openUnavailableModal({
                garment: cartGarmentName.textContent,
                attemptStart: cartStartDate.value,
                attemptEnd: cartEndDate.value,
                ranges: unit.intervalos || [],
                nextAvailable: unit.proxima,
            }, cartUnitSelect);
        });

        closeModalBtn.addEventListener('click', closeModal);
        cancelModalBtn.addEventListener('click', closeModal);
        document.getElementById('close-cart-modal').addEventListener('click', closeCartModal);
        document.getElementById('cancel-cart-modal').addEventListener('click', closeCartModal);
        closeUnavailableBtn.addEventListener('click', closeUnavailableModal);
        unavailableAccept.addEventListener('click', closeUnavailableModal);
        unavailableOther.addEventListener('click', () => {
            closeUnavailableModal();
            document.getElementById('catalog-grid')?.scrollIntoView({ behavior: 'smooth', block: 'start' });
        });

        cartModal.addEventListener('click', (event) => {
            if (event.target === cartModal) closeCartModal();
        });
        modal.addEventListener('click', (event) => {
            if (event.target === modal) closeModal();
        });
        unavailableModal.addEventListener('click', (event) => {
            if (event.target === unavailableModal) closeUnavailableModal();
        });

        document.addEventListener('keydown', (event) => {
            if (event.key !== 'Escape') {
                return;
            }

            if (!unavailableModal.classList.contains('hidden')) {
                event.preventDefault();
                closeUnavailableModal();
            } else if (!cartModal.classList.contains('hidden')) {
                closeCartModal();
            } else if (!modal.classList.contains('hidden')) {
                closeModal();
            }
        });

        cartStartDate.addEventListener('change', () => {
            if (cartStartDate.value) {
                cartEndDate.min = addDaysIso(cartStartDate.value, 1);
                if (!cartEndDate.value || cartEndDate.value < cartEndDate.min) {
                    cartEndDate.value = cartEndDate.min;
                }
            }
        });

        const attemptedUnavailable = @json($intentoNoDisponible ?? null);

        if (attemptedUnavailable) {
            openUnavailableModal(attemptedUnavailable);
        }
    })();
</script>
@endpush
