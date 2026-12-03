@extends('layouts.app')

@section('title', $accountType === 'cliente' ? 'GalaSoft — Acceso de clientes' : 'GalaSoft — Acceso del atelier')

@section('content')
<section class="mx-auto max-w-md bg-surface-container-lowest rounded-lg p-6 md:p-8 shadow-sm border border-outline-variant/25">
    <span class="text-[11px] font-semibold uppercase text-secondary tracking-[0.12em]">
        {{ $accountType === 'cliente' ? 'Área de clientes' : 'Acceso del atelier' }}
    </span>
    <h1 class="font-serif text-[28px] leading-[1.25] font-semibold text-on-surface mt-1">
        {{ $accountType === 'cliente' ? 'Acceso de clientes' : 'Acceso de personal' }}
    </h1>
    <p class="text-sm text-on-surface-variant mt-2">
        @if ($accountType === 'cliente')
            Inicia sesión con la cuenta de cliente que te proporcionó el atelier.
        @else
            Accede con tu cuenta de administrador o de modista/sastre.
        @endif
    </p>

    <form action="{{ $accountType === 'cliente' ? route('cliente.login.store') : route('login.store') }}" method="POST" class="mt-6 flex flex-col gap-4">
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
                @if ($accountType === 'atelier') autofocus @endif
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

    <p class="mt-5 text-center text-sm text-on-surface-variant">
        @if ($accountType === 'cliente')
            ¿Eres parte del personal?
            <a href="{{ route('login') }}" class="font-semibold text-secondary underline">Acceso del atelier</a>
        @else
            ¿Tienes una cuenta de cliente?
            <a href="{{ route('cliente.login') }}" class="font-semibold text-secondary underline">Acceso de clientes</a>
        @endif
    </p>
</section>
@endsection
