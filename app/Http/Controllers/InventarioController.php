<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\Prenda;
use App\Models\UnidadPrenda;
use App\Support\EncryptedId;
use App\Support\TenantContext;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class InventarioController extends Controller
{
    public function index(Request $request, string $empresa): View
    {
        $query = UnidadPrenda::with(['prenda.categoria'])->orderBy('id');

        if ($search = trim((string) $request->query('q', ''))) {
            $query->where(function ($sub) use ($search): void {
                $sub->where('sku', 'like', "%{$search}%")
                    ->orWhere('talla', 'like', "%{$search}%")
                    ->orWhere('color', 'like', "%{$search}%")
                    ->orWhereHas('prenda', function ($q) use ($search): void {
                        $q->where('nombre', 'like', "%{$search}%")
                            ->orWhere('composicion_tela', 'like', "%{$search}%");
                    });
            });
        }

        $estadoActivo = $request->query('estado', 'todos');

        if ($estadoActivo === 'en_alquiler') {
            $query->whereIn('estado', ['alquilado', 'reservado']);
        } elseif ($estadoActivo && $estadoActivo !== 'todos') {
            $query->where('estado', $estadoActivo);
        }

        return view('inventario.index', [
            'unidades' => $query->get(),
            'prendas' => Prenda::with('categoria')->orderBy('nombre')->get(),
            'categorias' => Categoria::orderBy('id')->get(),
            'estadoActivo' => $estadoActivo ?: 'todos',
            'metricas' => [
                'total' => UnidadPrenda::count(),
                'en_alquiler' => UnidadPrenda::whereIn('estado', ['alquilado', 'reservado'])->count(),
                'tintoreria' => UnidadPrenda::where('estado', 'tintoreria_mantenimiento')->count(),
                'disponibles' => UnidadPrenda::where('estado', 'disponible')->count(),
            ],
        ]);
    }

    public function store(Request $request, string $empresa): RedirectResponse
    {
        $request->merge(['categoria_id' => EncryptedId::decode($request->input('categoria_id'))]);
        $empresaId = app(TenantContext::class)->requireId();
        $validated = $request->validate([
            'nombre' => ['required', 'string', 'max:180'],
            'composicion_tela' => ['required', 'string', 'max:150'],
            'categoria_id' => ['required', Rule::exists('categorias', 'id')->where('empresa_id', $empresaId)],
            'talla' => ['required', 'string', 'max:20'],
            'color' => ['nullable', 'string', 'max:60'],
            'tarifa_alquiler_dia' => ['required', 'numeric', 'min:50000', 'max:99999999.99'],
            'deposito_garantia' => ['nullable', 'numeric', 'min:0', 'max:99999999.99'],
            'descripcion' => ['nullable', 'string'],
            'imagen' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        $imagePath = $request->file('imagen')->store('prendas', 'public');
        if ($imagePath === false) {
            abort(500, 'No fue posible guardar la imagen del producto.');
        }

        DB::transaction(function () use ($validated, $imagePath): void {
            $baseSlug = Str::slug($validated['nombre']) ?: 'prenda';
            $slug = $baseSlug;
            $suffix = 2;

            while (Prenda::where('slug', $slug)->exists()) {
                $slug = $baseSlug.'-'.$suffix++;
            }

            $prenda = Prenda::create([
                'categoria_id' => $validated['categoria_id'],
                'nombre' => $validated['nombre'],
                'slug' => $slug,
                'descripcion' => ($validated['descripcion'] ?? null) ?: "Pieza de gala confeccionada en {$validated['composicion_tela']}.",
                'composicion_tela' => $validated['composicion_tela'],
                'tarifa_alquiler_dia' => $validated['tarifa_alquiler_dia'],
                'deposito_garantia' => $validated['deposito_garantia'] ?? 50000,
                'url_imagen' => $imagePath,
                'activo' => true,
            ]);

            $consecutivo = (int) UnidadPrenda::max('id') + 101;
            do {
                $sku = '#GL-'.str_pad((string) $consecutivo, 3, '0', STR_PAD_LEFT);
                $consecutivo++;
            } while (UnidadPrenda::where('sku', $sku)->exists());

            UnidadPrenda::create([
                'prenda_id' => $prenda->id,
                'sku' => $sku,
                'talla' => $validated['talla'],
                'color' => ($validated['color'] ?? null) ?: 'Estándar',
                'estado' => 'disponible',
                'token_codigo_qr' => 'QR-'.strtoupper(Str::random(10)),
            ]);
        });

        return back()->with('status', 'Prenda incorporada al inventario.');
    }

    public function edit(string $empresa, Prenda $prenda): View
    {
        return view('inventario.prendas.edit', [
            'prenda' => $prenda,
            'categorias' => Categoria::orderBy('nombre')->get(),
        ]);
    }

    public function updatePrenda(Request $request, string $empresa, Prenda $prenda): RedirectResponse
    {
        $request->merge(['categoria_id' => EncryptedId::decode($request->input('categoria_id'))]);
        $empresaId = app(TenantContext::class)->requireId();
        $validated = $request->validate([
            'nombre' => ['required', 'string', 'max:180'],
            'categoria_id' => ['required', Rule::exists('categorias', 'id')->where('empresa_id', $empresaId)],
            'composicion_tela' => ['required', 'string', 'max:150'],
            'tarifa_alquiler_dia' => ['required', 'numeric', 'min:50000', 'max:99999999.99'],
            'deposito_garantia' => ['nullable', 'numeric', 'min:0', 'max:99999999.99'],
            'descripcion' => ['nullable', 'string'],
            'activo' => ['required', 'boolean'],
            'imagen' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        $validated['slug'] = Str::slug($validated['nombre']);
        validator(
            ['slug' => $validated['slug']],
            ['slug' => ['required', 'string', Rule::unique('prendas', 'slug')->ignore($prenda->id)]],
            ['slug.unique' => 'Ya existe un producto con un nombre muy similar. Usa un nombre diferente.'],
            ['slug' => 'nombre del producto']
        )->validate();

        $oldImage = $prenda->url_imagen;
        if ($request->hasFile('imagen')) {
            $imagePath = $request->file('imagen')->store('prendas', 'public');
            if ($imagePath === false) {
                abort(500, 'No fue posible guardar la imagen del producto.');
            }
            $validated['url_imagen'] = $imagePath;
        }
        unset($validated['imagen']);

        $prenda->update($validated);

        if (isset($validated['url_imagen']) && $oldImage && Storage::disk('public')->exists($oldImage)) {
            Storage::disk('public')->delete($oldImage);
        }

        return redirect()->route('inventario.index')->with('status', 'Producto actualizado correctamente.');
    }

    public function update(Request $request, string $empresa, UnidadPrenda $inventario): RedirectResponse
    {
        $validated = $request->validate([
            'estado' => ['required', 'in:disponible,reservado,alquilado,tintoreria_mantenimiento,baja'],
            'notas' => ['nullable', 'string'],
        ]);

        $inventario->update($validated);

        return back()->with('status', "Estado de {$inventario->prenda->nombre} ({$inventario->sku}) actualizado.");
    }
}
