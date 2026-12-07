@extends('layouts.app')

@section('title', 'GalaSoft — Mi perfil')

@section('content')
<section class="mx-auto max-w-2xl">
    <div class="border-t border-outline-variant/40 pt-space-md">
        <span class="text-[11px] font-semibold uppercase text-secondary tracking-[0.12em]">Cuenta de empresa</span>
        <h1 class="font-serif text-[30px] leading-tight font-semibold text-on-surface mt-1">Mi perfil</h1>
        <p class="mt-2 text-sm text-on-surface-variant">El correo identifica tu acceso a esta empresa y no se cambia desde el perfil.</p>
    </div>
    @if (session('status'))
        <div class="mt-space-md rounded bg-tertiary-container p-space-md text-sm text-on-tertiary-container" role="status">{{ session('status') }}</div>
    @endif
    @if ($errors->any())
        <div class="mt-space-md rounded bg-error-container p-space-md text-sm text-on-error-container" role="alert">
            <ul class="list-disc pl-5">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif
    <form action="{{ route('perfil.update') }}" method="POST" class="mt-space-lg flex flex-col gap-space-md">
        @csrf
        @method('PUT')
        <div class="flex flex-col gap-1.5">
            <label for="name" class="text-[11px] font-semibold uppercase text-on-surface-variant">Nombre</label>
            <input id="name" name="name" value="{{ old('name', $user->name) }}" autocomplete="name" maxlength="150" required class="h-11 px-3 rounded bg-surface-container-low text-sm" />
        </div>
        <div class="flex flex-col gap-1.5">
            <label for="email" class="text-[11px] font-semibold uppercase text-on-surface-variant">Correo</label>
            <input id="email" value="{{ $user->email }}" readonly class="h-11 px-3 rounded bg-surface-container-low text-sm" />
        </div>
        <div class="flex flex-col gap-1.5">
            <label for="telefono" class="text-[11px] font-semibold uppercase text-on-surface-variant">Teléfono</label>
            <input id="telefono" name="telefono" type="tel" value="{{ old('telefono', $user->telefono) }}" autocomplete="tel" maxlength="25" class="h-11 px-3 rounded bg-surface-container-low text-sm" />
        </div>
        <fieldset class="border-t border-outline-variant/30 pt-space-md flex flex-col gap-space-md">
            <legend class="font-serif text-lg font-semibold text-on-surface">Cambiar contraseña (opcional)</legend>
            <div class="flex flex-col gap-1.5">
                <label for="current_password" class="text-[11px] font-semibold uppercase text-on-surface-variant">Contraseña actual</label>
                <input id="current_password" name="current_password" type="password" autocomplete="current-password" class="h-11 px-3 rounded bg-surface-container-low text-sm" />
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-space-md">
                <div class="flex flex-col gap-1.5">
                    <label for="password" class="text-[11px] font-semibold uppercase text-on-surface-variant">Nueva contraseña</label>
                    <input id="password" name="password" type="password" autocomplete="new-password" minlength="12" class="h-11 px-3 rounded bg-surface-container-low text-sm" />
                </div>
                <div class="flex flex-col gap-1.5">
                    <label for="password_confirmation" class="text-[11px] font-semibold uppercase text-on-surface-variant">Confirmar contraseña</label>
                    <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" minlength="12" class="h-11 px-3 rounded bg-surface-container-low text-sm" />
                </div>
            </div>
        </fieldset>
        <button type="submit" class="h-11 px-5 rounded bg-primary text-on-primary text-xs font-semibold hover:bg-primary-container">Guardar perfil</button>
    </form>
</section>
@endsection