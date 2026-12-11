<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>@yield('title', 'GalaSoft — Archivo de Gala & Etiqueta')</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon-afc44eb1.svg') }}" />

    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
        href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400..900;1,400..900&family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200&display=swap"
        rel="stylesheet"
    />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
@php
    $brandTheme = $ajustesAtelier?->themeTokens()
        ?? config('galasoft.brand_themes.atelier');
@endphp
<body
    class="bg-surface font-sans text-[15px] leading-6 text-on-surface antialiased min-h-screen flex flex-col"
    data-brand-theme="{{ $ajustesAtelier?->tema ?? 'atelier' }}"
    data-card-style="{{ $ajustesAtelier?->estilo_tarjetas ?? 'editorial' }}"
    style="--color-primary: {{ $brandTheme['primary'] }}; --color-primary-container: {{ $brandTheme['primary_container'] }}; --color-on-primary: {{ $brandTheme['on_primary'] }}; --color-secondary: {{ $brandTheme['secondary'] }}; --color-surface: {{ $brandTheme['surface'] }}; --color-background: {{ $brandTheme['surface'] }}; --color-surface-container-low: {{ $brandTheme['surface_container_low'] }}; --color-surface-container-lowest: {{ $brandTheme['surface_container_lowest'] }}; --color-on-surface: {{ $brandTheme['on_surface'] }}; --color-on-background: {{ $brandTheme['on_surface'] }}; --color-on-surface-variant: {{ $brandTheme['on_surface_variant'] }}; --color-outline-variant: {{ $brandTheme['outline_variant'] }};"
>
    <div id="page-loader" class="page-loader" role="status" aria-live="polite" hidden>
        <div class="page-loader-content">
            @if ($ajustesAtelier?->logoUrl())
                <img class="page-loader-logo" src="{{ $ajustesAtelier->logoUrl() }}" alt="" />
            @else
                <span class="page-loader-brand" aria-hidden="true">{{ mb_strtoupper(mb_substr($atelierNombre ?? 'T', 0, 1)) }}</span>
            @endif
            <p class="page-loader-label">Cargando {{ $atelierNombre ?? 'la tienda' }}...</p>
            <div class="page-loader-skeleton-grid" aria-hidden="true">
                @for ($skeleton = 0; $skeleton < 4; $skeleton++)
                    <div class="page-loader-skeleton-card">
                        <div class="skeleton-block page-loader-skeleton-image"></div>
                        <div class="skeleton-block page-loader-skeleton-line"></div>
                        <div class="skeleton-block page-loader-skeleton-line page-loader-skeleton-line-short"></div>
                    </div>
                @endfor
            </div>
        </div>
    </div>

    @include('partials.header')

    <main class="w-full pt-20 bg-surface flex-1">
        <div class="max-w-[1440px] mx-auto px-margin-mobile md:px-margin py-space-xl">
            @if (session('status'))
                <div role="status" class="mb-6 bg-primary text-on-primary px-5 py-3 rounded text-xs font-medium tracking-wide flex items-center justify-between">
                    <span>{{ session('status') }}</span>
                </div>
            @endif

            @php
                $availabilityMessage = 'La prenda no está disponible para las fechas seleccionadas.';
                $hideAvailabilityMessage = (bool) ($ocultarAvisoDisponibilidad ?? false);
                $formErrors = collect($errors->all())
                    ->reject(fn (string $message): bool => $hideAvailabilityMessage && $message === $availabilityMessage)
                    ->values();
            @endphp

            @if ($formErrors->isNotEmpty())
                <div role="alert" aria-live="polite" class="mb-6 bg-error-container text-on-error-container px-5 py-3.5 rounded text-xs font-medium">
                    <p class="font-semibold uppercase tracking-[0.06em] mb-1">Revise los campos ingresados:</p>
                    <ul class="list-disc list-inside space-y-0.5">
                        @foreach ($formErrors as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </div>
    </main>

    @include('partials.footer')
    @include('partials.cookie-consent')

    @stack('scripts')
</body>
</html>
