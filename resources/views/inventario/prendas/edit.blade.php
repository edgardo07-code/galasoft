@extends('layouts.app')

@section('title', 'GalaSoft — Editar producto')

@section('content')
<section class="mx-auto w-full max-w-3xl">
    <a href="{{ route('inventario.index') }}" class="text-sm font-semibold text-secondary underline underline-offset-2">
        ← Volver al inventario
    </a>

    <div class="mt-5 mb-space-lg">
        <span class="text-[11px] font-semibold uppercase text-secondary tracking-[0.12em]">Catálogo</span>
        <h1 class="font-serif text-[28px] md:text-[32px] leading-tight font-semibold text-on-surface">Editar producto</h1>
    </div>

    <form
        action="{{ route('inventario.prendas.update', ['prenda' => $prenda]) }}"
        method="POST"
        enctype="multipart/form-data"
        class="bg-surface-container-lowest rounded-lg p-4 sm:p-6 md:p-8 shadow-sm border border-outline-variant/25 flex flex-col gap-space-md"
    >
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-space-md">
            <div class="flex flex-col gap-1.5">
                <label for="nombre" class="text-[11px] font-semibold uppercase tracking-[0.08em] text-on-surface-variant">Nombre</label>
                <input id="nombre" name="nombre" type="text" required maxlength="180" value="{{ old('nombre', $prenda->nombre) }}" @error('nombre') aria-invalid="true" aria-describedby="nombre-error" @enderror class="w-full h-11 px-3.5 rounded bg-surface-container-low text-sm focus:outline-none focus:ring-1 focus:ring-secondary" />
                @error('nombre')
                    <p id="nombre-error" class="text-xs font-medium text-error">{{ $message }}</p>
                @enderror
            </div>
            <div class="flex flex-col gap-1.5">
                <label for="categoria_id" class="text-[11px] font-semibold uppercase tracking-[0.08em] text-on-surface-variant">Categoría</label>
                @php $categoriaOld = old('categoria_id', $prenda->categoria?->getRouteKey()); @endphp
                <select id="categoria_id" name="categoria_id" required @error('categoria_id') aria-invalid="true" aria-describedby="categoria_id-error" @enderror class="w-full h-11 px-3.5 rounded bg-surface-container-low text-sm focus:outline-none focus:ring-1 focus:ring-secondary">
                    @foreach ($categorias as $categoria)
                        <option value="{{ $categoria->getRouteKey() }}" @selected((string) $categoriaOld === (string) $categoria->getRouteKey() || (string) $categoriaOld === (string) $categoria->id)>{{ $categoria->nombre }}</option>
                    @endforeach
                </select>
                @error('categoria_id')
                    <p id="categoria_id-error" class="text-xs font-medium text-error">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="flex flex-col gap-1.5">
            <label for="composicion_tela" class="text-[11px] font-semibold uppercase tracking-[0.08em] text-on-surface-variant">Composición del tejido</label>
            <input id="composicion_tela" name="composicion_tela" type="text" required maxlength="150" value="{{ old('composicion_tela', $prenda->composicion_tela) }}" @error('composicion_tela') aria-invalid="true" aria-describedby="composicion_tela-error" @enderror class="w-full h-11 px-3.5 rounded bg-surface-container-low text-sm focus:outline-none focus:ring-1 focus:ring-secondary" />
            @error('composicion_tela')
                <p id="composicion_tela-error" class="text-xs font-medium text-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-space-md">
            <div class="flex flex-col gap-1.5">
                <label for="tarifa_alquiler_dia" class="text-[11px] font-semibold uppercase tracking-[0.08em] text-on-surface-variant">Tarifa diaria (COP)</label>
                <input id="tarifa_alquiler_dia" name="tarifa_alquiler_dia" type="number" min="50000" step="1000" required value="{{ old('tarifa_alquiler_dia', (int) $prenda->tarifa_alquiler_dia) }}" @error('tarifa_alquiler_dia') aria-invalid="true" aria-describedby="tarifa_alquiler_dia-error" @enderror class="w-full h-11 px-3.5 rounded bg-surface-container-low text-sm focus:outline-none focus:ring-1 focus:ring-secondary" />
                @error('tarifa_alquiler_dia')
                    <p id="tarifa_alquiler_dia-error" class="text-xs font-medium text-error">{{ $message }}</p>
                @enderror
            </div>
            <div class="flex flex-col gap-1.5">
                <label for="deposito_garantia" class="text-[11px] font-semibold uppercase tracking-[0.08em] text-on-surface-variant">Depósito de garantía (COP)</label>
                <input id="deposito_garantia" name="deposito_garantia" type="number" min="0" step="1000" value="{{ old('deposito_garantia', (int) $prenda->deposito_garantia) }}" @error('deposito_garantia') aria-invalid="true" aria-describedby="deposito_garantia-error" @enderror class="w-full h-11 px-3.5 rounded bg-surface-container-low text-sm focus:outline-none focus:ring-1 focus:ring-secondary" />
                @error('deposito_garantia')
                    <p id="deposito_garantia-error" class="text-xs font-medium text-error">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="flex flex-col gap-1.5">
            <label for="descripcion" class="text-[11px] font-semibold uppercase tracking-[0.08em] text-on-surface-variant">Descripción</label>
            <textarea id="descripcion" name="descripcion" rows="3" @error('descripcion') aria-invalid="true" aria-describedby="descripcion-error" @enderror class="w-full px-3.5 py-2.5 rounded bg-surface-container-low text-sm focus:outline-none focus:ring-1 focus:ring-secondary">{{ old('descripcion', $prenda->descripcion) }}</textarea>
            @error('descripcion')
                <p id="descripcion-error" class="text-xs font-medium text-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-[120px_1fr] gap-space-md items-center">
            <img id="product-image-preview" src="{{ $prenda->imagenUrl() }}" alt="Imagen de {{ $prenda->nombre }}" class="w-28 h-36 object-cover rounded bg-surface-container-low" />
            <div class="flex flex-col gap-1.5 min-w-0">
                <label for="imagen" class="text-[11px] font-semibold uppercase tracking-[0.08em] text-on-surface-variant">Cambiar fotografía (opcional)</label>
                <input id="imagen" name="imagen" type="file" accept="image/jpeg,image/png,image/webp" @error('imagen') aria-invalid="true" aria-describedby="imagen-error" @enderror class="w-full min-h-11 px-3 py-2 rounded bg-surface-container-low text-sm file:mr-3 file:rounded file:border-0 file:bg-primary file:px-3 file:py-2 file:text-xs file:font-semibold file:text-on-primary" />
                <p class="text-xs text-on-surface-variant">JPG, PNG o WebP; máximo 5 MB. Si no seleccionas una imagen, se conserva la actual.</p>
                @error('imagen')
                    <p id="imagen-error" class="text-xs font-medium text-error">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <input type="hidden" name="activo" value="0" />
        <div class="flex flex-col gap-1.5">
            <label class="flex items-center gap-3 text-sm text-on-surface">
                <input type="checkbox" name="activo" value="1" @checked(old('activo', $prenda->activo)) @error('activo') aria-invalid="true" aria-describedby="activo-error" @enderror class="size-4 accent-secondary" />
                Mostrar producto en el catálogo público
            </label>
            @error('activo')
                <p id="activo-error" class="text-xs font-medium text-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex flex-col-reverse sm:flex-row sm:justify-end gap-3 pt-2">
            <a href="{{ route('inventario.index') }}" class="inline-flex min-h-11 items-center justify-center px-5 rounded bg-surface-container-low text-sm font-semibold">Cancelar</a>
            <button type="submit" class="min-h-11 px-5 rounded bg-primary text-on-primary text-sm font-semibold hover:bg-primary-container">Guardar cambios</button>
        </div>
    </form>
</section>
@endsection

@push('scripts')
<script>
    const imageInput = document.getElementById('imagen');
    const imagePreview = document.getElementById('product-image-preview');
    const originalImageUrl = imagePreview.src;
    let previewUrl = null;

    imageInput.addEventListener('change', () => {
        if (previewUrl) URL.revokeObjectURL(previewUrl);
        const image = imageInput.files[0];
        if (!image) {
            imagePreview.src = originalImageUrl;
            return;
        }

        previewUrl = URL.createObjectURL(image);
        imagePreview.src = previewUrl;
    });
</script>
@endpush
