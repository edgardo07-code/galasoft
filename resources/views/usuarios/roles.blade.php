@extends('layouts.app')

@section('title', 'GalaSoft — Roles de la empresa')

@section('content')
<section class="w-full max-w-5xl mx-auto">
    <div class="mb-space-lg flex flex-col sm:flex-row sm:items-end sm:justify-between gap-3">
        <div>
            <a href="{{ route('usuarios.index') }}" class="text-xs font-semibold text-secondary underline">Volver a usuarios</a>
            <h1 class="font-serif text-[30px] leading-tight font-semibold text-on-surface mt-1">Roles de esta empresa</h1>
        </div>
    </div>
    @if (session('status'))
        <div class="mb-space-lg rounded bg-tertiary-container p-space-md text-sm text-on-tertiary-container" role="status">{{ session('status') }}</div>
    @endif
    @if ($errors->any())
        <div class="mb-space-lg rounded bg-error-container p-space-md text-sm text-on-error-container" role="alert">
            <ul class="list-disc pl-5">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif
    <div class="grid grid-cols-1 lg:grid-cols-[minmax(0,1fr)_minmax(320px,0.8fr)] gap-space-lg items-start">
        <section class="border-t border-outline-variant/40 pt-space-md">
            <h2 class="font-serif text-xl font-semibold text-on-surface">Roles disponibles</h2>
            <ul class="mt-space-md divide-y divide-outline-variant/30">
                @foreach ($roles as $name => $label)
                    <li class="py-space-sm flex flex-col gap-1">
                        <span class="font-medium text-on-surface">{{ $label }}</span>
                        <span class="text-xs text-on-surface-variant">{{ $name }}</span>
                    </li>
                @endforeach
            </ul>
        </section>
        <form action="{{ route('usuarios.roles.store') }}" method="POST" class="border-t border-outline-variant/40 pt-space-md flex flex-col gap-space-md">
            @csrf
            <h2 class="font-serif text-xl font-semibold text-on-surface">Crear rol personalizado</h2>
            <div class="flex flex-col gap-1.5">
                <label for="name" class="text-[11px] font-semibold uppercase text-on-surface-variant">Nombre interno</label>
                <input id="name" name="name" value="{{ old('name') }}" placeholder="encargado_inventario" pattern="[a-z][a-z0-9_]{2,49}" maxlength="50" required class="h-11 px-3 rounded bg-surface-container-low text-sm" />
            </div>
            <fieldset class="flex flex-col gap-2">
                <legend class="text-[11px] font-semibold uppercase text-on-surface-variant mb-2">Permisos de negocio</legend>
                @foreach ($permissions as $permission => $label)
                    <label class="flex items-start gap-2 text-sm text-on-surface">
                        <input type="checkbox" name="permissions[]" value="{{ $permission }}" @checked(in_array($permission, old('permissions', []), true)) class="mt-0.5 accent-primary" />
                        <span>{{ $label }}</span>
                    </label>
                @endforeach
            </fieldset>
            <button type="submit" class="h-11 px-5 rounded bg-primary text-on-primary text-xs font-semibold hover:bg-primary-container">Crear rol</button>
        </form>
    </div>
</section>
@endsection