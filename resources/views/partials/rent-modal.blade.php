<div class="hidden fixed inset-0 z-50 bg-primary/35 backdrop-blur-sm items-start sm:items-center justify-center overflow-y-auto p-space-sm sm:p-space-md" id="rent-modal" role="dialog" aria-modal="true" aria-labelledby="modal-garment-name">
    <div class="modal-panel bg-surface-container-lowest rounded-lg shadow-xl max-w-lg w-full p-4 sm:p-space-xl flex flex-col gap-space-lg">
        <div class="flex items-start justify-between gap-space-md">
            <div>
                <span class="text-[11px] font-semibold uppercase tracking-[0.1em] text-secondary">
                    Solicitud de Prueba y Alquiler
                </span>
                <h3 class="font-serif text-[24px] leading-8 font-medium text-on-surface mt-space-xs" id="modal-garment-name">
                    Pieza de Colección
                </h3>
                <p class="text-[12px] text-on-surface-variant mt-0.5" id="modal-garment-fabric"></p>
            </div>
            <button type="button" id="close-modal" aria-label="Cerrar" class="text-on-surface-variant hover:text-on-surface cursor-pointer">
                <span class="material-symbols-outlined text-[20px]">close</span>
            </button>
        </div>

        <div class="flex items-center justify-between bg-surface-container-low px-space-md py-space-sm rounded">
            <span class="text-[13px] text-on-surface-variant">Tarifa diaria</span>
            <span class="text-[16px] font-semibold text-on-surface tabular-nums" id="modal-garment-rate">
                $180.000 / día
            </span>
        </div>

        <form action="{{ route('citas.store') }}" method="POST" class="flex flex-col gap-space-md">
            @csrf

            <div class="flex flex-col gap-1.5">
                <label for="modal-unidad-id" class="text-[11px] font-semibold uppercase tracking-[0.08em] text-on-surface-variant">
                    Unidad y talla
                </label>
                <select
                    id="modal-unidad-id"
                    name="unidad_prenda_id"
                    class="w-full h-11 px-space-md rounded bg-surface-container-low text-[13px] text-on-surface focus:outline-none focus:ring-1 focus:ring-secondary"
                >
                    <option value="">Asesoría general en atelier</option>
                </select>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-space-md">
                <div class="flex flex-col gap-1.5">
                    <label for="nombre_contacto" class="text-[11px] font-semibold uppercase tracking-[0.08em] text-on-surface-variant">
                        Nombre del cliente
                    </label>
                    <input
                        id="nombre_contacto"
                        name="nombre_contacto"
                        type="text"
                        required
                        maxlength="150"
                        value="{{ old('nombre_contacto') }}"
                        placeholder="Ej. Carolina Restrepo"
                        class="w-full h-11 px-space-md rounded bg-surface-container-low text-[13px] text-on-surface focus:outline-none focus:ring-1 focus:ring-secondary"
                    />
                </div>

                <div class="flex flex-col gap-1.5">
                    <label for="telefono_contacto" class="text-[11px] font-semibold uppercase tracking-[0.08em] text-on-surface-variant">
                        Teléfono de contacto
                    </label>
                    <input
                        id="telefono_contacto"
                        name="telefono_contacto"
                        type="text"
                        required
                        maxlength="25"
                        value="{{ old('telefono_contacto') }}"
                        placeholder="+57 310 000 0000"
                        class="w-full h-11 px-space-md rounded bg-surface-container-low text-[13px] text-on-surface focus:outline-none focus:ring-1 focus:ring-secondary"
                    />
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-space-md">
                <div class="flex flex-col gap-1.5">
                    <label for="fecha_cita" class="text-[11px] font-semibold uppercase tracking-[0.08em] text-on-surface-variant">
                        Fecha de prueba en atelier
                    </label>
                    <input
                        id="fecha_cita"
                        name="fecha_cita"
                        type="date"
                        required
                        min="{{ now()->toDateString() }}"
                        value="{{ old('fecha_cita', now()->addDay()->toDateString()) }}"
                        class="w-full h-11 px-space-md rounded bg-surface-container-low text-[13px] text-on-surface focus:outline-none focus:ring-1 focus:ring-secondary"
                    />
                </div>

                <div class="flex flex-col gap-1.5">
                    <label for="hora_cita" class="text-[11px] font-semibold uppercase tracking-[0.08em] text-on-surface-variant">
                        Hora de la cita
                    </label>
                    <select
                        id="hora_cita"
                        name="hora_cita"
                        required
                        class="w-full h-11 px-space-md rounded bg-surface-container-low text-[13px] text-on-surface focus:outline-none focus:ring-1 focus:ring-secondary"
                    >
                        @foreach (\App\Models\Cita::TURNOS as $slot)
                            <option value="{{ $slot }}" @selected(old('hora_cita', '11:00') === $slot)>
                                {{ $slot }} hrs
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="flex flex-col gap-1.5">
                <label for="tipo_servicio" class="text-[11px] font-semibold uppercase tracking-[0.08em] text-on-surface-variant">
                    Tipo de servicio
                </label>
                <select
                    id="tipo_servicio"
                    name="tipo_servicio"
                    class="w-full h-11 px-space-md rounded bg-surface-container-low text-[13px] text-on-surface focus:outline-none focus:ring-1 focus:ring-secondary"
                >
                    <option value="Prueba y entalle presencial">Prueba y entalle presencial</option>
                    <option value="Asesoría de estilismo y colección">Asesoría de estilismo y colección</option>
                    <option value="Entalle final pre-entrega">Entalle final pre-entrega</option>
                </select>
            </div>

            <div class="flex flex-col gap-1.5">
                <label for="notas_modista" class="text-[11px] font-semibold uppercase tracking-[0.08em] text-on-surface-variant">
                    Notas para modista (opcional)
                </label>
                <textarea
                    id="notas_modista"
                    name="notas_modista"
                    rows="2"
                    placeholder="Ej. Alquiler por 3 días, altura de tacón o ajustes requeridos..."
                    class="w-full px-space-md py-2.5 rounded bg-surface-container-low text-[13px] text-on-surface focus:outline-none focus:ring-1 focus:ring-secondary"
                >{{ old('notas_modista') }}</textarea>
            </div>

            <div class="flex flex-col-reverse sm:flex-row sm:items-center sm:justify-end gap-2 sm:gap-space-md pt-space-sm">
                <button
                    type="button"
                    id="cancel-modal"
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
