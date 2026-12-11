@extends('layouts.app')

@php
    $storeBrandName = $ajustesAtelier?->nombre_comercial ?? $atelierNombre ?? 'Tienda';
    $platformLoginUrl = rtrim((string) config('app.url'), '/').route('platform.login', [], false);
@endphp

@section('title', $storeBrandName.' — Acceso de clientes')

@section('content')
<section class="mx-auto max-w-md bg-surface-container-lowest rounded-lg p-6 md:p-8 shadow-sm border border-outline-variant/25">
    <span class="text-[11px] font-semibold uppercase text-secondary tracking-[0.12em]">
        Acceso de clientes
    </span>
    <h1 class="font-serif text-[28px] leading-[1.25] font-semibold text-on-surface mt-1">
        Iniciar sesión
    </h1>
    <p class="text-sm text-on-surface-variant mt-2">
        Inicia sesión en {{ $storeBrandName }} para gestionar tu carrito y consultar tus pedidos.
    </p>

    <form action="{{ route('login.store') }}" method="POST" class="mt-6 flex flex-col gap-4">
        @csrf
        <div class="flex flex-col gap-1.5">
            <label for="email" class="text-[11px] font-semibold uppercase tracking-[0.08em] text-on-surface-variant">
                Correo electrónico
            </label>
            <input
                id="email"
                name="email"
                type="email"
                value="{{ old('email') }}"
                autocomplete="username"
                required
                autofocus
                class="h-11 px-3.5 rounded bg-surface-container-low text-[13px] text-on-surface focus:outline-none focus:ring-1 focus:ring-secondary"
            />
        </div>
        <div class="flex flex-col gap-1.5">
            <label for="password" class="text-[11px] font-semibold uppercase tracking-[0.08em] text-on-surface-variant">
                Contraseña
            </label>
            <input
                id="password"
                name="password"
                type="password"
                autocomplete="current-password"
                required
                class="h-11 px-3.5 rounded bg-surface-container-low text-[13px] text-on-surface focus:outline-none focus:ring-1 focus:ring-secondary"
            />
        </div>
        <button
            type="submit"
            class="h-11 px-5 rounded bg-primary text-on-primary text-xs font-semibold tracking-[0.06em] hover:bg-primary-container transition-colors cursor-pointer"
        >
            Iniciar sesión
        </button>
    </form>
    <p class="text-sm text-on-surface-variant mt-4 text-right">
        <a href="{{ route('password.request') }}" class="font-semibold text-secondary underline">¿Olvidaste tu contraseña?</a>
    </p>
    <p class="text-sm text-on-surface-variant mt-5">
        ¿Aún no tienes cuenta? <a href="{{ route('register') }}" class="font-semibold text-secondary underline">Regístrate como cliente</a>
    </p>
    <p class="text-sm text-on-surface-variant mt-2">
        ¿Trabajas en esta empresa? <a href="{{ $platformLoginUrl }}" class="font-semibold text-secondary underline">Accede al panel de GalaSoft</a>
    </p>
</section>
@endsection
