@extends('layouts.marketing')

@section('title', 'GalaSoft — Tu atelier, en línea')
@section('description', 'Publica el catálogo de tu atelier, organiza citas y administra pedidos desde un espacio digital propio con GalaSoft.')

@section('content')
<section class="relative isolate overflow-hidden">
    <div aria-hidden="true" class="absolute -right-36 -top-24 -z-10 h-[520px] w-[520px] rounded-full bg-[#e6d9cd] blur-3xl"></div>
    <div class="mx-auto grid max-w-7xl items-center gap-12 px-5 pb-20 pt-16 sm:px-8 sm:pt-24 lg:grid-cols-[1.05fr_.95fr] lg:gap-16 lg:pb-28">
        <div class="max-w-2xl">
            <span class="inline-flex items-center gap-2 rounded-full border border-[#d9c8b9] bg-white/70 px-4 py-2 text-xs font-bold uppercase tracking-[.15em] text-[#76564b]">
                <span class="h-2 w-2 rounded-full bg-[#997263]"></span>
                El espacio digital de tu atelier
            </span>
            <h1 class="mt-7 font-serif text-5xl font-semibold leading-[1.04] tracking-tight text-[#282321] sm:text-6xl lg:text-[4.35rem]">
                Tu atelier,<br />
                <span class="italic text-[#8b6759]">en línea.</span>
            </h1>
            <p class="mt-6 max-w-xl text-lg leading-8 text-[#67615d]">
                Publica tu catálogo y gestiona citas, inventario y pedidos desde un solo lugar. Una tienda digital con la identidad de tu negocio, administrada por ti.
            </p>
            <div class="mt-9 flex flex-col gap-3 sm:flex-row">
                <a href="{{ route('empresas.register') }}" class="inline-flex min-h-12 items-center justify-center rounded-full bg-[#292321] px-7 text-sm font-semibold text-white shadow-lg shadow-[#292321]/10 transition hover:-translate-y-0.5 hover:bg-[#493b37]">
                    Crear mi espacio
                    <span aria-hidden="true" class="ml-2">→</span>
                </a>
                <a href="{{ route('catalogo.index', ['empresa' => config('galasoft.tenant_default_slug')]) }}" class="inline-flex min-h-12 items-center justify-center rounded-full border border-[#d8d1cb] bg-white/70 px-7 text-sm font-semibold text-[#36302d] transition hover:bg-white">
                    Ver una tienda de ejemplo
                </a>
            </div>
            <p class="mt-5 text-xs leading-5 text-[#77716c]">Tu catálogo y operación pertenecen a un espacio aislado para tu empresa.</p>
        </div>

        <div class="relative mx-auto w-full max-w-[570px]">
            <div aria-hidden="true" class="absolute -inset-4 rotate-[-3deg] rounded-[2rem] bg-[#ddcabe]"></div>
            <div class="relative overflow-hidden rounded-[1.6rem] border border-white/80 bg-white p-3 shadow-2xl shadow-[#372b27]/15">
                <div class="flex items-center justify-between border-b border-[#eee9e4] px-3 py-3">
                    <div class="flex items-center gap-2">
                        <span class="h-2.5 w-2.5 rounded-full bg-[#d7b6a8]"></span>
                        <span class="h-2.5 w-2.5 rounded-full bg-[#e8d8a7]"></span>
                        <span class="h-2.5 w-2.5 rounded-full bg-[#b8c5a9]"></span>
                    </div>
                    <span class="rounded-full bg-[#f5f2ef] px-4 py-1.5 text-[10px] font-medium text-[#766d67]">tu-atelier.galasoft.ocus.com.co</span>
                    <span class="w-10"></span>
                </div>
                <img src="{{ asset('images/platform-catalog-preview.png') }}" alt="Vista previa de un catálogo de prendas administrado con GalaSoft" class="aspect-[1.3] w-full rounded-b-xl object-cover object-top" />
                <div class="grid grid-cols-3 gap-2 p-3 text-center text-[10px] font-semibold text-[#635b56] sm:text-xs">
                    <span class="rounded-xl bg-[#f7f4f1] px-2 py-3">Catálogo</span>
                    <span class="rounded-xl bg-[#f7f4f1] px-2 py-3">Citas</span>
                    <span class="rounded-xl bg-[#f7f4f1] px-2 py-3">Pedidos</span>
                </div>
            </div>
        </div>
    </div>
</section>

