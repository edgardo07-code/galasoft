@extends('layouts.app')

@section('title', 'GalaSoft — Usuarios')

@section('content')
<section class="w-full max-w-6xl mx-auto">
    <div class="mb-space-lg flex flex-col sm:flex-row sm:items-end sm:justify-between gap-3">
        <div>
            <span class="text-[11px] font-semibold uppercase text-secondary tracking-[0.12em]">Administración</span>
            <h1 class="font-serif text-[30px] leading-tight font-semibold text-on-surface mt-1">Usuarios y roles</h1>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('usuarios.roles') }}" class="inline-flex items-center justify-center gap-2 px-space-md py-space-sm rounded border border-outline-variant text-xs font-semibold text-on-surface hover:bg-surface-container-low">
                Administrar roles
            </a>
            <a href="{{ route('usuarios.create') }}" class="inline-flex items-center justify-center gap-2 px-space-md py-space-sm rounded bg-primary text-on-primary text-xs font-semibold hover:bg-primary-container">
                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">person_add</span>
                Crear cuenta
            </a>
        </div>
    </div>

    @if (session('status'))
        <div class="mb-space-lg rounded bg-tertiary-container p-space-md text-sm text-on-tertiary-container" role="status">{{ session('status') }}</div>
    @endif

    <div class="overflow-x-auto rounded-lg border border-outline-variant/30 bg-surface-container-lowest">
        <table class="w-full text-left text-sm">
            <thead class="border-b border-outline-variant/30 bg-surface-container-low text-[11px] uppercase text-on-surface-variant">
                <tr>
                    <th scope="col" class="px-space-md py-space-sm">Nombre</th>
                    <th scope="col" class="px-space-md py-space-sm">Correo</th>
                    <th scope="col" class="px-space-md py-space-sm">Teléfono</th>
                    <th scope="col" class="px-space-md py-space-sm">Rol</th>
                    <th scope="col" class="px-space-md py-space-sm">Estado</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-outline-variant/30">
                @forelse ($usuarios as $usuario)
                    <tr>
                        <td class="px-space-md py-space-sm font-medium text-on-surface">{{ $usuario->name }}</td>
                        <td class="px-space-md py-space-sm text-on-surface-variant">{{ $usuario->email }}</td>
                        <td class="px-space-md py-space-sm text-on-surface-variant">{{ $usuario->telefono ?: 'No registrado' }}</td>
                        <td class="px-space-md py-space-sm text-on-surface">
                            {{ $usuario->getRoleNames()->map(fn ($role) => ['administrador' => 'Administrador', 'modista_sastre' => 'Modista o sastre', 'cliente' => 'Cliente'][$role] ?? $role)->join(', ') ?: 'Sin rol' }}
                            <form action="{{ route('usuarios.role.update', ['user' => $usuario]) }}" method="POST" class="mt-1 flex items-center gap-1">
                                @csrf
                                @method('PATCH')
                                <label for="role-{{ $usuario->getKey() }}" class="sr-only">Cambiar rol de {{ $usuario->name }}</label>
                                <select id="role-{{ $usuario->getKey() }}" name="role" class="h-8 rounded bg-surface-container-low px-2 text-xs">
                                    @foreach ($roles as $value => $label)
                                        <option value="{{ $value }}" @selected($usuario->hasRole($value))>{{ $label }}</option>
                                    @endforeach
                                </select>
                                <button type="submit" class="text-xs font-semibold text-secondary underline">Guardar rol</button>
                            </form>
                        </td>
                        <td class="px-space-md py-space-sm">
                            <form action="{{ route('usuarios.status.update', ['user' => $usuario]) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="activo" value="{{ $usuario->activo ? '0' : '1' }}" />
                                <button type="submit" class="text-xs font-semibold {{ $usuario->activo ? 'text-tertiary' : 'text-error' }} underline">
                                    {{ $usuario->activo ? 'Activa · desactivar' : 'Inactiva · activar' }}
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-space-md py-space-xl text-center text-on-surface-variant">No hay cuentas registradas.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-space-lg">{{ $usuarios->links() }}</div>
</section>
@endsection