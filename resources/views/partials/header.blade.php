<header class="fixed top-0 w-full z-50 bg-surface/90 backdrop-blur-xl border-b border-outline-variant/40">
    <div class="h-20 max-w-[1440px] mx-auto px-margin-mobile md:px-margin flex items-center justify-between gap-8">
        <a
            href="{{ route('catalogo.index') }}"
            class="font-serif text-[24px] leading-8 font-medium tracking-tight text-on-surface whitespace-nowrap shrink-0"
        >
            GalaSoft
        </a>

        <div class="flex items-center gap-space-md md:gap-space-xl">
            <nav class="hidden md:flex items-center gap-space-lg" aria-label="Navegación principal">
                <a
                    href="{{ route('catalogo.index') }}"
                    @if(request()->routeIs('catalogo.*')) aria-current="page" @endif
                    class="text-[12px] font-semibold uppercase tracking-[0.08em] pb-1 transition-colors whitespace-nowrap shrink-0 {{ request()->routeIs('catalogo.*') ? 'text-on-surface border-b border-secondary' : 'text-on-surface-variant hover:text-on-surface' }}"
                >
                    Catálogo
                </a>
                @auth
                    @if (in_array(auth()->user()->rol, ['administrador', 'modista_sastre'], true))
                        <a
                            href="{{ route('citas.index') }}"
                            @if(request()->routeIs('citas.*')) aria-current="page" @endif
                            class="text-[12px] font-semibold uppercase tracking-[0.08em] pb-1 transition-colors whitespace-nowrap shrink-0 {{ request()->routeIs('citas.*') ? 'text-on-surface border-b border-secondary' : 'text-on-surface-variant hover:text-on-surface' }}"
                        >
                            Citas
                        </a>
                        <a
                            href="{{ route('inventario.index') }}"
                            @if(request()->routeIs('inventario.*')) aria-current="page" @endif
                            class="text-[12px] font-semibold uppercase tracking-[0.08em] pb-1 transition-colors whitespace-nowrap shrink-0 {{ request()->routeIs('inventario.*') ? 'text-on-surface border-b border-secondary' : 'text-on-surface-variant hover:text-on-surface' }}"
                        >
                            Inventario
                        </a>
                    @endif
                    @if (auth()->user()->rol === 'administrador')
                        <a
                            href="{{ route('ajustes.index') }}"
                            @if(request()->routeIs('ajustes.*')) aria-current="page" @endif
                            class="text-[12px] font-semibold uppercase tracking-[0.08em] pb-1 transition-colors whitespace-nowrap shrink-0 {{ request()->routeIs('ajustes.*') ? 'text-on-surface border-b border-secondary' : 'text-on-surface-variant hover:text-on-surface' }}"
                        >
                            Ajustes
                        </a>
                    @endif
                @endauth
                @guest
                    <a
                        href="{{ route('login') }}"
                        class="text-[12px] font-semibold uppercase tracking-[0.08em] pb-1 text-on-surface-variant hover:text-on-surface whitespace-nowrap"
                    >
                        Acceso atelier
                    </a>
                    <a
                        href="{{ route('cliente.login') }}"
                        class="text-[12px] font-semibold uppercase tracking-[0.08em] pb-1 text-on-surface-variant hover:text-on-surface whitespace-nowrap"
                    >
                        Clientes
                    </a>
                @endguest
            </nav>

            @auth
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button
                        type="submit"
                        aria-label="Cerrar sesión"
                        class="w-9 h-9 rounded-full bg-primary text-on-primary flex items-center justify-center hover:bg-primary-container transition-colors shrink-0 cursor-pointer"
                    >
                        <span class="material-symbols-outlined text-[18px]">logout</span>
                    </button>
                </form>
            @else
                <a
                    href="{{ route('login') }}"
                    aria-label="Iniciar sesión"
                    class="w-9 h-9 rounded-full bg-primary text-on-primary flex items-center justify-center hover:bg-primary-container transition-colors shrink-0"
                >
                    <span class="material-symbols-outlined text-[18px]">person</span>
                </a>
            @endauth

            <button
                type="button"
                id="mobile-menu-toggle"
                aria-label="Abrir menú"
                aria-expanded="false"
                class="md:hidden w-9 h-9 rounded-full bg-surface-container-low text-on-surface flex items-center justify-center hover:bg-surface-container transition-colors cursor-pointer"
            >
                <span class="material-symbols-outlined text-[20px]">menu</span>
            </button>
        </div>
    </div>

    <nav
        id="mobile-nav"
        class="hidden md:hidden border-t border-outline-variant/40 bg-surface px-margin-mobile py-space-md flex-col gap-space-sm"
        aria-label="Navegación móvil"
    >
        <a
            href="{{ route('catalogo.index') }}"
            class="py-2 text-[12px] font-semibold uppercase tracking-[0.08em] {{ request()->routeIs('catalogo.*') ? 'text-on-surface' : 'text-on-surface-variant' }}"
        >
            Catálogo
        </a>
        @auth
            @if (in_array(auth()->user()->rol, ['administrador', 'modista_sastre'], true))
                <a
                    href="{{ route('citas.index') }}"
                    class="py-2 text-[12px] font-semibold uppercase tracking-[0.08em] {{ request()->routeIs('citas.*') ? 'text-on-surface' : 'text-on-surface-variant' }}"
                >
                    Citas
                </a>
                <a
                    href="{{ route('inventario.index') }}"
                    class="py-2 text-[12px] font-semibold uppercase tracking-[0.08em] {{ request()->routeIs('inventario.*') ? 'text-on-surface' : 'text-on-surface-variant' }}"
                >
                    Inventario
                </a>
            @endif
            @if (auth()->user()->rol === 'administrador')
                <a
                    href="{{ route('ajustes.index') }}"
                    class="py-2 text-[12px] font-semibold uppercase tracking-[0.08em] {{ request()->routeIs('ajustes.*') ? 'text-on-surface' : 'text-on-surface-variant' }}"
                >
                    Ajustes
                </a>
            @endif
        @endauth
        @guest
            <a href="{{ route('login') }}" class="py-2 text-[12px] font-semibold uppercase tracking-[0.08em] text-on-surface-variant">
                Acceso atelier
            </a>
            <a href="{{ route('cliente.login') }}" class="py-2 text-[12px] font-semibold uppercase tracking-[0.08em] text-on-surface-variant">
                Acceso clientes
            </a>
        @endguest
    </nav>
</header>

@push('scripts')
<script>
    (function () {
        const toggle = document.getElementById('mobile-menu-toggle');
        const mobileNav = document.getElementById('mobile-nav');
        if (!toggle || !mobileNav) return;

        toggle.addEventListener('click', () => {
            const isHidden = mobileNav.classList.toggle('hidden');
            mobileNav.classList.toggle('flex', !isHidden);
            toggle.setAttribute('aria-expanded', String(!isHidden));
        });
    })();
</script>
@endpush
