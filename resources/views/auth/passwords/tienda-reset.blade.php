@extends('layouts.app')

@php
    $storeBrandName = $ajustesAtelier?->nombre_comercial ?? $atelierNombre ?? 'la tienda';
@endphp

@section('title', 'Nueva contraseña — '.$storeBrandName)

@section('content')
<section class="mx-auto max-w-md bg-surface-container-lowest rounded-lg p-6 md:p-8 shadow-sm border border-outline-variant/25">
    <span class="text-[11px] font-semibold uppercase text-secondary tracking-[0.12em]">
        Acceso de clientes
    </span>
    <h1 class="font-serif text-[28px] leading-[1.25] font-semibold text-on-surface mt-1">
        Crea una nueva contraseña
    </h1>
    <p class="text-sm text-on-surface-variant mt-2">
        Cuenta: <span class="font-semibold text-on-surface">{{ $user->email }}</span>. La nueva contraseña debe tener al menos 12 caracteres e incluir mayúsculas, minúsculas, números y símbolos.
    </p>

    <form action="{{ route('password.store', ['user' => $user->getRouteKey(), 'token' => $token]) }}" method="POST" class="mt-6 flex flex-col gap-4">
        @csrf
        <div class="flex flex-col gap-1.5">
            <label for="password" class="text-[11px] font-semibold uppercase tracking-[0.08em] text-on-surface-variant">
                Nueva contraseña
            </label>
            <input
                id="password"
                name="password"
                type="password"
                autocomplete="new-password"
                minlength="12"
                required
                autofocus
                @error('password') aria-invalid="true" aria-describedby="password-error" @enderror
                class="h-11 px-3.5 rounded bg-surface-container-low text-[13px] text-on-surface focus:outline-none focus:ring-1 focus:ring-secondary"
            />
            @error('password')
                <p id="password-error" class="text-xs font-medium text-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex flex-col gap-1.5">
            <label for="password_confirmation" class="text-[11px] font-semibold uppercase tracking-[0.08em] text-on-surface-variant">
                Confirmar nueva contraseña
            </label>
            <input
                id="password_confirmation"
                name="password_confirmation"
                type="password"
                autocomplete="new-password"
                minlength="12"
                required
                @error('password_confirmation') aria-invalid="true" aria-describedby="password_confirmation-error" @enderror
                class="h-11 px-3.5 rounded bg-surface-container-low text-[13px] text-on-surface focus:outline-none focus:ring-1 focus:ring-secondary"
            />
            @error('password_confirmation')
                <p id="password_confirmation-error" class="text-xs font-medium text-error">{{ $message }}</p>
            @enderror
        </div>

        <button
            type="submit"
            class="h-11 px-5 rounded bg-primary text-on-primary text-xs font-semibold tracking-[0.06em] hover:bg-primary-container transition-colors cursor-pointer"
        >
            Guardar nueva contraseña
        </button>
    </form>

    <p class="text-sm text-on-surface-variant mt-5">
        <a href="{{ route('login') }}" class="font-semibold text-secondary underline">Volver al inicio de sesión</a>
    </p>
</section>
@endsection
