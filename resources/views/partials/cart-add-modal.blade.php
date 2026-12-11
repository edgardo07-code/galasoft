<div class="hidden fixed inset-0 z-50 bg-primary/35 backdrop-blur-sm items-start sm:items-center justify-center overflow-y-auto p-space-sm sm:p-space-md" id="cart-add-modal" role="dialog" aria-modal="true" aria-labelledby="cart-garment-name">
    <div class="modal-panel bg-surface-container-lowest rounded-lg shadow-xl max-w-lg w-full p-4 sm:p-space-xl flex flex-col gap-space-lg">
        <div class="flex items-start justify-between gap-space-md">
            <div>
                <span class="text-[11px] font-semibold uppercase tracking-[0.1em] text-secondary">
                    Alquiler de atelier
                </span>
                <h2 class="font-serif text-[24px] leading-8 font-medium text-on-surface mt-space-xs" id="cart-garment-name">
                    Prenda seleccionada
                </h2>
                <p class="text-sm text-on-surface-variant mt-1">
                    <span id="cart-garment-rate"></span> · Reserva temporal por 30 minutos.
                </p>
            </div>
            <button type="button" id="close-cart-modal" aria-label="Cerrar" class="text-on-surface-variant hover:text-on-surface cursor-pointer">
                <span class="material-symbols-outlined text-[20px]">close</span>
            </button>
        </div>

        <form action="{{ route('carrito.items.store') }}" method="POST" class="flex flex-col gap-space-md" data-buffer-days="{{ (int) config('galasoft.rental_cleanup_buffer_days', 2) }}">
            @csrf
            <div class="flex flex-col gap-1.5">
                <label for="cart-unidad-prenda-id" class="text-[11px] font-semibold uppercase tracking-[0.08em] text-on-surface-variant">
                    Unidad y talla disponible
                </label>
                <select
                    id="cart-unidad-prenda-id"
                    name="unidad_prenda_id"
                    required
                    class="w-full h-11 px-space-md rounded bg-surface-container-low text-[13px] text-on-surface focus:outline-none focus:ring-1 focus:ring-secondary"
                ></select>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-space-md">
                <div class="flex flex-col gap-1.5">
                    <label for="cart-fecha-inicio" class="text-[11px] font-semibold uppercase tracking-[0.08em] text-on-surface-variant">
                        Inicio del alquiler
                    </label>
                    <input
                        id="cart-fecha-inicio"
                        name="fecha_inicio"
                        type="date"
                        min="{{ now()->toDateString() }}"
                        required
                        class="w-full h-11 px-space-md rounded bg-surface-container-low text-[13px] text-on-surface focus:outline-none focus:ring-1 focus:ring-secondary"
                    />
                </div>
                <div class="flex flex-col gap-1.5">
                    <label for="cart-fecha-fin" class="text-[11px] font-semibold uppercase tracking-[0.08em] text-on-surface-variant">
                        Devolución
                    </label>
                    <input
                        id="cart-fecha-fin"
                        name="fecha_fin"
                        type="date"
                        required
                        class="w-full h-11 px-space-md rounded bg-surface-container-low text-[13px] text-on-surface focus:outline-none focus:ring-1 focus:ring-secondary"
                    />
                </div>
            </div>

            <p class="text-xs text-on-surface-variant">
                Cada unidad se reserva para un período. Se agregan dos días de preparación entre alquileres.
            </p>

            <div class="flex flex-col-reverse sm:flex-row sm:items-center sm:justify-end gap-2 sm:gap-space-md pt-space-sm">
                <button
                    type="button"
                    id="cancel-cart-modal"
                    class="px-space-md py-space-sm text-[12px] font-semibold text-on-surface-variant hover:text-on-surface cursor-pointer"
                >
                    Cancelar
                </button>
                <button
                    type="submit"
                    class="px-space-lg py-space-sm rounded bg-primary text-on-primary text-[12px] font-semibold tracking-[0.06em] hover:bg-primary-container transition-colors cursor-pointer"
                >
                    Agregar al carrito
                </button>
            </div>
        </form>
    </div>
</div>
