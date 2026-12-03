<footer class="w-full bg-surface-container-low py-space-xl border-t border-outline-variant/30">
    <div class="max-w-[1440px] mx-auto px-margin-mobile md:px-margin flex flex-col md:flex-row items-center justify-between gap-space-md">
        <a href="{{ route('catalogo.index') }}" class="inline-flex items-center gap-2 font-serif text-[20px] leading-7 font-medium text-on-surface">
            <img src="{{ asset('images/logotipo.svg') }}" alt="" aria-hidden="true" class="h-9 w-8 object-contain" />
            <span>GalaSoft</span>
        </a>
        <p class="text-[13px] text-on-surface-variant">
            © {{ date('Y') }} {{ $atelierNombre ?? 'GalaSoft Atelier' }}. Todos los derechos reservados.
        </p>
    </div>
</footer>
