@extends('layouts.app')

@section('title', 'GalaSoft — Ajustes del Atelier')

@section('content')
<div class="flex flex-col w-full max-w-4xl">
    <section class="w-full pt-space-md pb-space-lg">
        <span class="text-[11px] font-semibold uppercase text-secondary tracking-[0.12em]">
            Preferencias de Salón
        </span>
        <h1 class="font-serif text-[28px] md:text-[32px] leading-[1.25] font-semibold tracking-[-0.01em] text-on-surface mt-1">
            Ajustes del Atelier
        </h1>
    </section>

    <form action="{{ route('ajustes.update') }}" method="POST" class="flex flex-col gap-space-lg pb-space-xl">
        @csrf
        @method('PUT')

        <section class="bg-surface-container-lowest rounded-lg p-6 md:p-8 shadow-sm border border-outline-variant/25 flex flex-col gap-5">
            <h2 class="font-serif text-xl font-medium text-on-surface pb-3 border-b border-outline-variant/35">
                Identidad y Sede
            </h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div class="flex flex-col gap-1.5">
                    <label for="nombre_comercial" class="text-[11px] font-semibold uppercase tracking-[0.08em] text-on-surface-variant">
                        Nombre comercial
                    </label>
                    <input
                        id="nombre_comercial"
                        name="nombre_comercial"
                        type="text"
                        required
                        value="{{ old('nombre_comercial', $ajustes->nombre_comercial) }}"
                        class="h-11 px-3.5 rounded bg-surface-container-low text-[13px] text-on-surface focus:outline-none focus:ring-1 focus:ring-secondary"
                    />
                </div>

                <div class="flex flex-col gap-1.5">
                    <label for="estilista_principal" class="text-[11px] font-semibold uppercase tracking-[0.08em] text-on-surface-variant">
                        Estilista principal
                    </label>
                    <input
                        id="estilista_principal"
                        name="estilista_principal"
                        type="text"
                        required
                        value="{{ old('estilista_principal', $ajustes->estilista_principal) }}"
                        class="h-11 px-3.5 rounded bg-surface-container-low text-[13px] text-on-surface focus:outline-none focus:ring-1 focus:ring-secondary"
                    />
                </div>

                <div class="flex flex-col gap-1.5 md:col-span-2">
                    <label for="direccion_salon" class="text-[11px] font-semibold uppercase tracking-[0.08em] text-on-surface-variant">
                        Dirección del salón
                    </label>
                    <input
                        id="direccion_salon"
                        name="direccion_salon"
                        type="text"
                        required
                        value="{{ old('direccion_salon', $ajustes->direccion_salon) }}"
                        class="h-11 px-3.5 rounded bg-surface-container-low text-[13px] text-on-surface focus:outline-none focus:ring-1 focus:ring-secondary"
                    />
                </div>

                <div class="flex flex-col gap-1.5">
                    <label for="telefono_conserjeria" class="text-[11px] font-semibold uppercase tracking-[0.08em] text-on-surface-variant">
                        Teléfono de conserjería
                    </label>
                    <input
                        id="telefono_conserjeria"
                        name="telefono_conserjeria"
                        type="text"
                        required
                        value="{{ old('telefono_conserjeria', $ajustes->telefono_conserjeria) }}"
                        class="h-11 px-3.5 rounded bg-surface-container-low text-[13px] text-on-surface focus:outline-none focus:ring-1 focus:ring-secondary"
                    />
                </div>

                <div class="flex flex-col gap-1.5">
                    <label for="horario_atencion" class="text-[11px] font-semibold uppercase tracking-[0.08em] text-on-surface-variant">
                        Horario de atención
                    </label>
                    <input
                        id="horario_atencion"
                        name="horario_atencion"
                        type="text"
                        required
                        value="{{ old('horario_atencion', $ajustes->horario_atencion) }}"
                        class="h-11 px-3.5 rounded bg-surface-container-low text-[13px] text-on-surface focus:outline-none focus:ring-1 focus:ring-secondary"
                    />
                </div>
            </div>
        </section>

        <section class="bg-surface-container-lowest rounded-lg p-6 md:p-8 shadow-sm border border-outline-variant/25 flex flex-col gap-5">
            <h2 class="font-serif text-xl font-medium text-on-surface pb-3 border-b border-outline-variant/35">
                Reglas de Alquiler
            </h2>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
                <div class="flex flex-col gap-1.5">
                    <label for="porcentaje_anticipo" class="text-[11px] font-semibold uppercase tracking-[0.08em] text-on-surface-variant">
                        Anticipo (%)
                    </label>
                    <input
                        id="porcentaje_anticipo"
                        name="porcentaje_anticipo"
                        type="number"
                        required
                        min="10"
                        max="100"
                        value="{{ old('porcentaje_anticipo', $ajustes->porcentaje_anticipo) }}"
                        class="h-11 px-3.5 rounded bg-surface-container-low text-[13px] text-on-surface tabular-nums focus:outline-none focus:ring-1 focus:ring-secondary"
                    />
                </div>

                <div class="flex flex-col gap-1.5">
                    <label for="dias_alquiler_sugeridos" class="text-[11px] font-semibold uppercase tracking-[0.08em] text-on-surface-variant">
                        Días sugeridos
                    </label>
                    <input
                        id="dias_alquiler_sugeridos"
                        name="dias_alquiler_sugeridos"
                        type="number"
                        required
                        min="1"
                        max="14"
                        value="{{ old('dias_alquiler_sugeridos', $ajustes->dias_alquiler_sugeridos) }}"
                        class="h-11 px-3.5 rounded bg-surface-container-low text-[13px] text-on-surface tabular-nums focus:outline-none focus:ring-1 focus:ring-secondary"
                    />
                </div>

                <div class="flex flex-col gap-1.5">
                    <label for="duracion_cita_minutos" class="text-[11px] font-semibold uppercase tracking-[0.08em] text-on-surface-variant">
                        Duración cita (min)
                    </label>
                    <input
                        id="duracion_cita_minutos"
                        name="duracion_cita_minutos"
                        type="number"
                        required
                        min="15"
                        max="180"
                        value="{{ old('duracion_cita_minutos', $ajustes->duracion_cita_minutos) }}"
                        class="h-11 px-3.5 rounded bg-surface-container-low text-[13px] text-on-surface tabular-nums focus:outline-none focus:ring-1 focus:ring-secondary"
                    />
                </div>
            </div>
        </section>

        <div class="flex justify-end">
            <button
                type="submit"
                class="px-6 py-2.5 rounded bg-primary text-on-primary text-xs font-semibold tracking-[0.06em] hover:bg-primary-container transition-colors cursor-pointer"
            >
                Guardar Ajustes
            </button>
        </div>
    </form>
</div>
@endsection
