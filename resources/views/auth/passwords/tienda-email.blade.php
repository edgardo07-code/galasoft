@extends('layouts.app')

@php
    $storeBrandName = $ajustesAtelier?->nombre_comercial ?? $atelierNombre ?? 'la tienda';
@endphp

@section('title', 'Recuperar contraseña — '.$storeBrandName)

@section('content')
<section class="mx-auto max-w-md bg-surface-container-lowest rounded-lg p-6 md:p-8 shadow-sm border border-outline-variant/25">
    <span class="text-[11px] font-semibold uppercase text-secondary tracking-[0.12em]">
        Acceso de clientes
    </span>
    <h1 class="font-serif text-[28px] leading-[1.25] font-semibold text-on-surface mt-1">
        Recuperar contraseña
    </h1>
    <p class="text-sm text-on-surface-variant mt-2">
        Escribe el correo con el que te registraste en {{ $storeBrandName }}. Te enviaremos un enlace para crear una nueva contraseña.
    </p>

    <form action="{{ route('password.email') }}" method="POST" class="mt-6 flex flex-col gap-4">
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
                aria-describedby="email-error"
                @error('email') aria-invalid="true" @enderror
                class="h-11 px-3.5 rounded bg-surface-container-low text-[13px] text-on-surface focus:outline-none focus:ring-1 focus:ring-secondary"
            />
            @error('email')
                <p id="email-error" class="text-xs font-medium text-error">{{ $message }}</p>
            @enderror
        </div>

        <button
            type="submit"
            class="h-11 px-5 rounded bg-primary text-on-primary text-xs font-semibold tracking-[0.06em] hover:bg-primary-container transition-colors cursor-pointer"
        >
            Enviar enlace de recuperación
        </button>
    </form>

    <p class="text-sm text-on-surface-variant mt-5">
        <a href="{{ route('login') }}" class="font-semibold text-secondary underline">Volver al inicio de sesión</a>
    </p>
</section>
@endsection
