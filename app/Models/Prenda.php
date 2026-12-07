<?php

namespace App\Models;

use App\Models\Concerns\BelongsToEmpresa;
use App\Models\Concerns\HasEncryptedRouteKey;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class Prenda extends Model
{
    use BelongsToEmpresa, HasEncryptedRouteKey;

    protected $table = 'prendas';

    protected $fillable = [
        'categoria_id',
        'nombre',
        'slug',
        'descripcion',
        'composicion_tela',
        'tarifa_alquiler_dia',
        'deposito_garantia',
        'url_imagen',
        'activo',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'tarifa_alquiler_dia' => 'decimal:2',
            'deposito_garantia' => 'decimal:2',
            'activo' => 'boolean',
        ];
    }

    public function categoria(): BelongsTo
    {
        return $this->belongsTo(Categoria::class, 'categoria_id');
    }

    public function imagenes(): HasMany
    {
        return $this->hasMany(ImagenPrenda::class, 'prenda_id')->orderBy('orden');
    }

    public function unidades(): HasMany
    {
        return $this->hasMany(UnidadPrenda::class, 'prenda_id');
    }

    public function imagenUrl(): string
    {
        $url = $this->url_imagen;

        if ($url && (str_starts_with($url, 'http://') || str_starts_with($url, 'https://'))) {
            return $url;
        }

        if ($url && file_exists(public_path($url))) {
            return asset($url);
        }

        if ($url && Storage::disk('public')->exists($url)) {
            return Storage::url($url);
        }

        $mapped = match ($this->slug) {
            'vestido-colonne', 'vestido-silk-column-champagne' => 'images/colonne.jpg',
            'smoking-savile', 'esmoquin-velvet-midnight' => 'images/savile.jpg',
            'vestido-aurelia' => 'images/aurelia.jpg',
            'traje-milano' => 'images/milano.jpg',
            'vestido-de-gala-aura-esmeralda' => 'images/etoile.jpg',
            'vestido-escote-bardot-noir' => 'images/nocturne.jpg',
            default => 'images/colonne.jpg',
        };

        return asset($mapped);
    }
}
