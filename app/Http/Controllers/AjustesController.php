<?php

namespace App\Http\Controllers;

use App\Models\AjusteAtelier;
use App\Support\TenantContext;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AjustesController extends Controller
{
    public function index(string $empresa): View
    {
        return view('ajustes.index', [
            'ajustes' => AjusteAtelier::actual(),
            'brandThemes' => config('galasoft.brand_themes'),
            'cardStyles' => config('galasoft.card_styles'),
            'navbarStyles' => config('galasoft.navbar_styles'),
        ]);
    }

    public function update(Request $request, string $empresa, TenantContext $tenant): RedirectResponse
    {
        $validated = $request->validate([
            'nombre_comercial' => ['required', 'string', 'max:120'],
            'estilista_principal' => ['required', 'string', 'max:120'],
            'direccion_salon' => ['required', 'string', 'max:200'],
            'telefono_conserjeria' => ['required', 'string', 'max:40'],
            'horario_atencion' => ['required', 'string', 'max:80'],
            'porcentaje_anticipo' => ['required', 'integer', 'min:10', 'max:100'],
            'dias_alquiler_sugeridos' => ['required', 'integer', 'min:1', 'max:14'],
            'duracion_cita_minutos' => ['required', 'integer', 'min:15', 'max:180'],
            'tema' => ['required', Rule::in(array_keys(config('galasoft.brand_themes')))],
            'color_primario' => ['nullable', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'color_acento' => ['nullable', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'estilo_tarjetas' => ['required', Rule::in(array_keys(config('galasoft.card_styles')))],
            'estilo_navbar' => ['required', Rule::in(array_keys(config('galasoft.navbar_styles')))],
            'cookies_analitica' => ['nullable', 'boolean'],
            'cookies_marketing' => ['nullable', 'boolean'],
            'url_politica_privacidad' => ['nullable', 'url', 'starts_with:http://,https://', 'max:2048'],
            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'eliminar_logo' => ['nullable', 'boolean'],
        ]);

        $ajustes = AjusteAtelier::first();
        $logoAnterior = $ajustes?->logo_path;
        $logoPath = $request->boolean('eliminar_logo') ? null : $logoAnterior;

        if ($request->hasFile('logo')) {
            $logoPath = $request->file('logo')->store('branding', 'public');

            if ($logoPath === false) {
                abort(500, 'No fue posible guardar el logotipo.');
            }
        }

        unset($validated['logo'], $validated['eliminar_logo']);
        $validated['logo_path'] = $logoPath;
        $validated['cookies_analitica'] = $request->boolean('cookies_analitica');
        $validated['cookies_marketing'] = $request->boolean('cookies_marketing');

        $ajustes ??= new AjusteAtelier;
        $ajustes->fill($validated)->save();

        $tenant->empresa()?->update([
            'nombre_comercial' => $validated['nombre_comercial'],
            'direccion' => $validated['direccion_salon'],
            'telefono' => $validated['telefono_conserjeria'],
        ]);

        if ($logoAnterior !== null && $logoAnterior !== $logoPath) {
            Storage::disk('public')->delete($logoAnterior);
        }

        return back()->with('status', 'Ajustes y personalización de la tienda guardados correctamente.');
    }
}
