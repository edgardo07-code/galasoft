@extends('layouts.app')

@section('title', 'GalaSoft — Iniciar sesión')

@section('content')
<section class="mx-auto max-w-md bg-surface-container-lowest rounded-lg p-6 md:p-8 shadow-sm border border-outline-variant/25">
    <span class="text-[11px] font-semibold uppercase text-secondary tracking-[0.12em]">
        Acceso a GalaSoft
    </span>
    <h1 class="font-serif text-[28px] leading-[1.25] font-semibold text-on-surface mt-1">
        Iniciar sesión
    </h1>
    <p class="text-sm text-on-surface-variant mt-2">
        Accede con tu cuenta de administrador, empleado o cliente.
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
</section>
@endsection
