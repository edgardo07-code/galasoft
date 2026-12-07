@extends('layouts.app')

@section('title', $ajustes->nombre_comercial.' — Ajustes')

@section('content')
@php
    $previewTheme = $ajustes->themeTokens();
    $savedLogoUrl = $ajustes->logoUrl();
@endphp
<div class="flex flex-col w-full max-w-4xl">
    <section class="w-full pt-space-md pb-space-lg">
        <span class="text-[11px] font-semibold uppercase text-secondary tracking-[0.12em]">
            Preferencias de Salón
        </span>
        <h1 class="font-serif text-[28px] md:text-[32px] leading-[1.25] font-semibold tracking-[-0.01em] text-on-surface mt-1">
            Ajustes del Atelier
        </h1>
    </section>

    <section class="mb-space-lg flex flex-col gap-4 rounded-lg border border-outline-variant/25 bg-surface-container-lowest p-6 shadow-sm md:flex-row md:items-center md:justify-between md:p-8">
        <div>
            <h2 class="font-serif text-xl font-medium text-on-surface">Dirección de tu tienda</h2>
            <p class="mt-1 max-w-2xl text-sm text-on-surface-variant">Consulta tu enlace GalaSoft o conecta un dominio propio verificando que eres su propietario.</p>
        </div>
        <a href="{{ route('ajustes.dominios.index') }}" class="inline-flex min-h-11 shrink-0 items-center justify-center rounded bg-primary px-5 text-xs font-semibold text-on-primary transition-colors hover:bg-primary-container">
            Administrar dominios
        </a>
    </section>

    <form action="{{ route('ajustes.update') }}" method="POST" enctype="multipart/form-data" class="flex flex-col gap-space-lg pb-space-xl">
        @csrf
        @method('PUT')

        <section class="bg-surface-container-lowest rounded-lg p-6 md:p-8 shadow-sm border border-outline-variant/25 flex flex-col gap-5">
            <h2 class="font-serif text-xl font-medium text-on-surface pb-3 border-b border-outline-variant/35">
                Identidad y Sede
            </h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div class="flex flex-col gap-1.5">
                    <label for="nombre_comercial" class="text-[11px] font-semibold uppercase tracking-[0.08em] text-on-surface-variant">
                        Nombre comercial
                    </label>
                    <input
                        id="nombre_comercial"
                        name="nombre_comercial"
                        type="text"
                        required
                        value="{{ old('nombre_comercial', $ajustes->nombre_comercial) }}"
                        class="h-11 px-3.5 rounded bg-surface-container-low text-[13px] text-on-surface focus:outline-none focus:ring-1 focus:ring-secondary"
                    />
                </div>

                <div class="flex flex-col gap-1.5">
                    <label for="estilista_principal" class="text-[11px] font-semibold uppercase tracking-[0.08em] text-on-surface-variant">
                        Estilista principal
                    </label>
                    <input
                        id="estilista_principal"
                        name="estilista_principal"
                        type="text"
                        required
                        value="{{ old('estilista_principal', $ajustes->estilista_principal) }}"
                        class="h-11 px-3.5 rounded bg-surface-container-low text-[13px] text-on-surface focus:outline-none focus:ring-1 focus:ring-secondary"
                    />
                </div>

                <div class="flex flex-col gap-1.5 md:col-span-2">
                    <label for="direccion_salon" class="text-[11px] font-semibold uppercase tracking-[0.08em] text-on-surface-variant">
                        Dirección del salón
                    </label>
                    <input
                        id="direccion_salon"
                        name="direccion_salon"
                        type="text"
                        required
                        value="{{ old('direccion_salon', $ajustes->direccion_salon) }}"
                        class="h-11 px-3.5 rounded bg-surface-container-low text-[13px] text-on-surface focus:outline-none focus:ring-1 focus:ring-secondary"
                    />
                </div>

                <div class="flex flex-col gap-1.5">
                    <label for="telefono_conserjeria" class="text-[11px] font-semibold uppercase tracking-[0.08em] text-on-surface-variant">
                        Teléfono de conserjería
                    </label>
                    <input
                        id="telefono_conserjeria"
                        name="telefono_conserjeria"
                        type="text"
                        required
                        value="{{ old('telefono_conserjeria', $ajustes->telefono_conserjeria) }}"
                        class="h-11 px-3.5 rounded bg-surface-container-low text-[13px] text-on-surface focus:outline-none focus:ring-1 focus:ring-secondary"
                    />
                </div>

                <div class="flex flex-col gap-1.5">
                    <label for="horario_atencion" class="text-[11px] font-semibold uppercase tracking-[0.08em] text-on-surface-variant">
                        Horario de atención
                    </label>
                    <input
                        id="horario_atencion"
                        name="horario_atencion"
                        type="text"
                        required
                        value="{{ old('horario_atencion', $ajustes->horario_atencion) }}"
                        class="h-11 px-3.5 rounded bg-surface-container-low text-[13px] text-on-surface focus:outline-none focus:ring-1 focus:ring-secondary"
                    />
                </div>
            </div>
        </section>

        <section class="flex flex-col gap-5 rounded-lg border border-outline-variant/25 bg-surface-container-lowest p-6 shadow-sm md:p-8">
            <div class="border-b border-outline-variant/35 pb-3">
                <h2 class="font-serif text-xl font-medium text-on-surface">Identidad visual de tu tienda</h2>
                <p class="mt-1 text-sm text-on-surface-variant">Personaliza lo que tus clientes ven en el catálogo público.</p>
            </div>

            <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
                <div class="flex flex-col gap-2">
                    <label for="logo" class="text-[11px] font-semibold uppercase tracking-[0.08em] text-on-surface-variant">Logotipo de la marca</label>
                    <input
                        id="logo"
                        name="logo"
                        type="file"
                        accept="image/png,image/jpeg,image/webp"
                        aria-describedby="logo-help"
                        class="block min-h-11 w-full rounded border border-outline-variant/50 bg-surface-container-low px-3 py-2 text-sm text-on-surface file:mr-3 file:rounded file:border-0 file:bg-primary file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-on-primary"
                    />
                    <span id="logo-help" class="text-xs leading-5 text-on-surface-variant">PNG, JPG o WebP; máximo 2 MB. No se admiten SVG para proteger la tienda.</span>
                    @if ($ajustes->logo_path)
                        <div class="mt-2 flex items-center gap-3 rounded bg-surface-container-low p-3">
                            <img src="{{ $ajustes->logoUrl() }}" alt="Logotipo actual de {{ $ajustes->nombre_comercial }}" class="h-12 w-12 rounded bg-white object-contain p-1" />
                            <label for="eliminar_logo" class="flex items-center gap-2 text-sm text-on-surface">
                                <input id="eliminar_logo" name="eliminar_logo" type="checkbox" value="1" class="h-4 w-4 accent-primary" />
                                Quitar logotipo actual
                            </label>
                        </div>
                    @endif
                </div>

                <div class="flex flex-col gap-2">
                    <label for="tema" class="text-[11px] font-semibold uppercase tracking-[0.08em] text-on-surface-variant">Paleta de color</label>
                    <select id="tema" name="tema" required class="h-11 rounded border border-outline-variant/50 bg-surface-container-low px-3 text-sm text-on-surface focus:border-secondary focus:outline-none focus:ring-2 focus:ring-secondary/20">
                        @foreach ($brandThemes as $key => $theme)
                            <option value="{{ $key }}" @selected(old('tema', $ajustes->tema ?? 'atelier') === $key)>{{ $theme['name'] }}</option>
                        @endforeach
                    </select>
                    <div class="flex flex-wrap items-center gap-x-3 gap-y-2 pt-1" role="list" aria-label="Colores incluidos en las paletas">
                        @foreach ($brandThemes as $theme)
                            <span class="inline-flex items-center gap-1.5 text-xs text-on-surface-variant" role="listitem">
                                <span aria-hidden="true" class="h-5 w-5 rounded-full border border-black/10" style="background-color: {{ $theme['primary'] }}"></span>
                                {{ $theme['name'] }}
                            </span>
                        @endforeach
                    </div>
                    <p class="text-xs leading-5 text-on-surface-variant">Elige una base para el sitio y luego define los tonos exactos de tu marca.</p>
                </div>

                <div class="flex flex-col gap-3 md:col-span-2 rounded-lg border border-outline-variant/35 bg-surface-container-low p-4 md:p-5">
                    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                        <div>
                            <h3 class="text-sm font-semibold text-on-surface">Colores propios de tu marca</h3>
                            <p class="mt-1 text-xs leading-5 text-on-surface-variant">Usa el selector o escribe el código HEX exacto. Los cambios se reflejan en la vista previa y el cargador.</p>
                        </div>
                        <button type="button" data-reset-brand-colors class="inline-flex min-h-9 items-center justify-center rounded border border-outline-variant/50 bg-surface-container-lowest px-3 text-xs font-semibold text-on-surface transition-colors hover:bg-surface-container">
                            Usar colores de la paleta
                        </button>
                    </div>

                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        @foreach ([
                            'color_primario' => ['label' => 'Color principal', 'value' => $previewTheme['primary']],
                            'color_acento' => ['label' => 'Color de acento', 'value' => $previewTheme['secondary']],
                        ] as $field => $color)
                            @php $colorValue = old($field, $ajustes->{$field} ?: $color['value']); @endphp
                            <div class="flex items-center gap-3 rounded-lg border border-outline-variant/35 bg-surface-container-lowest p-3">
                                <input
                                    id="{{ $field }}_picker"
                                    type="color"
                                    value="{{ $colorValue }}"
                                    aria-label="Selector de {{ mb_strtolower($color['label']) }}"
                                    class="h-11 w-12 shrink-0 cursor-pointer rounded border-0 bg-transparent p-0.5"
                                />
                                <div class="min-w-0 flex-1">
                                    <label for="{{ $field }}" class="block text-[11px] font-semibold uppercase tracking-[0.08em] text-on-surface-variant">{{ $color['label'] }}</label>
                                    <input
                                        id="{{ $field }}"
                                        name="{{ $field }}"
                                        type="text"
                                        required
                                        value="{{ $colorValue }}"
                                        pattern="#[0-9A-Fa-f]{6}"
                                        maxlength="7"
                                        spellcheck="false"
                                        autocomplete="off"
                                        aria-describedby="{{ $field }}-help"
                                        class="mt-1 h-9 w-full rounded border border-outline-variant/50 bg-surface-container-low px-2.5 font-mono text-sm uppercase text-on-surface focus:border-secondary focus:outline-none focus:ring-2 focus:ring-secondary/20"
                                    />
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="flex flex-col gap-2">
                    <label for="estilo_tarjetas" class="text-[11px] font-semibold uppercase tracking-[0.08em] text-on-surface-variant">Estilo de tarjetas de producto</label>
                    <select id="estilo_tarjetas" name="estilo_tarjetas" required class="h-11 rounded border border-outline-variant/50 bg-surface-container-low px-3 text-sm text-on-surface focus:border-secondary focus:outline-none focus:ring-2 focus:ring-secondary/20">
                        @foreach ($cardStyles as $key => $label)
                            <option value="{{ $key }}" @selected(old('estilo_tarjetas', $ajustes->estilo_tarjetas ?? 'editorial') === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                    <p class="text-xs leading-5 text-on-surface-variant">Editorial, esquinas suaves o una presentación compacta para mostrar más productos.</p>
                </div>

                <div class="flex flex-col gap-2">
                    <label for="estilo_navbar" class="text-[11px] font-semibold uppercase tracking-[0.08em] text-on-surface-variant">Estilo de navegación</label>
                    <select id="estilo_navbar" name="estilo_navbar" required class="h-11 rounded border border-outline-variant/50 bg-surface-container-low px-3 text-sm text-on-surface focus:border-secondary focus:outline-none focus:ring-2 focus:ring-secondary/20">
                        @foreach ($navbarStyles as $key => $label)
                            <option value="{{ $key }}" @selected(old('estilo_navbar', $ajustes->estilo_navbar ?? 'classic') === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                    <p class="text-xs leading-5 text-on-surface-variant">Elige una barra clásica, con la marca centrada en pantallas grandes o de contraste oscuro.</p>
                </div>

                <div class="md:col-span-2 rounded-xl border border-outline-variant/40 bg-surface-container-low p-4 md:p-5">
                    <div class="mb-4 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                        <div>
                            <h3 class="font-serif text-lg font-medium text-on-surface">Vista previa en vivo</h3>
                            <p class="mt-1 text-xs leading-5 text-on-surface-variant">Los cambios se reflejan aquí antes de guardarlos.</p>
                        </div>
                        <a href="{{ route('catalogo.index') }}" target="_blank" rel="noopener noreferrer" class="inline-flex min-h-10 items-center justify-center rounded border border-outline-variant/50 bg-surface-container-lowest px-4 text-xs font-semibold text-on-surface transition-colors hover:bg-surface-container">
                            Abrir tienda publicada
                            <span class="material-symbols-outlined ml-2 text-base" aria-hidden="true">open_in_new</span>
                        </a>
                    </div>

                    <div
                        id="brand-preview"
                        class="brand-preview overflow-hidden rounded-lg border border-outline-variant/35 bg-surface-container-lowest"
                        data-card-style="{{ $ajustes->estilo_tarjetas ?? 'editorial' }}"
                        style="--preview-primary: {{ $previewTheme['primary'] }}; --preview-on-primary: {{ $previewTheme['on_primary'] }}; --preview-secondary: {{ $previewTheme['secondary'] }}; --preview-surface: {{ $previewTheme['surface'] }}; --preview-surface-low: {{ $previewTheme['surface_container_low'] }}; --preview-surface-lowest: {{ $previewTheme['surface_container_lowest'] }}; --preview-on-surface: {{ $previewTheme['on_surface'] }}; --preview-on-surface-variant: {{ $previewTheme['on_surface_variant'] }}; --preview-outline: {{ $previewTheme['outline_variant'] }};"
                    >
                        <div class="flex items-center justify-between border-b border-black/5 bg-white px-3 py-2 text-[10px] text-stone-500">
                            <span aria-hidden="true" class="flex gap-1"><i class="h-2 w-2 rounded-full bg-[#df8f85]"></i><i class="h-2 w-2 rounded-full bg-[#e6c46b]"></i><i class="h-2 w-2 rounded-full bg-[#94b58a]"></i></span>
                            <span>Vista previa de tu tienda</span>
                            <span class="w-8"></span>
                        </div>
                        <header id="preview-navbar" class="brand-preview-navbar" data-navbar-style="{{ $ajustes->estilo_navbar ?? 'classic' }}">
                            <div class="brand-preview-identity">
                                @if ($savedLogoUrl)
                                    <img id="brand-preview-logo" src="{{ $savedLogoUrl }}" alt="" class="brand-preview-logo" />
                                @else
                                    <img id="brand-preview-logo" src="" alt="" class="brand-preview-logo" hidden />
                                @endif
                                <span id="brand-preview-mark" class="brand-preview-mark" @if ($savedLogoUrl) hidden @endif aria-hidden="true">{{ mb_strtoupper(mb_substr($ajustes->nombre_comercial, 0, 1)) }}</span>
                                <span id="brand-preview-name">{{ $ajustes->nombre_comercial }}</span>
                            </div>
                            <nav class="brand-preview-links" aria-label="Vista previa de navegación">
                                <span>Catálogo</span>
                                <span>Nosotros</span>
                            </nav>
                            <span class="brand-preview-action">Ver catálogo</span>
                        </header>
                        <div class="brand-preview-content">
                            <div class="mb-4">
                                <span class="text-[9px] font-semibold uppercase tracking-[0.14em] text-secondary">Nueva colección</span>
                                <h4 id="brand-preview-heading" class="mt-1 font-serif text-lg font-semibold text-on-surface">{{ $ajustes->nombre_comercial }}</h4>
                                <p class="text-xs text-on-surface-variant">Piezas seleccionadas para una ocasión especial.</p>
                            </div>
                            <article id="brand-preview-card" class="brand-preview-card" data-card-style="{{ $ajustes->estilo_tarjetas ?? 'editorial' }}">
                                <div class="brand-preview-photo" aria-hidden="true">
                                    <span class="material-symbols-outlined text-4xl">checkroom</span>
                                    <span class="absolute left-2 top-2 rounded bg-white/90 px-2 py-1 text-[9px] font-semibold uppercase tracking-wide">Talla M</span>
                                </div>
                                <div class="flex flex-1 flex-col justify-between gap-3 p-3">
                                    <div>
                                        <h5 class="font-serif text-sm font-medium text-on-surface">Prenda de ejemplo</h5>
                                        <p class="mt-1 text-[11px] text-on-surface-variant">Seda natural</p>
                                    </div>
                                    <div class="flex items-center justify-between gap-2">
                                        <span class="text-xs font-semibold text-on-surface">$180.000 <span class="font-normal text-on-surface-variant">/ día</span></span>
                                        <span class="rounded bg-primary px-2.5 py-1.5 text-[9px] font-semibold text-on-primary">Ver prenda</span>
                                    </div>
                                </div>
                            </article>
                            <div class="brand-preview-loader-preview" aria-label="Vista previa del cargador de página">
                                <div class="flex min-w-0 items-center gap-3">
                                    @if ($savedLogoUrl)
                                        <img id="brand-preview-loader-logo" src="{{ $savedLogoUrl }}" alt="" class="brand-preview-loader-logo" />
                                    @else
                                        <img id="brand-preview-loader-logo" src="" alt="" class="brand-preview-loader-logo" hidden />
                                    @endif
                                    <span id="brand-preview-loader-mark" class="brand-preview-mark" @if ($savedLogoUrl) hidden @endif aria-hidden="true">{{ mb_strtoupper(mb_substr($ajustes->nombre_comercial, 0, 1)) }}</span>
                                    <div class="min-w-0 flex-1">
                                        <p id="brand-preview-loader-label" class="truncate text-xs font-semibold text-on-surface">Cargando {{ $ajustes->nombre_comercial }}...</p>
                                        <div class="brand-preview-loader-track" aria-hidden="true"><span></span></div>
                                    </div>
                                </div>
                                <div class="brand-preview-loader-skeletons" aria-hidden="true">
                                    <span class="brand-preview-loader-skeleton"></span>
                                    <span class="brand-preview-loader-skeleton"></span>
                                    <span class="brand-preview-loader-skeleton"></span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <p id="brand-preview-announcement" class="sr-only" aria-live="polite"></p>
                </div>
            </div>
        </section>

        <section class="bg-surface-container-lowest rounded-lg p-6 md:p-8 shadow-sm border border-outline-variant/25 flex flex-col gap-5">
            <h2 class="font-serif text-xl font-medium text-on-surface pb-3 border-b border-outline-variant/35">
                Reglas de Alquiler
            </h2>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
                <div class="flex flex-col gap-1.5">
                    <label for="porcentaje_anticipo" class="text-[11px] font-semibold uppercase tracking-[0.08em] text-on-surface-variant">
                        Anticipo (%)
                    </label>
                    <input
                        id="porcentaje_anticipo"
                        name="porcentaje_anticipo"
                        type="number"
                        required
                        min="10"
                        max="100"
                        value="{{ old('porcentaje_anticipo', $ajustes->porcentaje_anticipo) }}"
                        class="h-11 px-3.5 rounded bg-surface-container-low text-[13px] text-on-surface tabular-nums focus:outline-none focus:ring-1 focus:ring-secondary"
                    />
                </div>

                <div class="flex flex-col gap-1.5">
                    <label for="dias_alquiler_sugeridos" class="text-[11px] font-semibold uppercase tracking-[0.08em] text-on-surface-variant">
                        Días sugeridos
                    </label>
                    <input
                        id="dias_alquiler_sugeridos"
                        name="dias_alquiler_sugeridos"
                        type="number"
                        required
                        min="1"
                        max="14"
                        value="{{ old('dias_alquiler_sugeridos', $ajustes->dias_alquiler_sugeridos) }}"
                        class="h-11 px-3.5 rounded bg-surface-container-low text-[13px] text-on-surface tabular-nums focus:outline-none focus:ring-1 focus:ring-secondary"
                    />
                </div>

                <div class="flex flex-col gap-1.5">
                    <label for="duracion_cita_minutos" class="text-[11px] font-semibold uppercase tracking-[0.08em] text-on-surface-variant">
                        Duración cita (min)
                    </label>
                    <input
                        id="duracion_cita_minutos"
                        name="duracion_cita_minutos"
                        type="number"
                        required
                        min="15"
                        max="180"
                        value="{{ old('duracion_cita_minutos', $ajustes->duracion_cita_minutos) }}"
                        class="h-11 px-3.5 rounded bg-surface-container-low text-[13px] text-on-surface tabular-nums focus:outline-none focus:ring-1 focus:ring-secondary"
                    />
                </div>
            </div>
        </section>

        <section class="flex flex-col gap-5 rounded-lg border border-outline-variant/25 bg-surface-container-lowest p-6 shadow-sm md:p-8">
            <div class="border-b border-outline-variant/35 pb-3">
                <h2 class="font-serif text-xl font-medium text-on-surface">Cookies y privacidad</h2>
                <p class="mt-1 text-sm text-on-surface-variant">Configura las categorías opcionales que tu sitio ofrece a sus visitantes.</p>
            </div>

            <div class="rounded-lg border border-outline-variant/30 bg-surface-container-low p-4">
                <div class="flex flex-col gap-2 sm:flex-row sm:items-start sm:justify-between">
                    <div>
                        <h3 class="text-sm font-semibold text-on-surface">Cookies necesarias</h3>
                        <p class="mt-1 text-xs leading-5 text-on-surface-variant">Mantienen la sesión, la seguridad y el funcionamiento del carrito. Siempre están activas y no se pueden deshabilitar.</p>
                    </div>
                    <span class="inline-flex min-h-8 shrink-0 items-center rounded-full bg-primary/10 px-3 text-xs font-semibold text-primary">Siempre activas</span>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                <label for="cookies_analitica" class="flex cursor-pointer items-start gap-3 rounded-lg border border-outline-variant/35 p-4">
                    <input id="cookies_analitica" name="cookies_analitica" type="checkbox" value="1" @checked(old('cookies_analitica', $ajustes->cookies_analitica ?? false)) class="mt-0.5 h-4 w-4 shrink-0 accent-primary" />
                    <span>
                        <span class="block text-sm font-semibold text-on-surface">Analítica</span>
                        <span class="mt-1 block text-xs leading-5 text-on-surface-variant">Ofrece al visitante la opción de permitir medición de uso. No se carga analítica sin consentimiento.</span>
                    </span>
                </label>

                <label for="cookies_marketing" class="flex cursor-pointer items-start gap-3 rounded-lg border border-outline-variant/35 p-4">
                    <input id="cookies_marketing" name="cookies_marketing" type="checkbox" value="1" @checked(old('cookies_marketing', $ajustes->cookies_marketing ?? false)) class="mt-0.5 h-4 w-4 shrink-0 accent-primary" />
                    <span>
                        <span class="block text-sm font-semibold text-on-surface">Marketing</span>
                        <span class="mt-1 block text-xs leading-5 text-on-surface-variant">Ofrece al visitante la opción de permitir cookies publicitarias. Permanecen desactivadas hasta que acepte.</span>
                    </span>
                </label>
            </div>

            <div class="flex flex-col gap-1.5">
                <label for="url_politica_privacidad" class="text-[11px] font-semibold uppercase tracking-[0.08em] text-on-surface-variant">Enlace a política de privacidad o cookies (opcional)</label>
                <input id="url_politica_privacidad" name="url_politica_privacidad" type="url" value="{{ old('url_politica_privacidad', $ajustes->url_politica_privacidad) }}" placeholder="https://tuempresa.com/privacidad" class="h-11 rounded border border-outline-variant/50 bg-surface-container-low px-3 text-sm text-on-surface focus:border-secondary focus:outline-none focus:ring-2 focus:ring-secondary/20" />
            </div>

            <p class="text-xs leading-5 text-on-surface-variant">GalaSoft solo gestiona las preferencias de consentimiento; no instala herramientas de analítica ni publicidad. Cualquier integración futura debe respetar estas preferencias.</p>
        </section>

        @can('gestionar-usuarios')
            <section class="flex flex-col gap-4 rounded-lg border border-outline-variant/25 bg-surface-container-lowest p-6 shadow-sm sm:flex-row sm:items-center sm:justify-between md:p-8">
                <div>
                    <h2 class="font-serif text-xl font-medium text-on-surface">Permisos del equipo</h2>
                    <p class="mt-1 text-sm text-on-surface-variant">Controla qué áreas de la tienda puede consultar y administrar cada rol.</p>
                </div>
                <a href="{{ route('usuarios.roles') }}" class="inline-flex min-h-11 shrink-0 items-center justify-center rounded bg-primary px-5 text-xs font-semibold text-on-primary transition-colors hover:bg-primary-container">
                    Administrar roles y permisos
                </a>
            </section>
        @endcan

        <div class="flex justify-end">
            <button
                type="submit"
                class="px-6 py-2.5 rounded bg-primary text-on-primary text-xs font-semibold tracking-[0.06em] hover:bg-primary-container transition-colors cursor-pointer"
            >
                Guardar Ajustes
            </button>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    (() => {
        const preview = document.getElementById('brand-preview');
        if (!preview) return;

        const themeSelect = document.getElementById('tema');
        const primaryColorInput = document.getElementById('color_primario');
        const primaryColorPicker = document.getElementById('color_primario_picker');
        const accentColorInput = document.getElementById('color_acento');
        const accentColorPicker = document.getElementById('color_acento_picker');
        const cardStyleSelect = document.getElementById('estilo_tarjetas');
        const navbarStyleSelect = document.getElementById('estilo_navbar');
        const brandNameInput = document.getElementById('nombre_comercial');
        const logoInput = document.getElementById('logo');
        const removeLogoInput = document.getElementById('eliminar_logo');
        const logoImage = document.getElementById('brand-preview-logo');
        const loaderLogoImage = document.getElementById('brand-preview-loader-logo');
        const brandMark = document.getElementById('brand-preview-mark');
        const loaderBrandMark = document.getElementById('brand-preview-loader-mark');
        const previewName = document.getElementById('brand-preview-name');
        const previewHeading = document.getElementById('brand-preview-heading');
        const loaderLabel = document.getElementById('brand-preview-loader-label');
        const previewNavbar = document.getElementById('preview-navbar');
        const previewCard = document.getElementById('brand-preview-card');
        const announcement = document.getElementById('brand-preview-announcement');
        const themes = @js($brandThemes);
        const savedLogo = @js($savedLogoUrl);
        let previewLogoUrl = null;

        function contrastingTextColor(hex) {
            const channels = hex.slice(1).match(/.{2}/g).map((channel) => {
                const value = parseInt(channel, 16) / 255;
                return value <= 0.04045 ? value / 12.92 : ((value + 0.055) / 1.055) ** 2.4;
            });
            const luminance = 0.2126 * channels[0] + 0.7152 * channels[1] + 0.0722 * channels[2];
            return 1.05 / (luminance + 0.05) >= (luminance + 0.05) / 0.05 ? '#ffffff' : '#1f2937';
        }

        function updatePreviewColors() {
            const primary = primaryColorInput.value;
            const accent = accentColorInput.value;
            if (!/^#[0-9A-Fa-f]{6}$/.test(primary) || !/^#[0-9A-Fa-f]{6}$/.test(accent)) return;

            preview.style.setProperty('--preview-primary', primary);
            preview.style.setProperty('--preview-on-primary', contrastingTextColor(primary));
            preview.style.setProperty('--preview-secondary', accent);
        }

        function updateTheme() {
            const theme = themes[themeSelect.value];
            if (!theme) return;

            primaryColorInput.value = theme.primary;
            primaryColorPicker.value = theme.primary;
            accentColorInput.value = theme.secondary;
            accentColorPicker.value = theme.secondary;
            preview.style.setProperty('--preview-surface', theme.surface);
            preview.style.setProperty('--preview-surface-low', theme.surface_container_low);
            preview.style.setProperty('--preview-surface-lowest', theme.surface_container_lowest);
            preview.style.setProperty('--preview-on-surface', theme.on_surface);
            preview.style.setProperty('--preview-on-surface-variant', theme.on_surface_variant);
            preview.style.setProperty('--preview-outline', theme.outline_variant);
            updatePreviewColors();
            announcement.textContent = `Paleta de ${theme.name} aplicada a la vista previa.`;
        }

        function updateCardStyle() {
            preview.dataset.cardStyle = cardStyleSelect.value;
            previewCard.dataset.cardStyle = cardStyleSelect.value;
            announcement.textContent = `Estilo de tarjetas ${cardStyleSelect.options[cardStyleSelect.selectedIndex].text} aplicado a la vista previa.`;
        }

        function updateNavbarStyle() {
            previewNavbar.dataset.navbarStyle = navbarStyleSelect.value;
            announcement.textContent = `Estilo de navegación ${navbarStyleSelect.options[navbarStyleSelect.selectedIndex].text} aplicado a la vista previa.`;
        }

        function updateBrandName() {
            const name = brandNameInput.value.trim() || 'Nombre de tu marca';
            previewName.textContent = name;
            previewHeading.textContent = name;
            loaderLabel.textContent = `Cargando ${name}...`;
            brandMark.textContent = Array.from(name)[0].toLocaleUpperCase('es');
            loaderBrandMark.textContent = Array.from(name)[0].toLocaleUpperCase('es');
            announcement.textContent = `Nombre de marca actualizado a ${name}.`;
        }

        function updateLogo() {
            const selectedLogo = logoInput.files[0];
            const showSavedLogo = !selectedLogo && savedLogo && !removeLogoInput?.checked;
            const previewImages = [logoImage, loaderLogoImage];
            const previewMarks = [brandMark, loaderBrandMark];

            if (previewLogoUrl) {
                URL.revokeObjectURL(previewLogoUrl);
                previewLogoUrl = null;
            }

            if (selectedLogo) {
                previewLogoUrl = URL.createObjectURL(selectedLogo);
                previewImages.forEach((image) => {
                    image.src = previewLogoUrl;
                    image.hidden = false;
                });
                previewMarks.forEach((mark) => { mark.hidden = true; });
                announcement.textContent = 'Logotipo seleccionado; se mostrará al guardar los ajustes.';
            } else if (showSavedLogo) {
                previewImages.forEach((image) => {
                    image.src = savedLogo;
                    image.hidden = false;
                });
                previewMarks.forEach((mark) => { mark.hidden = true; });
            } else {
                previewImages.forEach((image) => {
                    image.removeAttribute('src');
                    image.hidden = true;
                });
                previewMarks.forEach((mark) => { mark.hidden = false; });
                announcement.textContent = 'Vista previa con la inicial de la marca.';
            }
        }

        themeSelect.addEventListener('change', updateTheme);
        document.querySelector('[data-reset-brand-colors]')?.addEventListener('click', updateTheme);
        primaryColorPicker.addEventListener('input', () => {
            primaryColorInput.value = primaryColorPicker.value;
            updatePreviewColors();
        });
        accentColorPicker.addEventListener('input', () => {
            accentColorInput.value = accentColorPicker.value;
            updatePreviewColors();
        });
        primaryColorInput.addEventListener('input', () => {
            if (/^#[0-9A-Fa-f]{6}$/.test(primaryColorInput.value)) {
                primaryColorPicker.value = primaryColorInput.value;
                updatePreviewColors();
            }
        });
        accentColorInput.addEventListener('input', () => {
            if (/^#[0-9A-Fa-f]{6}$/.test(accentColorInput.value)) {
                accentColorPicker.value = accentColorInput.value;
                updatePreviewColors();
            }
        });
        cardStyleSelect.addEventListener('change', updateCardStyle);
        navbarStyleSelect.addEventListener('change', updateNavbarStyle);
        brandNameInput.addEventListener('input', updateBrandName);
        logoInput.addEventListener('change', updateLogo);
        removeLogoInput?.addEventListener('change', updateLogo);
        window.addEventListener('beforeunload', () => {
            if (previewLogoUrl) URL.revokeObjectURL(previewLogoUrl);
        }, { once: true });

        updateBrandName();
        updateLogo();
    })();
</script>
@endpush
