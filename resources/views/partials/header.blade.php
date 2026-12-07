@php
    $storeBrandName = $ajustesAtelier?->nombre_comercial ?? $atelierNombre ?? 'Tienda';
    $storeLogoUrl = $ajustesAtelier?->logoUrl();
    $platformHosts = config('galasoft.platform_hosts', []);
    $platformDomain = strtolower((string) config('galasoft.platform_domain'));
    $platformHosts[] = $platformDomain;
    $platformHosts[] = 'www.'.$platformDomain;
    $platformHosts = array_map('strtolower', $platformHosts);
    $platformBaseUrl = in_array(strtolower(request()->getHost()), $platformHosts, true)
        ? request()->getSchemeAndHttpHost()
        : rtrim((string) config('app.url'), '/');
    $logoutAction = auth()->check() && auth()->user()->hasRole('cliente')
        ? route('logout')
        : $platformBaseUrl.route('platform.logout', [], false);
@endphp
<header class="store-header fixed top-0 w-full z-50 bg-surface/90 backdrop-blur-xl border-b border-outline-variant/40" data-navbar-style="{{ $ajustesAtelier?->estilo_navbar ?? 'classic' }}">
    <div class="store-header-inner h-20 max-w-[1440px] mx-auto px-margin-mobile md:px-margin flex items-center justify-between gap-8">
        <a
            href="{{ route('catalogo.index') }}"
            class="store-header-brand inline-flex items-center gap-2 font-serif text-[23px] leading-8 font-medium tracking-tight text-on-surface whitespace-nowrap shrink-0"
        >
            @if ($storeLogoUrl)
                <img src="{{ $storeLogoUrl }}" alt="{{ $storeBrandName }}" class="h-10 w-10 rounded object-contain" />
            @else
                <span aria-hidden="true" class="flex h-10 w-10 items-center justify-center rounded-full bg-primary text-sm font-bold font-sans text-on-primary">
                    {{ mb_strtoupper(mb_substr($storeBrandName, 0, 1)) }}
                </span>
            @endif
            <span>{{ $storeBrandName }}</span>
        </a>

        <div class="store-header-actions flex items-center gap-space-md md:gap-space-xl">
            <nav class="store-nav-links hidden md:flex items-center gap-space-lg" aria-label="Navegación principal">
                <a
                    href="{{ route('catalogo.index') }}"
                    @if(request()->routeIs('catalogo.*')) aria-current="page" @endif
                    class="text-[12px] font-semibold uppercase tracking-[0.08em] pb-1 transition-colors whitespace-nowrap shrink-0 {{ request()->routeIs('catalogo.*') ? 'text-on-surface border-b border-secondary' : 'text-on-surface-variant hover:text-on-surface' }}"
                >
                    Catálogo
                </a>
                @auth
                    @can('ver-citas')
                        <a
                            href="{{ route('citas.index') }}"
                            @if(request()->routeIs('citas.*')) aria-current="page" @endif
                            class="text-[12px] font-semibold uppercase tracking-[0.08em] pb-1 transition-colors whitespace-nowrap shrink-0 {{ request()->routeIs('citas.*') ? 'text-on-surface border-b border-secondary' : 'text-on-surface-variant hover:text-on-surface' }}"
                        >
                            Citas
                        </a>
                    @endcan
                    @can('ver-inventario')
                        <a
                            href="{{ route('inventario.index') }}"
                            @if(request()->routeIs('inventario.*')) aria-current="page" @endif
                            class="text-[12px] font-semibold uppercase tracking-[0.08em] pb-1 transition-colors whitespace-nowrap shrink-0 {{ request()->routeIs('inventario.*') ? 'text-on-surface border-b border-secondary' : 'text-on-surface-variant hover:text-on-surface' }}"
                        >
                            Inventario
                        </a>
                    @endcan
                    @can('gestionar-ajustes')
                        <a
                            href="{{ route('ajustes.index') }}"
                            @if(request()->routeIs('ajustes.*')) aria-current="page" @endif
                            class="text-[12px] font-semibold uppercase tracking-[0.08em] pb-1 transition-colors whitespace-nowrap shrink-0 {{ request()->routeIs('ajustes.*') ? 'text-on-surface border-b border-secondary' : 'text-on-surface-variant hover:text-on-surface' }}"
                        >
                            Ajustes
                        </a>
                    @endcan
                    @can('gestionar-usuarios')
                        <a
                            href="{{ route('usuarios.index') }}"
                            @if(request()->routeIs('usuarios.*')) aria-current="page" @endif
                            class="text-[12px] font-semibold uppercase tracking-[0.08em] pb-1 transition-colors whitespace-nowrap shrink-0 {{ request()->routeIs('usuarios.*') ? 'text-on-surface border-b border-secondary' : 'text-on-surface-variant hover:text-on-surface' }}"
                        >
                            Usuarios
                        </a>
                    @endcan
                    @can('ver-pedidos')
                        <a
                            href="{{ route('pedidos.index') }}"
                            @if(request()->routeIs('pedidos.index', 'pedidos.show')) aria-current="page" @endif
                            class="text-[12px] font-semibold uppercase tracking-[0.08em] pb-1 transition-colors whitespace-nowrap shrink-0 {{ request()->routeIs('pedidos.index', 'pedidos.show') ? 'text-on-surface border-b border-secondary' : 'text-on-surface-variant hover:text-on-surface' }}"
                        >
                            Pedidos
                        </a>
                    @endcan
                    @can('ver-mis-pedidos')
                        <a
                            href="{{ route('pedidos.mine') }}"
                            @if(request()->routeIs('pedidos.mine')) aria-current="page" @endif
                            class="text-[12px] font-semibold uppercase tracking-[0.08em] pb-1 transition-colors whitespace-nowrap shrink-0 {{ request()->routeIs('pedidos.mine') ? 'text-on-surface border-b border-secondary' : 'text-on-surface-variant hover:text-on-surface' }}"
                        >
                            Mis pedidos
                        </a>
                    @endcan
                @endauth
            </nav>

            @guest
                <a
                    href="{{ route('carrito.index') }}"
                    aria-label="Carrito de alquiler: {{ $cartCount }} prendas"
                    class="relative w-9 h-9 rounded-full bg-surface-container-low text-on-surface flex items-center justify-center hover:bg-surface-container transition-colors shrink-0"
                >
                    <span class="material-symbols-outlined text-[18px]">shopping_bag</span>
                    @if ($cartCount > 0)
                        <span class="absolute -top-1 -right-1 min-w-4 h-4 px-1 rounded-full bg-primary text-on-primary text-[10px] font-semibold flex items-center justify-center">
                            {{ $cartCount }}
                        </span>
                    @endif
                </a>
            @else
                @can('ver-mis-pedidos')
                    <a
                        href="{{ route('carrito.index') }}"
                        aria-label="Carrito de alquiler: {{ $cartCount }} prendas"
                        class="relative w-9 h-9 rounded-full bg-surface-container-low text-on-surface flex items-center justify-center hover:bg-surface-container transition-colors shrink-0"
                    >
                        <span class="material-symbols-outlined text-[18px]">shopping_bag</span>
                        @if ($cartCount > 0)
                            <span class="absolute -top-1 -right-1 min-w-4 h-4 px-1 rounded-full bg-primary text-on-primary text-[10px] font-semibold flex items-center justify-center">
                                {{ $cartCount }}
                            </span>
                        @endif
                    </a>
                @endcan
            @endguest

            @auth
                <a
                    href="{{ route('perfil.edit') }}"
                    aria-label="Mi perfil"
                    class="w-9 h-9 rounded-full bg-surface-container-low text-on-surface flex items-center justify-center hover:bg-surface-container transition-colors shrink-0"
                >
                    <span class="material-symbols-outlined text-[18px]">account_circle</span>
                </a>
                <form action="{{ $logoutAction }}" method="POST">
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
                aria-controls="mobile-nav"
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
            @can('ver-citas')
                <a
                    href="{{ route('citas.index') }}"
                    class="py-2 text-[12px] font-semibold uppercase tracking-[0.08em] {{ request()->routeIs('citas.*') ? 'text-on-surface' : 'text-on-surface-variant' }}"
                >
                    Citas
                </a>
            @endcan
            @can('ver-inventario')
                <a
                    href="{{ route('inventario.index') }}"
                    class="py-2 text-[12px] font-semibold uppercase tracking-[0.08em] {{ request()->routeIs('inventario.*') ? 'text-on-surface' : 'text-on-surface-variant' }}"
                >
                    Inventario
                </a>
            @endcan
            @can('gestionar-ajustes')
                <a
                    href="{{ route('ajustes.index') }}"
                    class="py-2 text-[12px] font-semibold uppercase tracking-[0.08em] {{ request()->routeIs('ajustes.*') ? 'text-on-surface' : 'text-on-surface-variant' }}"
                >
                    Ajustes
                </a>
            @endcan
            @can('gestionar-usuarios')
                <a
                    href="{{ route('usuarios.index') }}"
                    class="py-2 text-[12px] font-semibold uppercase tracking-[0.08em] {{ request()->routeIs('usuarios.*') ? 'text-on-surface' : 'text-on-surface-variant' }}"
                >
                    Usuarios
                </a>
            @endcan
            @can('ver-pedidos')
                <a
                    href="{{ route('pedidos.index') }}"
                    class="py-2 text-[12px] font-semibold uppercase tracking-[0.08em] {{ request()->routeIs('pedidos.index', 'pedidos.show') ? 'text-on-surface' : 'text-on-surface-variant' }}"
                >
                    Pedidos
                </a>
            @endcan
            @can('ver-mis-pedidos')
                <a
                    href="{{ route('pedidos.mine') }}"
                    class="py-2 text-[12px] font-semibold uppercase tracking-[0.08em] {{ request()->routeIs('pedidos.mine') ? 'text-on-surface' : 'text-on-surface-variant' }}"
                >
                    Mis pedidos
                </a>
            @endcan
        @endauth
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
            toggle.setAttribute('aria-label', isHidden ? 'Abrir menú' : 'Cerrar menú');
            toggle.querySelector('.material-symbols-outlined').textContent = isHidden ? 'menu' : 'close';
        });

        document.addEventListener('keydown', (event) => {
            if (event.key !== 'Escape' || mobileNav.classList.contains('hidden')) return;

            mobileNav.classList.add('hidden');
            mobileNav.classList.remove('flex');
            toggle.setAttribute('aria-expanded', 'false');
            toggle.setAttribute('aria-label', 'Abrir menú');
            toggle.querySelector('.material-symbols-outlined').textContent = 'menu';
            toggle.focus();
        });
    })();
</script>
@endpush
