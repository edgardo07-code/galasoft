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
                    <input id="nombre_comercial" name="nombre_comercial" value="{{ old('nombre_comercial') }}" maxlength="120" required autocomplete="organization" @error('nombre_comercial') aria-invalid="true" aria-describedby="nombre_comercial-error" @enderror class="h-11 rounded border border-[#ddd5ce] bg-white px-3 text-sm focus:border-[#8b6759] focus:outline-none focus:ring-2 focus:ring-[#8b6759]/20" />
                    @error('nombre_comercial')
                        <p id="nombre_comercial-error" class="text-xs font-medium text-error">{{ $message }}</p>
                    @enderror
                </div>
                <div class="flex flex-col gap-1.5">
                    <label for="slug" class="text-[11px] font-semibold uppercase text-[#6b6560]">Identificador web / slug (opcional)</label>
                    <input id="slug" name="slug" value="{{ old('slug') }}" minlength="3" maxlength="80" pattern="[a-z0-9-]+" title="Solo letras minúsculas, números y guiones, sin espacios ni caracteres especiales." aria-describedby="slug-help slug-error" autocapitalize="none" spellcheck="false" @error('slug') aria-invalid="true" @enderror class="h-11 rounded border border-[#ddd5ce] bg-white px-3 text-sm focus:border-[#8b6759] focus:outline-none focus:ring-2 focus:ring-[#8b6759]/20" />
                    <span id="slug-help" class="text-xs text-[#77716c]">Solo admite letras minúsculas, números y guiones (sin espacios ni caracteres especiales). Ejemplo: mi-atelier. Se usa en el enlace GalaSoft de tu tienda.</span>
                    @error('slug')
                        <p id="slug-error" class="text-xs font-medium text-error">{{ $message }}</p>
                    @enderror
                </div>
                <div class="flex flex-col gap-1.5">
                    <label for="identificacion" class="text-[11px] font-semibold uppercase text-[#6b6560]">NIT o identificación (opcional)</label>
                    <input id="identificacion" name="identificacion" value="{{ old('identificacion') }}" maxlength="50" @error('identificacion') aria-invalid="true" aria-describedby="identificacion-error" @enderror class="h-11 rounded border border-[#ddd5ce] bg-white px-3 text-sm focus:border-[#8b6759] focus:outline-none focus:ring-2 focus:ring-[#8b6759]/20" />
                    @error('identificacion')
                        <p id="identificacion-error" class="text-xs font-medium text-error">{{ $message }}</p>
                    @enderror
                </div>
                <div class="flex flex-col gap-1.5">
                    <label for="email_contacto" class="text-[11px] font-semibold uppercase text-[#6b6560]">Correo de la empresa</label>
                    <input id="email_contacto" name="email_contacto" type="email" value="{{ old('email_contacto') }}" maxlength="150" required autocomplete="email" @error('email_contacto') aria-invalid="true" aria-describedby="email_contacto-error" @enderror class="h-11 rounded border border-[#ddd5ce] bg-white px-3 text-sm focus:border-[#8b6759] focus:outline-none focus:ring-2 focus:ring-[#8b6759]/20" />
                    @error('email_contacto')
                        <p id="email_contacto-error" class="text-xs font-medium text-error">{{ $message }}</p>
                    @enderror
                </div>
                <div class="flex flex-col gap-1.5 sm:col-span-2">
                    <label for="telefono" class="text-[11px] font-semibold uppercase text-[#6b6560]">Teléfono de la empresa (opcional)</label>
                    <input id="telefono" name="telefono" type="tel" value="{{ old('telefono') }}" maxlength="40" autocomplete="tel" @error('telefono') aria-invalid="true" aria-describedby="telefono-error" @enderror class="h-11 rounded border border-[#ddd5ce] bg-white px-3 text-sm focus:border-[#8b6759] focus:outline-none focus:ring-2 focus:ring-[#8b6759]/20" />
                    @error('telefono')
                        <p id="telefono-error" class="text-xs font-medium text-error">{{ $message }}</p>
                    @enderror
                </div>
            </fieldset>

            <fieldset class="grid grid-cols-1 sm:grid-cols-2 gap-space-md">
                <legend class="col-span-full mb-space-sm font-serif text-xl text-[#292321]">Administrador inicial</legend>
                <div class="flex flex-col gap-1.5">
                    <label for="name" class="text-[11px] font-semibold uppercase text-on-surface-variant">Nombre completo</label>
                    <input id="name" name="name" value="{{ old('name') }}" autocomplete="name" maxlength="150" required @error('name') aria-invalid="true" aria-describedby="name-error" @enderror class="h-11 px-3 rounded bg-surface-container-low text-sm" />
                    @error('name')
                        <p id="name-error" class="text-xs font-medium text-error">{{ $message }}</p>
                    @enderror
                </div>
                <div class="flex flex-col gap-1.5">
                    <label for="email" class="text-[11px] font-semibold uppercase text-on-surface-variant">Correo de acceso</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" maxlength="150" required @error('email') aria-invalid="true" aria-describedby="email-error" @enderror class="h-11 px-3 rounded bg-surface-container-low text-sm" />
                    @error('email')
                        <p id="email-error" class="text-xs font-medium text-error">{{ $message }}</p>
                    @enderror
                </div>
                <div class="flex flex-col gap-1.5">
                    <label for="telefono_usuario" class="text-[11px] font-semibold uppercase text-on-surface-variant">Teléfono (opcional)</label>
                    <input id="telefono_usuario" name="telefono_usuario" type="tel" value="{{ old('telefono_usuario') }}" autocomplete="tel" maxlength="25" @error('telefono_usuario') aria-invalid="true" aria-describedby="telefono_usuario-error" @enderror class="h-11 px-3 rounded bg-surface-container-low text-sm" />
                    @error('telefono_usuario')
                        <p id="telefono_usuario-error" class="text-xs font-medium text-error">{{ $message }}</p>
                    @enderror
                </div>
                <div class="flex flex-col gap-1.5">
                    <label for="password" class="text-[11px] font-semibold uppercase text-on-surface-variant">Contraseña</label>
                    <input id="password" name="password" type="password" autocomplete="new-password" minlength="12" required @error('password') aria-invalid="true" aria-describedby="password-error" @enderror class="h-11 px-3 rounded bg-surface-container-low text-sm" />
                    @error('password')
                        <p id="password-error" class="text-xs font-medium text-error">{{ $message }}</p>
                    @enderror
                </div>
                <div class="flex flex-col gap-1.5 sm:col-span-2">
                    <label for="password_confirmation" class="text-[11px] font-semibold uppercase text-on-surface-variant">Confirmar contraseña</label>
                    <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" minlength="12" required @error('password_confirmation') aria-invalid="true" aria-describedby="password_confirmation-error" @enderror class="h-11 px-3 rounded bg-surface-container-low text-sm" />
                    @error('password_confirmation')
                        <p id="password_confirmation-error" class="text-xs font-medium text-error">{{ $message }}</p>
                    @enderror
                </div>
            </fieldset>
            <p class="text-xs text-on-surface-variant">La contraseña debe tener 12 caracteres e incluir mayúsculas, minúsculas, números y símbolos.</p>
            <div class="flex flex-col-reverse gap-3 border-t border-outline-variant/30 pt-space-md sm:flex-row sm:items-center sm:justify-between">
                <a href="{{ route('platform.home') }}" class="inline-flex h-11 w-full items-center justify-center rounded border border-outline-variant/50 px-5 text-xs font-semibold text-on-surface transition hover:bg-surface-container-low sm:w-auto">
                    Volver al inicio
                </a>
                <button type="submit" class="inline-flex h-11 w-full items-center justify-center rounded bg-primary px-5 text-xs font-semibold text-on-primary transition hover:bg-primary-container sm:w-auto">
                    Crear empresa y cuenta administradora
                </button>
            </div>
        </form>
    </div>
</section>
@endsection