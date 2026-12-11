@extends('layouts.marketing')

@section('title', 'GalaSoft — Recuperar contraseña')
@section('description', 'Solicita un enlace para restablecer la contraseña de tu cuenta de equipo en GalaSoft.')

@section('content')
@php
    $empresasDisponibles = collect(session('empresasDisponibles', []));
    $oldEmpresa = old('empresa');
@endphp

<section class="mx-auto max-w-xl px-5 py-12 sm:px-8 sm:py-16">
    <div class="rounded-3xl border border-black/5 bg-white p-6 shadow-xl shadow-[#372b27]/5 sm:p-9">
        <span class="text-xs font-bold uppercase tracking-[.17em] text-[#8b6759]">Acceso de equipo</span>
        <h1 class="mt-2 font-serif text-3xl font-semibold tracking-tight text-[#282321]">Recuperar contraseña</h1>
        <p class="mt-3 text-sm leading-6 text-[#67615d]">
            Escribe el correo de tu cuenta de administrador o empleado. Si el mismo correo está asociado a varias empresas, indica a cuál perteneces para enviarte el enlace correcto.
        </p>

        <form action="{{ route('platform.password.email') }}" method="POST" class="mt-8 flex flex-col gap-5">
            @csrf

            <div class="flex flex-col gap-1.5">
                <label for="email" class="text-xs font-semibold uppercase tracking-wide text-[#514843]">Correo electrónico</label>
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
                    class="min-h-12 rounded-lg border border-[#ded7d1] bg-[#fbfaf8] px-4 text-sm text-[#282321] focus:border-[#8b6759] focus:outline-none focus:ring-2 focus:ring-[#8b6759]/15"
                />
                @error('email')
                    <span id="email-error" class="text-xs font-medium text-red-700">{{ $message }}</span>
                @enderror
            </div>

            <div class="flex flex-col gap-1.5">
                @if ($empresasDisponibles->isNotEmpty())
                    <label for="empresa" class="text-xs font-semibold uppercase tracking-wide text-[#514843]">Identificador de empresa</label>
                    <select
                        id="empresa"
                        name="empresa"
                        required
                        aria-describedby="empresa-help"
                        @error('empresa') aria-invalid="true" @enderror
                        class="min-h-12 rounded-lg border border-[#ded7d1] bg-[#fbfaf8] px-4 text-sm text-[#282321] focus:border-[#8b6759] focus:outline-none focus:ring-2 focus:ring-[#8b6759]/15"
                    >
                        <option value="">Selecciona tu empresa</option>
                        @foreach ($empresasDisponibles as $empresa)
                            <option value="{{ $empresa['slug'] }}" @selected($oldEmpresa === $empresa['slug'])>
                                {{ $empresa['nombre'] }} ({{ $empresa['slug'] }})
                            </option>
                        @endforeach
                    </select>
                    <span id="empresa-help" class="text-xs leading-5 text-[#77716c]">Tu correo está asociado a estas empresas. Selecciona una para enviarte el enlace correcto.</span>
                @else
                    <label for="empresa" class="text-xs font-semibold uppercase tracking-wide text-[#514843]">Identificador de empresa <span class="font-normal normal-case tracking-normal text-[#77716c]">(opcional)</span></label>
                    <input
                        id="empresa"
                        name="empresa"
                        type="text"
                        value="{{ $oldEmpresa }}"
                        autocomplete="organization"
                        aria-describedby="empresa-help"
                        @error('empresa') aria-invalid="true" @enderror
                        class="min-h-12 rounded-lg border border-[#ded7d1] bg-[#fbfaf8] px-4 text-sm text-[#282321] focus:border-[#8b6759] focus:outline-none focus:ring-2 focus:ring-[#8b6759]/15"
                    />
                    <span id="empresa-help" class="text-xs leading-5 text-[#77716c]">Solo es necesario si el mismo correo está asociado a más de una empresa.</span>
                @endif
                @error('empresa')
                    <span id="empresa-error" class="text-xs font-medium text-red-700">{{ $message }}</span>
                @enderror
            </div>

            <button type="submit" class="min-h-12 rounded-lg bg-[#292321] px-5 text-sm font-semibold text-white transition hover:bg-[#493b37]">
                Enviar enlace de recuperación
            </button>
        </form>

        <p class="mt-6 border-t border-[#eee9e4] pt-5 text-sm text-[#67615d]">
            <a href="{{ route('platform.login') }}" class="font-semibold text-[#76564b] underline">Volver al inicio de sesión</a>
        </p>
    </div>
</section>
@endsection
