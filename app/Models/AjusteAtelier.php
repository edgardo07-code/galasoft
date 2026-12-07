<?php

namespace App\Models;

use App\Models\Concerns\BelongsToEmpresa;
use App\Support\TenantContext;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class AjusteAtelier extends Model
{
    use BelongsToEmpresa;

    protected $table = 'ajustes_atelier';

    protected $fillable = [
        'nombre_comercial',
        'estilista_principal',
        'direccion_salon',
        'telefono_conserjeria',
        'horario_atencion',
        'porcentaje_anticipo',
        'dias_alquiler_sugeridos',
        'duracion_cita_minutos',
        'logo_path',
        'tema',
        'color_primario',
        'color_acento',
        'estilo_tarjetas',
        'estilo_navbar',
        'cookies_analitica',
        'cookies_marketing',
        'url_politica_privacidad',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'porcentaje_anticipo' => 'integer',
            'dias_alquiler_sugeridos' => 'integer',
            'duracion_cita_minutos' => 'integer',
            'cookies_analitica' => 'boolean',
            'cookies_marketing' => 'boolean',
        ];
    }

    public static function actual(): self
    {
        return static::first() ?? new static([
            'nombre_comercial' => app(TenantContext::class)->empresa()?->nombre_comercial ?? 'GalaSoft Atelier',
            'estilista_principal' => 'Elena Morales · Modista Jefe',
            'direccion_salon' => 'Calle 93 # 12-45, Salón Privado · Bogotá',
            'telefono_conserjeria' => '+57 (601) 742 8890',
            'horario_atencion' => 'Lun – Sáb · 10:00 a 19:00',
            'porcentaje_anticipo' => 30,
            'dias_alquiler_sugeridos' => 2,
            'duracion_cita_minutos' => 45,
            'logo_path' => null,
            'tema' => 'atelier',
            'estilo_tarjetas' => 'editorial',
            'estilo_navbar' => 'classic',
            'cookies_analitica' => false,
            'cookies_marketing' => false,
            'url_politica_privacidad' => null,
        ]);
    }

    public function logoUrl(): ?string
    {
        return $this->logo_path !== null
            ? Storage::disk('public')->url($this->logo_path)
            : null;
    }

    /**
     * @return array<string, string>
     */
    public function themeTokens(): array
    {
        $theme = config('galasoft.brand_themes.'.($this->tema ?? 'atelier'), config('galasoft.brand_themes.atelier'));
        $primary = $this->color_primario ?: $theme['primary'];

        $theme['primary'] = $primary;
        $theme['primary_container'] = $this->darkenHex($primary, 0.16);
        $theme['on_primary'] = $this->contrastingTextColor($primary);
        $theme['secondary'] = $this->color_acento ?: $theme['secondary'];

        return $theme;
    }

    private function darkenHex(string $hex, float $amount): string
    {
        $channels = array_map(
            static fn (string $channel): int => (int) round(hexdec($channel) * (1 - $amount)),
            str_split(substr($hex, 1), 2),
        );

        return sprintf('#%02x%02x%02x', ...$channels);
    }

    private function contrastingTextColor(string $hex): string
    {
        $channels = array_map(
            static function (string $channel): float {
                $value = hexdec($channel) / 255;

                return $value <= 0.04045 ? $value / 12.92 : (($value + 0.055) / 1.055) ** 2.4;
            },
            str_split(substr($hex, 1), 2),
        );
        $luminance = 0.2126 * $channels[0] + 0.7152 * $channels[1] + 0.0722 * $channels[2];
        $whiteContrast = 1.05 / ($luminance + 0.05);
        $blackContrast = ($luminance + 0.05) / 0.05;

        return $whiteContrast >= $blackContrast ? '#ffffff' : '#1f2937';
    }
}
