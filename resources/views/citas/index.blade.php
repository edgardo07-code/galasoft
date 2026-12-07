@extends('layouts.app')

@section('title', 'GalaSoft — Citas y Pruebas')

@section('content')
<div class="flex flex-col w-full">
    <section class="w-full pt-space-md pb-space-lg">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-space-lg">
            <div class="flex flex-col gap-space-xs max-w-xl">
                <span class="text-[11px] font-semibold uppercase text-secondary tracking-[0.12em]">
                    Agenda Privada de Salón
                </span>
                <h1 class="font-serif text-[28px] md:text-[32px] leading-[1.25] font-semibold tracking-[-0.01em] text-on-surface">
                    Citas y Pruebas en Atelier
                </h1>
            </div>

            <div class="flex flex-wrap items-center gap-3">
                <button
                    type="button"
                    id="open-cita-modal"
                    class="h-11 px-5 rounded bg-primary text-on-primary text-xs font-semibold tracking-[0.06em] hover:bg-primary-container transition-colors inline-flex items-center justify-center whitespace-nowrap cursor-pointer"
                >
                    + Agendar Cita
                </button>
                <a
                    href="{{ route('catalogo.index') }}"
                    class="h-11 px-5 rounded bg-surface-container-low text-on-surface text-xs font-semibold tracking-[0.06em] hover:bg-surface-container transition-colors inline-flex items-center justify-center whitespace-nowrap"
                >
                    Explorar Catálogo
                </a>
            </div>
        </div>

        <div class="mt-8 grid grid-cols-2 lg:grid-cols-4 gap-4 border-y border-outline-variant/40 py-6">
            <div>
                <span class="text-[11px] font-semibold uppercase tracking-[0.1em] text-outline block">Citas Activas</span>
                <span class="font-serif text-3xl text-on-surface tabular-nums mt-1 block">{{ $metricas['activas'] ?? 0 }}</span>
            </div>
            <div>
                <span class="text-[11px] font-semibold uppercase tracking-[0.1em] text-outline block">Pruebas Asistidas</span>
                <span class="font-serif text-3xl text-on-surface tabular-nums mt-1 block">{{ $metricas['asistidas'] ?? 0 }}</span>
            </div>
            <div>
                <span class="text-[11px] font-semibold uppercase tracking-[0.1em] text-outline block">Citas Canceladas</span>
                <span class="font-serif text-3xl text-on-surface tabular-nums mt-1 block">{{ $metricas['canceladas'] ?? 0 }}</span>
            </div>
            <div>
                <span class="text-[11px] font-semibold uppercase tracking-[0.1em] text-outline block">Ingresos Proyectados</span>
                <span class="font-serif text-3xl text-on-surface tabular-nums mt-1 block">
                    ${{ number_format((float) ($metricas['ingresos_proyectados'] ?? 0), 0, ',', '.') }}
                </span>
            </div>
        </div>
    </section>

    <section class="w-full pb-space-xl flex flex-col gap-4">
        @forelse ($citas as $cita)
            <article class="bg-surface-container-lowest rounded-lg p-6 shadow-sm border border-outline-variant/25 flex flex-col lg:flex-row lg:items-center justify-between gap-5">
                <div class="flex flex-col gap-1.5">
                    <div class="flex flex-wrap items-center gap-2 text-[11px] font-semibold uppercase tracking-[0.08em] text-secondary">
                        <span>{{ $cita->tipo_servicio }}</span>
                        @if ($cita->unidadPrenda)
                            <span aria-hidden="true">·</span>
                            <span>{{ $cita->unidadPrenda->sku }}</span>
                            <span aria-hidden="true">·</span>
                            <span>Talla {{ $cita->unidadPrenda->talla }}</span>
                        @endif
                        @if ($cita->reserva)
                            <span aria-hidden="true">·</span>
                            <span>{{ $cita->reserva->codigo_reserva }}</span>
                        @endif
                    </div>

                    <div class="flex flex-wrap items-baseline gap-x-3 gap-y-1">
                        <h2 class="font-serif text-xl font-medium text-on-surface">{{ $cita->nombre_contacto }}</h2>
                        <span class="text-[13px] text-on-surface-variant">{{ $cita->telefono_contacto }}</span>
                    </div>

                    @if ($cita->unidadPrenda?->prenda)
                        <p class="text-[13px] text-on-surface">
                            Pieza: <strong class="font-semibold">{{ $cita->unidadPrenda->prenda->nombre }}</strong>
                            <span class="text-on-surface-variant tabular-nums">
                                ({{ $cita->unidadPrenda->color ?? 'Estándar' }} · ${{ number_format((float) $cita->unidadPrenda->prenda->tarifa_alquiler_dia, 0, ',', '.') }} / día)
                            </span>
                        </p>
                    @else
                        <p class="text-[13px] text-on-surface-variant">
                            Asesoría personalizada en salón (sin pieza específica asignada)
                        </p>
                    @endif

                    @if ($cita->notas_modista)
                        <p class="text-[12px] text-on-surface-variant italic">
                            Notas: {{ $cita->notas_modista }}
                        </p>
                    @endif
                </div>

                <div class="flex flex-wrap items-center gap-3">
                    <span class="text-xs font-medium bg-surface-container-low px-3.5 py-2 rounded tabular-nums">
                        {{ $cita->fecha_cita->format('d/m/Y') }} · {{ \Illuminate\Support\Str::substr((string) $cita->hora_cita, 0, 5) }} hrs
                    </span>

                    <form action="{{ route('citas.update', ['cita' => $cita]) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <select
                            name="estado"
                            aria-label="Estado de la cita de {{ $cita->nombre_contacto }}"
                            onchange="this.form.submit()"
                            class="px-3 py-2 rounded bg-surface-container-high text-xs font-semibold text-on-surface cursor-pointer focus:outline-none"
                        >
                            @foreach (\App\Models\Cita::ESTADOS as $valor => $etiqueta)
                                <option value="{{ $valor }}" @selected($cita->estado === $valor)>
                                    {{ $etiqueta }}
                                </option>
                            @endforeach
                        </select>
                    </form>

                    <form action="{{ route('citas.destroy', ['cita' => $cita]) }}" method="POST" onsubmit="return confirm('¿Confirma que desea eliminar esta cita?');">
                        @csrf
                        @method('DELETE')
                        <button
                            type="submit"
                            class="px-3 py-2 rounded text-xs font-semibold text-error hover:bg-error-container/40 transition-colors cursor-pointer"
                        >
                            Eliminar
                        </button>
                    </form>
                </div>
            </article>
        @empty
            <div class="py-16 text-center bg-surface-container-lowest rounded-lg border border-outline-variant/30">
                <p class="font-serif text-xl text-on-surface">Sin citas registradas</p>
                <p class="text-[13px] text-on-surface-variant mt-1">
                    Seleccione una pieza del catálogo o agende una cita para comenzar.
                </p>
            </div>
        @endforelse
    </section>
