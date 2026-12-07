@extends('layouts.app')

@section('title', 'GalaSoft — Dominios de la tienda')

@section('content')
<div class="mx-auto flex w-full max-w-4xl flex-col gap-6">
    <section>
        <a href="{{ route('ajustes.index') }}" class="text-sm font-semibold text-secondary underline">Volver a ajustes</a>
        <span class="mt-6 block text-[11px] font-semibold uppercase tracking-[0.12em] text-secondary">Publicación de la tienda</span>
        <h1 class="mt-1 font-serif text-[28px] font-semibold leading-tight text-on-surface md:text-[32px]">Dominios y enlaces</h1>
        <p class="mt-2 max-w-2xl text-sm leading-6 text-on-surface-variant">Tu tienda ya está disponible por su identificador GalaSoft. También puedes verificar un dominio que pertenezca a tu empresa.</p>
    </section>

    @if ($errors->any())
        <div role="alert" class="rounded-lg border border-error/30 bg-error-container p-4 text-sm text-on-error-container">
            <ul class="list-inside list-disc">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif

    <section class="rounded-lg border border-outline-variant/25 bg-surface-container-lowest p-6 shadow-sm md:p-8">
        <h2 class="font-serif text-xl font-medium text-on-surface">Tu enlace de GalaSoft</h2>
        <p class="mt-2 text-sm text-on-surface-variant">Comparte esta dirección mientras configuras un dominio propio.</p>
        <a class="mt-4 inline-flex break-all rounded bg-surface-container-low px-4 py-3 text-sm font-semibold text-secondary underline" href="{{ route('catalogo.index', ['empresa' => $empresa->slug]) }}">
            {{ url('/'.$empresa->slug) }}
        </a>
        <p class="mt-3 text-xs leading-5 text-on-surface-variant">También se resolverá desde <code class="rounded bg-surface-container-low px-1.5 py-0.5">{{ $empresa->slug }}.{{ $platformDomain }}</code> cuando el dominio comodín esté configurado en el servidor.</p>
    </section>

    <section class="rounded-lg border border-outline-variant/25 bg-surface-container-lowest p-6 shadow-sm md:p-8">
        <h2 class="font-serif text-xl font-medium text-on-surface">Conectar un dominio propio</h2>
        <p class="mt-2 text-sm leading-6 text-on-surface-variant">Escribe el dominio sin protocolo ni ruta, por ejemplo <code>miatelier.com</code>. No uses un dominio de GalaSoft.</p>
        <form action="{{ route('ajustes.dominios.store') }}" method="POST" class="mt-5 flex flex-col gap-3 sm:flex-row sm:items-end">
            @csrf
            <div class="flex flex-1 flex-col gap-1.5">
                <label for="hostname" class="text-xs font-semibold text-on-surface">Dominio</label>
                <input id="hostname" name="hostname" type="text" inputmode="url" autocomplete="url" placeholder="miatelier.com" maxlength="253" value="{{ old('hostname') }}" required aria-describedby="hostname-help" class="h-11 rounded border border-outline-variant/50 bg-surface-container-low px-3 text-sm text-on-surface focus:border-secondary focus:outline-none focus:ring-2 focus:ring-secondary/20" />
                <span id="hostname-help" class="text-xs text-on-surface-variant">Se permiten dominios DNS, no direcciones IP ni URLs.</span>
            </div>
            <button type="submit" class="h-11 rounded bg-primary px-5 text-xs font-semibold text-on-primary transition-colors hover:bg-primary-container">Agregar dominio</button>
        </form>
    </section>

    @if ($dominios->isNotEmpty())
        <section class="rounded-lg border border-outline-variant/25 bg-surface-container-lowest p-6 shadow-sm md:p-8">
            <h2 class="font-serif text-xl font-medium text-on-surface">Dominios propios</h2>
            <ul class="mt-5 space-y-4">
                @foreach ($dominios as $dominio)
                    <li class="rounded-lg border border-outline-variant/30 p-4 sm:p-5">
                        <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                            <div class="min-w-0">
                                <p class="break-all font-semibold text-on-surface">{{ $dominio->hostname }}</p>
                                @if ($dominio->verified_at)
                                    <p class="mt-1 text-xs font-medium text-green-800">Propiedad verificada el {{ $dominio->verified_at->format('d/m/Y H:i') }}</p>
                                    <p class="mt-2 text-xs leading-5 text-on-surface-variant">La tienda se resolverá cuando el DNS apunte al servicio y el hosting tenga un certificado HTTPS válido para este dominio.</p>
                                @else
                                    <p class="mt-1 text-xs font-medium text-amber-800">Pendiente de verificación</p>
                                    <div class="mt-3 rounded bg-surface-container-low p-3 text-xs leading-5 text-on-surface-variant">
                                        <p><strong>Tipo:</strong> TXT</p>
                                        <p class="break-all"><strong>Nombre:</strong> _galasoft-verification.{{ $dominio->hostname }}</p>
                                        <p class="break-all"><strong>Valor:</strong> galasoft-verification={{ $dominio->verification_token }}</p>
                                        <p class="mt-2">Crea este registro en el proveedor DNS del dominio. La propagación puede tardar; después solicita la verificación.</p>
                                    </div>
                                @endif
                            </div>
                            <div class="flex shrink-0 flex-wrap gap-2">
                                @if (! $dominio->verified_at)
                                    <form action="{{ route('ajustes.dominios.verify', ['dominio' => $dominio]) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="min-h-10 rounded border border-secondary px-4 text-xs font-semibold text-secondary hover:bg-secondary/5">Verificar DNS</button>
                                    </form>
                                @endif
                                <form action="{{ route('ajustes.dominios.destroy', ['dominio' => $dominio]) }}" method="POST" onsubmit="return confirm('¿Eliminar este dominio de la empresa?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="min-h-10 rounded border border-error/40 px-4 text-xs font-semibold text-error hover:bg-error-container">Eliminar</button>
                                </form>
                            </div>
                        </div>
                    </li>
                @endforeach
            </ul>
        </section>
    @endif
</div>
@endsection
