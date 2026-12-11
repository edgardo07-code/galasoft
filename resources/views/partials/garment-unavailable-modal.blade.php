{{-- Modal de disponibilidad: se abre al intentar alquilar una prenda con
     reservas confirmadas o con unidades retenidas por otro carrito. --}}
<div
    class="hidden fixed inset-0 z-[60] bg-primary/40 backdrop-blur-sm items-start sm:items-center justify-center overflow-y-auto p-space-sm sm:p-space-md"
    id="garment-unavailable-modal"
    role="dialog"
    aria-modal="true"
    aria-labelledby="unavailable-title"
    aria-describedby="unavailable-description"
>
    <div class="modal-panel relative bg-surface-container-lowest rounded-lg shadow-2xl max-w-md w-full p-4 sm:p-space-xl flex flex-col gap-space-lg">
        <span class="absolute inset-x-0 top-0 h-1 rounded-t-lg bg-secondary/70" aria-hidden="true"></span>

        <div class="flex items-start justify-between gap-space-md">
            <div class="flex items-start gap-space-md">
                <span class="mt-0.5 flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-secondary/10 text-secondary" aria-hidden="true">
                    <span class="material-symbols-outlined text-[26px]">event_busy</span>
                </span>
                <div class="flex flex-col gap-1">
                    <span class="text-[10px] font-semibold uppercase tracking-[0.14em] text-secondary">
                        Disponibilidad del atelier
                    </span>
                    <h2 class="font-serif text-[26px] leading-tight font-semibold text-on-surface" id="unavailable-title">
                        Prenda no disponible
                    </h2>
                </div>
            </div>

            <button
                type="button"
                id="close-unavailable-modal"
                aria-label="Cerrar aviso de disponibilidad"
                class="shrink-0 text-on-surface-variant hover:text-on-surface cursor-pointer"
            >
                <span class="material-symbols-outlined text-[20px]">close</span>
            </button>
        </div>

        <div class="flex flex-col gap-space-sm">
            <p class="font-serif text-[19px] leading-7 font-medium text-on-surface" id="unavailable-garment">
                Prenda seleccionada
            </p>
            <p class="text-sm leading-6 text-on-surface-variant" id="unavailable-description">
                Esta pieza no está disponible para las fechas seleccionadas porque tiene una reserva confirmada o una unidad retenida temporalmente por otro cliente. Las unidades se reservan por períodos y requieren dos días de preparación entre alquileres.
            </p>
            <p class="hidden text-[13px] leading-5 text-on-surface-variant" id="unavailable-attempt"></p>
        </div>

        <div class="hidden flex-col gap-2 rounded-lg border border-outline-variant/30 bg-surface-container-low px-space-md py-space-md" id="unavailable-ranges-wrap">
            <p class="text-[10px] font-semibold uppercase tracking-[0.12em] text-on-surface-variant">
                Fechas ocupadas
            </p>
            <ul class="flex flex-col gap-1.5 text-[13px] text-on-surface" id="unavailable-ranges"></ul>
        </div>

        <div class="hidden items-center gap-space-sm rounded-lg bg-secondary/10 px-space-md py-space-sm" id="unavailable-next-wrap">
            <span class="material-symbols-outlined text-[20px] text-secondary" aria-hidden="true">event_available</span>
            <p class="text-[13px] leading-5 text-on-surface">
                Vuelve a estar disponible
                <strong class="font-semibold" id="unavailable-next"></strong>
            </p>
        </div>

        <div class="flex flex-col-reverse sm:flex-row sm:items-center sm:justify-end gap-2 sm:gap-space-md pt-space-xs">
            <button
                type="button"
                id="unavailable-other"
                class="px-space-md py-space-sm text-[12px] font-semibold text-on-surface-variant hover:text-on-surface cursor-pointer"
            >
                Ver otras prendas
            </button>
            <button
                type="button"
                id="unavailable-accept"
                class="px-space-lg py-space-sm rounded bg-primary text-on-primary text-[12px] font-semibold tracking-[0.06em] hover:bg-primary-container transition-colors cursor-pointer"
            >
                Entendido
            </button>
        </div>
    </div>
</div>