</div>

{{-- Modal para agendar cita directamente desde la agenda --}}
<div class="hidden fixed inset-0 z-50 bg-primary/35 backdrop-blur-sm items-start sm:items-center justify-center overflow-y-auto p-space-sm sm:p-space-md" id="cita-modal" role="dialog" aria-modal="true" aria-labelledby="cita-modal-title">
    <div class="modal-panel bg-surface-container-lowest rounded-lg shadow-xl max-w-lg w-full p-4 sm:p-space-xl flex flex-col gap-space-lg">
        <div class="flex items-start justify-between gap-space-md">
            <div>
                <span class="text-[11px] font-semibold uppercase tracking-[0.1em] text-secondary">
                    Agenda de Atelier
                </span>
                <h3 id="cita-modal-title" class="font-serif text-[24px] leading-8 font-medium text-on-surface mt-space-xs">
                    Nueva Cita de Prueba
                </h3>
            </div>
            <button type="button" id="close-cita-modal" aria-label="Cerrar" class="text-on-surface-variant hover:text-on-surface cursor-pointer">
                <span class="material-symbols-outlined text-[20px]">close</span>
            </button>
        </div>

        <form action="{{ route('citas.store') }}" method="POST" class="flex flex-col gap-space-md">
            @csrf

            <div class="flex flex-col gap-1.5">
                <label for="cita_unidad_prenda_id" class="text-[11px] font-semibold uppercase tracking-[0.08em] text-on-surface-variant">
                    Prenda disponible (opcional)
                </label>
                <select
                    id="cita_unidad_prenda_id"
                    name="unidad_prenda_id"
                    class="w-full h-11 px-space-md rounded bg-surface-container-low text-[13px] text-on-surface focus:outline-none focus:ring-1 focus:ring-secondary"
                >
                    <option value="">Asesoría general sin prenda asignada</option>
                    @foreach ($unidades as $unidad)
                        <option value="{{ $unidad->getRouteKey() }}">
                            {{ $unidad->prenda->nombre }} — {{ $unidad->sku }} (Talla {{ $unidad->talla }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-space-md">
                <div class="flex flex-col gap-1.5">
                    <label for="cita_nombre_contacto" class="text-[11px] font-semibold uppercase tracking-[0.08em] text-on-surface-variant">
                        Nombre del cliente
                    </label>
                    <input
                        id="cita_nombre_contacto"
                        name="nombre_contacto"
                        type="text"
                        required
                        maxlength="150"
                        placeholder="Ej. Valeria Mendoza"
                        class="w-full h-11 px-space-md rounded bg-surface-container-low text-[13px] text-on-surface focus:outline-none focus:ring-1 focus:ring-secondary"
                    />
                </div>

                <div class="flex flex-col gap-1.5">
                    <label for="cita_telefono_contacto" class="text-[11px] font-semibold uppercase tracking-[0.08em] text-on-surface-variant">
                        Teléfono
                    </label>
                    <input
                        id="cita_telefono_contacto"
                        name="telefono_contacto"
                        type="text"
                        required
                        maxlength="25"
                        placeholder="+57 310 555 6789"
                        class="w-full h-11 px-space-md rounded bg-surface-container-low text-[13px] text-on-surface focus:outline-none focus:ring-1 focus:ring-secondary"
                    />
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-space-md">
                <div class="flex flex-col gap-1.5">
                    <label for="cita_fecha" class="text-[11px] font-semibold uppercase tracking-[0.08em] text-on-surface-variant">
                        Fecha
                    </label>
                    <input
                        id="cita_fecha"
                        name="fecha_cita"
                        type="date"
                        required
                        min="{{ now()->toDateString() }}"
                        value="{{ now()->addDay()->toDateString() }}"
                        class="w-full h-11 px-space-md rounded bg-surface-container-low text-[13px] text-on-surface focus:outline-none focus:ring-1 focus:ring-secondary"
                    />
                </div>

                <div class="flex flex-col gap-1.5">
                    <label for="cita_hora" class="text-[11px] font-semibold uppercase tracking-[0.08em] text-on-surface-variant">
                        Hora
                    </label>
                    <select
                        id="cita_hora"
                        name="hora_cita"
                        required
                        class="w-full h-11 px-space-md rounded bg-surface-container-low text-[13px] text-on-surface focus:outline-none focus:ring-1 focus:ring-secondary"
                    >
                        @foreach (\App\Models\Cita::TURNOS as $slot)
                            <option value="{{ $slot }}">{{ $slot }} hrs</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="flex flex-col gap-1.5">
                <label for="cita_servicio" class="text-[11px] font-semibold uppercase tracking-[0.08em] text-on-surface-variant">
                    Tipo de servicio
                </label>
                <select
                    id="cita_servicio"
                    name="tipo_servicio"
                    class="w-full h-11 px-space-md rounded bg-surface-container-low text-[13px] text-on-surface focus:outline-none focus:ring-1 focus:ring-secondary"
                >
                    <option value="Prueba y entalle presencial">Prueba y entalle presencial</option>
                    <option value="Asesoría de estilismo y colección">Asesoría de estilismo y colección</option>
                    <option value="Entalle final pre-entrega">Entalle final pre-entrega</option>
                </select>
            </div>

            <div class="flex flex-col gap-1.5">
                <label for="cita_notas" class="text-[11px] font-semibold uppercase tracking-[0.08em] text-on-surface-variant">
                    Notas para modista (opcional)
                </label>
                <textarea
                    id="cita_notas"
                    name="notas_modista"
                    rows="2"
                    placeholder="Observaciones de ajuste o medidas..."
                    class="w-full px-space-md py-2.5 rounded bg-surface-container-low text-[13px] text-on-surface focus:outline-none focus:ring-1 focus:ring-secondary"
                ></textarea>
            </div>

            <div class="flex flex-col-reverse sm:flex-row sm:items-center sm:justify-end gap-2 sm:gap-space-md pt-space-sm">
                <button
                    type="button"
                    id="cancel-cita-modal"
                    class="px-space-md py-space-sm text-[12px] font-semibold text-on-surface-variant hover:text-on-surface cursor-pointer"
                >
                    Cancelar
                </button>
                <button
                    type="submit"
                    class="px-space-lg py-space-sm rounded bg-primary text-on-primary text-[12px] font-semibold tracking-[0.06em] hover:bg-primary-container transition-colors cursor-pointer"
                >
                    Confirmar Cita
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    (function () {
        const openBtn = document.getElementById('open-cita-modal');
        const modal = document.getElementById('cita-modal');
        const closeBtn = document.getElementById('close-cita-modal');
        const cancelBtn = document.getElementById('cancel-cita-modal');

        if (!openBtn || !modal) return;

        function close() {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
            document.body.classList.remove('overflow-hidden');
        }

        openBtn.addEventListener('click', () => {
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            document.body.classList.add('overflow-hidden');
        });
        closeBtn.addEventListener('click', close);
        cancelBtn.addEventListener('click', close);
        modal.addEventListener('click', (e) => {
            if (e.target === modal) close();
        });
    })();
</script>
@endpush
