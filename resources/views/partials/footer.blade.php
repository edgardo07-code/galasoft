<footer class="w-full bg-surface-container-low py-space-xl border-t border-outline-variant/30">
    <div class="max-w-[1440px] mx-auto px-margin-mobile md:px-margin flex flex-col md:flex-row items-center justify-between gap-space-md">
        <a href="{{ route('catalogo.index') }}" class="inline-flex items-center gap-2 font-serif text-[20px] leading-7 font-medium text-on-surface">
            @if ($ajustesAtelier?->logoUrl())
                <img src="{{ $ajustesAtelier->logoUrl() }}" alt="{{ $atelierNombre ?? 'Tienda' }}" class="h-9 w-9 rounded object-contain" />
            @else
                <span aria-hidden="true" class="flex h-9 w-9 items-center justify-center rounded-full bg-primary text-sm font-bold font-sans text-on-primary">
                    {{ mb_strtoupper(mb_substr($atelierNombre ?? 'T', 0, 1)) }}
                </span>
            @endif
            <span>{{ $atelierNombre ?? 'Tienda' }}</span>
        </a>
        <div class="flex flex-col items-center gap-3 text-center sm:flex-row sm:gap-5">
            <button type="button" data-cookie-open class="text-xs font-medium text-on-surface-variant underline underline-offset-4 transition-colors hover:text-on-surface">
                Preferencias de cookies
            </button>
            <p class="text-[13px] text-on-surface-variant">
                © {{ date('Y') }} {{ $atelierNombre ?? 'GalaSoft Atelier' }}. Todos los derechos reservados.
            </p>
        </div>
    </div>
</footer>
