@extends('layouts.marketing')

@section('title', 'GalaSoft — Nueva contraseña')
@section('description', 'Crea una nueva contraseña para tu cuenta de equipo en GalaSoft.')

@section('content')
<section class="mx-auto max-w-xl px-5 py-12 sm:px-8 sm:py-16">
    <div class="rounded-3xl border border-black/5 bg-white p-6 shadow-xl shadow-[#372b27]/5 sm:p-9">
        <span class="text-xs font-bold uppercase tracking-[.17em] text-[#8b6759]">Acceso de equipo</span>
        <h1 class="mt-2 font-serif text-3xl font-semibold tracking-tight text-[#282321]">Crea una nueva contraseña</h1>
        <p class="mt-3 text-sm leading-6 text-[#67615d]">
            Cuenta: <span class="font-semibold text-[#282321]">{{ $user->email }}</span>. La nueva contraseña debe tener al menos 12 caracteres e incluir mayúsculas, minúsculas, números y símbolos.
        </p>

        <form action="{{ route('platform.password.store', ['user' => $user->getRouteKey(), 'token' => $token]) }}" method="POST" class="mt-8 flex flex-col gap-5">
            @csrf

            <div class="flex flex-col gap-1.5">
                <label for="password" class="text-xs font-semibold uppercase tracking-wide text-[#514843]">Nueva contraseña</label>
                <input
                    id="password"
                    name="password"
                    type="password"
                    autocomplete="new-password"
                    minlength="12"
                    required
                    autofocus
                    @error('password') aria-invalid="true" aria-describedby="password-error" @enderror
                    class="min-h-12 rounded-lg border border-[#ded7d1] bg-[#fbfaf8] px-4 text-sm text-[#282321] focus:border-[#8b6759] focus:outline-none focus:ring-2 focus:ring-[#8b6759]/15"
                />
                @error('password')
                    <span id="password-error" class="text-xs font-medium text-red-700">{{ $message }}</span>
                @enderror
            </div>

            <div class="flex flex-col gap-1.5">
                <label for="password_confirmation" class="text-xs font-semibold uppercase tracking-wide text-[#514843]">Confirmar nueva contraseña</label>
                <input
                    id="password_confirmation"
                    name="password_confirmation"
                    type="password"
                    autocomplete="new-password"
                    minlength="12"
                    required
                    @error('password_confirmation') aria-invalid="true" aria-describedby="password_confirmation-error" @enderror
                    class="min-h-12 rounded-lg border border-[#ded7d1] bg-[#fbfaf8] px-4 text-sm text-[#282321] focus:border-[#8b6759] focus:outline-none focus:ring-2 focus:ring-[#8b6759]/15"
                />
                @error('password_confirmation')
                    <span id="password_confirmation-error" class="text-xs font-medium text-red-700">{{ $message }}</span>
                @enderror
            </div>

            <button type="submit" class="min-h-12 rounded-lg bg-[#292321] px-5 text-sm font-semibold text-white transition hover:bg-[#493b37]">
                Guardar nueva contraseña
            </button>
        </form>

        <p class="mt-6 border-t border-[#eee9e4] pt-5 text-sm text-[#67615d]">
            <a href="{{ route('platform.login') }}" class="font-semibold text-[#76564b] underline">Volver al inicio de sesión</a>
        </p>
    </div>
</section>
@endsection
