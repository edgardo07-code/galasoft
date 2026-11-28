<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>@yield('title', 'GalaSoft — Archivo de Gala & Etiqueta')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
        href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400..900;1,400..900&family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200&display=swap"
        rel="stylesheet"
    />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="bg-surface font-sans text-[15px] leading-6 text-on-surface antialiased min-h-screen flex flex-col">

    @include('partials.header')

    <main class="w-full pt-20 bg-surface flex-1">
        <div class="max-w-[1440px] mx-auto px-margin-mobile md:px-margin py-space-xl">
            @if (session('status'))
                <div class="mb-6 bg-primary text-on-primary px-5 py-3 rounded text-xs font-medium tracking-wide flex items-center justify-between">
                    <span>{{ session('status') }}</span>
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-6 bg-error-container text-on-error-container px-5 py-3.5 rounded text-xs font-medium">
                    <p class="font-semibold uppercase tracking-[0.06em] mb-1">Revise los campos ingresados:</p>
                    <ul class="list-disc list-inside space-y-0.5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </div>
    </main>

    @include('partials.footer')

    @stack('scripts')
</body>
</html>
