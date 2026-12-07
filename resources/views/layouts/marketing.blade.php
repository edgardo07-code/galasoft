<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="description" content="@yield('description', 'GalaSoft ayuda a los ateliers a publicar su catálogo y gestionar su operación en línea.')" />
    <title>@yield('title', 'GalaSoft — Tu negocio en línea')</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon-afc44eb1.svg') }}" />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="min-h-screen bg-[#f7f5f2] font-sans text-[#242323] antialiased">
    <header class="sticky top-0 z-40 border-b border-black/5 bg-[#f7f5f2]/90 backdrop-blur-xl">
        <div class="mx-auto flex h-[76px] max-w-7xl items-center justify-between gap-5 px-5 sm:px-8">
            <a href="{{ route('platform.home') }}" class="flex items-center gap-3" aria-label="GalaSoft, inicio">
                <img src="{{ asset('images/galasoft-isotipo-afc44eb1.svg') }}" alt="" aria-hidden="true" class="h-10 w-9 object-contain" />
                <span class="font-serif text-2xl font-semibold tracking-tight">GalaSoft</span>
            </a>
            <nav class="hidden items-center gap-8 text-sm font-medium text-[#64605e] md:flex" aria-label="Navegación principal">
                <a href="#beneficios" class="transition hover:text-[#28211f]">La plataforma</a>
                <a href="#como-funciona" class="transition hover:text-[#28211f]">Cómo funciona</a>
            </nav>
            <div class="flex items-center gap-3">
                @auth
                    @if (auth()->user()->empresa)
                        <a href="{{ route('catalogo.index', ['empresa' => auth()->user()->empresa->slug]) }}" class="rounded-full bg-[#292321] px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-[#493b37]">
                            Mi tienda
                        </a>
                    @endif
                    <form action="{{ route('platform.logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="rounded-full border border-[#d8d1cb] px-4 py-2.5 text-sm font-semibold text-[#36302d] transition hover:bg-white">Salir</button>
                    </form>
                @else
                    <a href="{{ route('platform.login') }}" class="rounded-full px-3 py-2.5 text-sm font-semibold text-[#36302d] transition hover:bg-white">
                        Acceder
                    </a>
                    <a href="{{ route('empresas.register') }}" class="rounded-full bg-[#292321] px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-[#493b37]">
                        Crear mi espacio
                    </a>
                @endauth
            </div>
        </div>
    </header>

    @if (session('status') || $errors->any())
        <div class="mx-auto max-w-7xl px-5 pt-5 sm:px-8">
            @if (session('status'))
                <div role="status" class="rounded-2xl border border-emerald-200 bg-emerald-50 px-5 py-4 text-sm text-emerald-900">{{ session('status') }}</div>
            @endif
            @if ($errors->any())
                <div role="alert" class="rounded-2xl border border-red-200 bg-red-50 px-5 py-4 text-sm text-red-900">
                    <p class="font-semibold">Revisa la información:</p>
                    <ul class="mt-2 list-inside list-disc">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                </div>
            @endif
        </div>
    @endif

    <main>
        @yield('content')
    </main>

    <footer class="border-t border-black/5 bg-[#f0ede8]">
        <div class="mx-auto flex max-w-7xl flex-col gap-3 px-5 py-8 text-sm text-[#67615d] sm:flex-row sm:items-center sm:justify-between sm:px-8">
            <a href="{{ route('platform.home') }}" class="font-serif text-xl font-semibold text-[#292321]">GalaSoft</a>
            <p>Herramientas digitales para que tu atelier crezca en línea.</p>
            <p>© {{ date('Y') }} GalaSoft</p>
        </div>
    </footer>
    @stack('scripts')
</body>
</html>
