@extends('layouts.marketing')

@section('title', 'GalaSoft — Registrar empresa')

@section('content')
<section class="mx-auto max-w-3xl">
    <div class="rounded-lg border border-outline-variant/30 bg-surface-container-lowest p-space-md sm:p-space-xl">
        <span class="text-[11px] font-semibold uppercase tracking-[0.12em] text-[#8b6759]">GalaSoft para empresas</span>
        <h1 class="mt-1 font-serif text-[30px] font-semibold leading-tight text-[#292321]">Crea el espacio de tu empresa</h1>
        <p class="mt-2 text-sm text-[#6b6560]">Tu catálogo, equipo y operación quedarán en un espacio independiente. Empezarás con una cuenta administradora.</p>

        @if ($errors->any())
            <div class="mt-space-md rounded bg-red-50 p-space-md text-sm text-red-900" role="alert">
                <ul class="list-disc pl-5">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
            </div>
        @endif

        <form action="{{ route('empresas.register.store') }}" method="POST" class="mt-space-lg flex flex-col gap-space-lg">
            @csrf
            <fieldset class="grid grid-cols-1 sm:grid-cols-2 gap-space-md">
                <legend class="col-span-full mb-space-sm font-serif text-xl text-[#292321]">Datos de la empresa</legend>
                <div class="flex flex-col gap-1.5">
                    <label for="nombre_comercial" class="text-[11px] font-semibold uppercase text-[#6b6560]">Nombre comercial</label>
                    <input id="nombre_comercial" name="nombre_comercial" value="{{ old('nombre_comercial') }}" maxlength="120" required autocomplete="organization" class="h-11 rounded border border-[#ddd5ce] bg-white px-3 text-sm focus:border-[#8b6759] focus:outline-none focus:ring-2 focus:ring-[#8b6759]/20" />
                </div>
                <div class="flex flex-col gap-1.5">
                    <label for="slug" class="text-[11px] font-semibold uppercase text-[#6b6560]">Identificador web (opcional)</label>
                    <input id="slug" name="slug" value="{{ old('slug') }}" minlength="3" maxlength="80" pattern="[A-Za-z0-9-]+" aria-describedby="slug-help" class="h-11 rounded border border-[#ddd5ce] bg-white px-3 text-sm focus:border-[#8b6759] focus:outline-none focus:ring-2 focus:ring-[#8b6759]/20" />
                    <span id="slug-help" class="text-xs text-[#77716c]">Se usa en el enlace GalaSoft de tu tienda.</span>
                </div>
                <div class="flex flex-col gap-1.5">
                    <label for="identificacion" class="text-[11px] font-semibold uppercase text-[#6b6560]">NIT o identificación (opcional)</label>
                    <input id="identificacion" name="identificacion" value="{{ old('identificacion') }}" maxlength="50" class="h-11 rounded border border-[#ddd5ce] bg-white px-3 text-sm focus:border-[#8b6759] focus:outline-none focus:ring-2 focus:ring-[#8b6759]/20" />
                </div>
                <div class="flex flex-col gap-1.5">
                    <label for="email_contacto" class="text-[11px] font-semibold uppercase text-[#6b6560]">Correo de la empresa</label>
                    <input id="email_contacto" name="email_contacto" type="email" value="{{ old('email_contacto') }}" maxlength="150" required autocomplete="email" class="h-11 rounded border border-[#ddd5ce] bg-white px-3 text-sm focus:border-[#8b6759] focus:outline-none focus:ring-2 focus:ring-[#8b6759]/20" />
                </div>
                <div class="flex flex-col gap-1.5 sm:col-span-2">
                    <label for="telefono" class="text-[11px] font-semibold uppercase text-[#6b6560]">Teléfono de la empresa (opcional)</label>
                    <input id="telefono" name="telefono" type="tel" value="{{ old('telefono') }}" maxlength="40" autocomplete="tel" class="h-11 rounded border border-[#ddd5ce] bg-white px-3 text-sm focus:border-[#8b6759] focus:outline-none focus:ring-2 focus:ring-[#8b6759]/20" />
                </div>
            </fieldset>

            <fieldset class="grid grid-cols-1 sm:grid-cols-2 gap-space-md">
                <legend class="col-span-full mb-space-sm font-serif text-xl text-[#292321]">Administrador inicial</legend>
                <div class="flex flex-col gap-1.5">
                    <label for="name" class="text-[11px] font-semibold uppercase text-on-surface-variant">Nombre completo</label>
                    <input id="name" name="name" value="{{ old('name') }}" autocomplete="name" maxlength="150" required class="h-11 px-3 rounded bg-surface-container-low text-sm" />
                </div>
                <div class="flex flex-col gap-1.5">
                    <label for="email" class="text-[11px] font-semibold uppercase text-on-surface-variant">Correo de acceso</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" maxlength="150" required class="h-11 px-3 rounded bg-surface-container-low text-sm" />
                </div>
                <div class="flex flex-col gap-1.5">
                    <label for="telefono_usuario" class="text-[11px] font-semibold uppercase text-on-surface-variant">Teléfono (opcional)</label>
                    <input id="telefono_usuario" name="telefono_usuario" type="tel" value="{{ old('telefono_usuario') }}" autocomplete="tel" maxlength="25" class="h-11 px-3 rounded bg-surface-container-low text-sm" />
                </div>
                <div class="flex flex-col gap-1.5">
                    <label for="password" class="text-[11px] font-semibold uppercase text-on-surface-variant">Contraseña</label>
                    <input id="password" name="password" type="password" autocomplete="new-password" minlength="12" required class="h-11 px-3 rounded bg-surface-container-low text-sm" />
                </div>
                <div class="flex flex-col gap-1.5 sm:col-span-2">
                    <label for="password_confirmation" class="text-[11px] font-semibold uppercase text-on-surface-variant">Confirmar contraseña</label>
                    <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" minlength="12" required class="h-11 px-3 rounded bg-surface-container-low text-sm" />
                </div>
            </fieldset>
            <p class="text-xs text-on-surface-variant">La contraseña debe tener 12 caracteres e incluir mayúsculas, minúsculas, números y símbolos.</p>
            <button type="submit" class="h-11 px-5 rounded bg-primary text-on-primary text-xs font-semibold hover:bg-primary-container">Crear empresa y cuenta administradora</button>
        </form>
    </div>
</section>
@endsection