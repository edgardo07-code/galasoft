@extends('layouts.marketing')

@section('title', 'GalaSoft — Acceso para empresas')
@section('description', 'Acceso de administradores y personal de las empresas que usan GalaSoft.')

@section('content')
<section class="mx-auto max-w-xl px-5 py-12 sm:px-8 sm:py-16">
    <div class="rounded-3xl border border-black/5 bg-white p-6 shadow-xl shadow-[#372b27]/5 sm:p-9">
        <span class="text-xs font-bold uppercase tracking-[.17em] text-[#8b6759]">Acceso de equipo</span>
        <h1 class="mt-2 font-serif text-3xl font-semibold tracking-tight text-[#282321]">Ingresa a tu panel</h1>
        <p class="mt-3 text-sm leading-6 text-[#67615d]">
            Este acceso es para administradores y empleados. Los clientes ingresan desde el sitio de la tienda.
        </p>

        <form action="{{ route('platform.login.store') }}" method="POST" class="mt-8 flex flex-col gap-5">
            @csrf
            <div class="flex flex-col gap-1.5">
                <label for="empresa" class="text-xs font-semibold uppercase tracking-wide text-[#514843]">Identificador de empresa <span class="font-normal normal-case tracking-normal text-[#77716c]">(opcional)</span></label>
                <input
                    id="empresa"
                    name="empresa"
                    type="text"
                    value="{{ old('empresa') }}"
                    autocomplete="organization"
                    aria-describedby="empresa-help"
                    class="min-h-12 rounded-lg border border-[#ded7d1] bg-[#fbfaf8] px-4 text-sm text-[#282321] focus:border-[#8b6759] focus:outline-none focus:ring-2 focus:ring-[#8b6759]/15"
                />
                <span id="empresa-help" class="text-xs leading-5 text-[#77716c]">Solo es necesario si el mismo correo y contraseña están asociados a más de una empresa.</span>
            </div>

            <div class="flex flex-col gap-1.5">
                <label for="email" class="text-xs font-semibold uppercase tracking-wide text-[#514843]">Correo electrónico</label>
                <input
                    id="email"
                    name="email"
                    type="email"
                    value="{{ old('email') }}"
                    autocomplete="username"
                    required
                    class="min-h-12 rounded-lg border border-[#ded7d1] bg-[#fbfaf8] px-4 text-sm text-[#282321] focus:border-[#8b6759] focus:outline-none focus:ring-2 focus:ring-[#8b6759]/15"
                />
            </div>

            <div class="flex flex-col gap-1.5">
                <label for="password" class="text-xs font-semibold uppercase tracking-wide text-[#514843]">Contraseña</label>
                <input
                    id="password"
                    name="password"
                    type="password"
                    autocomplete="current-password"
                    required
                    class="min-h-12 rounded-lg border border-[#ded7d1] bg-[#fbfaf8] px-4 text-sm text-[#282321] focus:border-[#8b6759] focus:outline-none focus:ring-2 focus:ring-[#8b6759]/15"
                />
            </div>

            <label class="inline-flex items-center gap-2 text-sm text-[#67615d]">
                <input type="checkbox" name="remember" value="1" class="h-4 w-4 accent-[#76564b]" />
                Mantener mi sesión
            </label>

            <button type="submit" class="min-h-12 rounded-lg bg-[#292321] px-5 text-sm font-semibold text-white transition hover:bg-[#493b37]">
                Ingresar a mi panel
            </button>
        </form>

        <p class="mt-4 text-right text-sm">
            <a href="{{ route('platform.password.request') }}" class="font-semibold text-[#76564b] underline">¿Olvidaste tu contraseña?</a>
        </p>

        <p class="mt-6 border-t border-[#eee9e4] pt-5 text-sm text-[#67615d]">
            ¿Buscas una tienda? Abre su enlace y usa el botón de inicio de sesión de su catálogo.
        </p>
    </div>
</section>
@endsection
