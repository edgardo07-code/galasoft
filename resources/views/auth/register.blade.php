@extends('layouts.app')

@section('title', 'GalaSoft — Crear cuenta de cliente')

@section('content')
<section class="mx-auto max-w-md bg-surface-container-lowest rounded-lg p-6 md:p-8 shadow-sm border border-outline-variant/25">
    <span class="text-[11px] font-semibold uppercase text-secondary tracking-[0.12em]">
        Cuenta de cliente
    </span>
    <h1 class="font-serif text-[28px] leading-[1.25] font-semibold text-on-surface mt-1">
        Crear cuenta
    </h1>
    <p class="text-sm text-on-surface-variant mt-2">
        Regístrate para guardar tu carrito y consultar tus pedidos.
    </p>

    <form action="{{ route('register.store') }}" method="POST" class="mt-6 flex flex-col gap-4">
        @csrf
        <div class="flex flex-col gap-1.5">
            <label for="name" class="text-[11px] font-semibold uppercase tracking-[0.08em] text-on-surface-variant">Nombre completo</label>
            <input id="name" name="name" type="text" value="{{ old('name') }}" autocomplete="name" maxlength="150" required autofocus class="h-11 px-3.5 rounded bg-surface-container-low text-[13px] text-on-surface focus:outline-none focus:ring-1 focus:ring-secondary" />
        </div>
        <div class="flex flex-col gap-1.5">
            <label for="email" class="text-[11px] font-semibold uppercase tracking-[0.08em] text-on-surface-variant">Correo electrónico</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" maxlength="150" required class="h-11 px-3.5 rounded bg-surface-container-low text-[13px] text-on-surface focus:outline-none focus:ring-1 focus:ring-secondary" />
        </div>
        <div class="flex flex-col gap-1.5">
            <label for="telefono" class="text-[11px] font-semibold uppercase tracking-[0.08em] text-on-surface-variant">Teléfono (opcional)</label>
            <input id="telefono" name="telefono" type="tel" value="{{ old('telefono') }}" autocomplete="tel" maxlength="25" class="h-11 px-3.5 rounded bg-surface-container-low text-[13px] text-on-surface focus:outline-none focus:ring-1 focus:ring-secondary" />
        </div>
        <div class="flex flex-col gap-1.5">
            <label for="password" class="text-[11px] font-semibold uppercase tracking-[0.08em] text-on-surface-variant">Contraseña</label>
            <input id="password" name="password" type="password" autocomplete="new-password" minlength="12" required class="h-11 px-3.5 rounded bg-surface-container-low text-[13px] text-on-surface focus:outline-none focus:ring-1 focus:ring-secondary" />
            <p class="text-xs text-on-surface-variant">Usa al menos 12 caracteres, con mayúsculas, minúsculas, números y símbolos.</p>
        </div>
        <div class="flex flex-col gap-1.5">
            <label for="password_confirmation" class="text-[11px] font-semibold uppercase tracking-[0.08em] text-on-surface-variant">Confirmar contraseña</label>
            <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" minlength="12" required class="h-11 px-3.5 rounded bg-surface-container-low text-[13px] text-on-surface focus:outline-none focus:ring-1 focus:ring-secondary" />
        </div>
        <button type="submit" class="h-11 px-5 rounded bg-primary text-on-primary text-xs font-semibold tracking-[0.06em] hover:bg-primary-container transition-colors cursor-pointer">
            Crear cuenta
        </button>
    </form>
    <p class="text-sm text-on-surface-variant mt-5">
        ¿Ya tienes cuenta? <a href="{{ route('login') }}" class="font-semibold text-secondary underline">Inicia sesión</a>
    </p>
</section>
@endsection