<section id="beneficios" class="bg-white py-20 sm:py-24">
    <div class="mx-auto max-w-7xl px-5 sm:px-8">
        <div class="max-w-2xl">
            <span class="text-xs font-bold uppercase tracking-[.17em] text-[#8b6759]">Todo conectado</span>
            <h2 class="mt-3 font-serif text-4xl font-semibold tracking-tight text-[#282321] sm:text-5xl">Tu negocio merece algo más que redes sociales.</h2>
            <p class="mt-5 text-base leading-7 text-[#67615d]">GalaSoft reúne la vitrina pública y las herramientas diarias de tu equipo, con datos separados por empresa.</p>
        </div>
        <div class="mt-12 grid gap-4 md:grid-cols-3">
            <article class="rounded-3xl border border-[#eee8e2] bg-[#fbfaf8] p-7">
                <span aria-hidden="true" class="flex h-11 w-11 items-center justify-center rounded-2xl bg-[#eaded4] text-lg">01</span>
                <h3 class="mt-5 font-serif text-2xl font-semibold">Tu catálogo público</h3>
                <p class="mt-3 text-sm leading-6 text-[#6b6560]">Presenta productos, disponibilidad y datos de contacto en una tienda lista para compartir.</p>
            </article>
            <article class="rounded-3xl border border-[#eee8e2] bg-[#fbfaf8] p-7">
                <span aria-hidden="true" class="flex h-11 w-11 items-center justify-center rounded-2xl bg-[#eaded4] text-lg">02</span>
                <h3 class="mt-5 font-serif text-2xl font-semibold">Tu operación diaria</h3>
                <p class="mt-3 text-sm leading-6 text-[#6b6560]">Organiza inventario, citas y pedidos con permisos para administradores, equipo y clientes.</p>
            </article>
            <article class="rounded-3xl border border-[#eee8e2] bg-[#fbfaf8] p-7">
                <span aria-hidden="true" class="flex h-11 w-11 items-center justify-center rounded-2xl bg-[#eaded4] text-lg">03</span>
                <h3 class="mt-5 font-serif text-2xl font-semibold">Tu propia dirección web</h3>
                <p class="mt-3 text-sm leading-6 text-[#6b6560]">Empieza con un enlace GalaSoft. Más adelante, conecta un dominio propio que hayas verificado.</p>
            </article>
        </div>
    </div>
</section>

<section id="como-funciona" class="bg-[#eee9e3] py-20 sm:py-24">
    <div class="mx-auto grid max-w-7xl gap-12 px-5 sm:px-8 lg:grid-cols-[.8fr_1.2fr] lg:items-center">
        <div>
            <span class="text-xs font-bold uppercase tracking-[.17em] text-[#8b6759]">Empieza en minutos</span>
            <h2 class="mt-3 font-serif text-4xl font-semibold tracking-tight text-[#282321] sm:text-5xl">Un espacio para tu empresa.</h2>
            <p class="mt-5 text-base leading-7 text-[#67615d]">El registro crea tu empresa y una cuenta administradora inicial. Desde allí, tu equipo configura el catálogo y comparte la tienda.</p>
            <a href="{{ route('empresas.register') }}" class="mt-8 inline-flex min-h-12 items-center justify-center rounded-full bg-[#292321] px-7 text-sm font-semibold text-white transition hover:bg-[#493b37]">
                Registrar mi empresa <span aria-hidden="true" class="ml-2">→</span>
            </a>
        </div>
        <ol class="space-y-4">
            <li class="flex gap-5 rounded-2xl bg-white/80 p-6">
                <span class="font-serif text-2xl text-[#8b6759]">01</span>
                <div><h3 class="font-semibold">Registra la empresa</h3><p class="mt-1 text-sm leading-6 text-[#6b6560]">Define el nombre y crea las credenciales de su administradora o administrador.</p></div>
            </li>
            <li class="flex gap-5 rounded-2xl bg-white/80 p-6">
                <span class="font-serif text-2xl text-[#8b6759]">02</span>
                <div><h3 class="font-semibold">Prepara tu tienda</h3><p class="mt-1 text-sm leading-6 text-[#6b6560]">Completa los ajustes, agrega productos y crea cuentas para tu equipo.</p></div>
            </li>
            <li class="flex gap-5 rounded-2xl bg-white/80 p-6">
                <span class="font-serif text-2xl text-[#8b6759]">03</span>
                <div><h3 class="font-semibold">Comparte tu enlace</h3><p class="mt-1 text-sm leading-6 text-[#6b6560]">Usa la dirección GalaSoft asignada o solicita verificar un dominio que ya poseas.</p></div>
            </li>
        </ol>
    </div>
</section>

<section class="bg-[#292321] px-5 py-16 text-center text-white sm:px-8 sm:py-20">
    <div class="mx-auto max-w-3xl">
        <p class="text-xs font-bold uppercase tracking-[.17em] text-[#d8b8a8]">Tu siguiente paso</p>
        <h2 class="mt-4 font-serif text-4xl font-semibold tracking-tight sm:text-5xl">Haz que tu atelier sea fácil de encontrar.</h2>
        <a href="{{ route('empresas.register') }}" class="mt-8 inline-flex min-h-12 items-center justify-center rounded-full bg-white px-7 text-sm font-semibold text-[#292321] transition hover:bg-[#f1e7df]">
            Crear mi espacio en GalaSoft
        </a>
    </div>
</section>
@endsection
