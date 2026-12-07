@extends('layouts.app')

@section('title', 'GalaSoft — Crear cuenta')

@section('content')
<section class="mx-auto max-w-2xl">
    <a href="{{ route('usuarios.index') }}" class="text-xs font-semibold text-secondary underline">Volver a usuarios</a>
    <div class="mt-space-md rounded-lg border border-outline-variant/30 bg-surface-container-lowest p-space-md sm:p-space-xl">
        <span class="text-[11px] font-semibold uppercase text-secondary tracking-[0.12em]">Solo administrador</span>
        <h1 class="font-serif text-[28px] leading-tight font-semibold text-on-surface mt-1">Crear cuenta</h1>
        <p class="mt-2 text-sm text-on-surface-variant">Crea cuentas para el personal de la empresa. Los clientes se registran desde el sitio de la tienda y mantienen una cuenta independiente. Comparte las credenciales iniciales por un canal seguro.</p>

        @if ($errors->any())
            <div class="mt-space-md rounded bg-error-container p-space-md text-sm text-on-error-container" role="alert">
                <ul class="list-disc pl-5">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
            </div>
        @endif

        <form action="{{ route('usuarios.store') }}" method="POST" class="mt-space-lg flex flex-col gap-space-md">
            @csrf
            <div class="flex flex-col gap-1.5">
                <label for="name" class="text-[11px] font-semibold uppercase text-on-surface-variant">Nombre completo</label>
                <input id="name" name="name" value="{{ old('name') }}" autocomplete="name" maxlength="150" required class="h-11 px-3 rounded bg-surface-container-low text-sm" />
            </div>
            <div class="flex flex-col gap-1.5">
                <label for="email" class="text-[11px] font-semibold uppercase text-on-surface-variant">Correo electrónico</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" maxlength="150" required class="h-11 px-3 rounded bg-surface-container-low text-sm" />
            </div>
            <div class="flex flex-col gap-1.5">
                <label for="telefono" class="text-[11px] font-semibold uppercase text-on-surface-variant">Teléfono</label>
                <input id="telefono" name="telefono" type="tel" value="{{ old('telefono') }}" autocomplete="tel" maxlength="25" class="h-11 px-3 rounded bg-surface-container-low text-sm" />
            </div>
            <div class="flex flex-col gap-1.5">
                <label for="role" class="text-[11px] font-semibold uppercase text-on-surface-variant">Rol</label>
                <select id="role" name="role" required class="h-11 px-3 rounded bg-surface-container-low text-sm">
                    @foreach ($roles as $value => $label)
                        <option value="{{ $value }}" @selected(old('role', 'modista_sastre') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-space-md">
                <div class="flex flex-col gap-1.5">
                    <label for="password" class="text-[11px] font-semibold uppercase text-on-surface-variant">Contraseña inicial</label>
                    <input id="password" name="password" type="password" autocomplete="new-password" minlength="12" required class="h-11 px-3 rounded bg-surface-container-low text-sm" />
                </div>
                <div class="flex flex-col gap-1.5">
                    <label for="password_confirmation" class="text-[11px] font-semibold uppercase text-on-surface-variant">Confirmar contraseña</label>
                    <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" minlength="12" required class="h-11 px-3 rounded bg-surface-container-low text-sm" />
                </div>
            </div>
            <p class="text-xs text-on-surface-variant">Mínimo 12 caracteres con mayúsculas, minúsculas, números y símbolos.</p>
            <button type="submit" class="h-11 px-5 rounded bg-primary text-on-primary text-xs font-semibold hover:bg-primary-container">Crear cuenta</button>
        </form>
    </div>
</section>
@endsection