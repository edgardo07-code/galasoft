<?php

namespace App\Models;

use App\Models\Concerns\BelongsToEmpresa;
use App\Models\Concerns\HasEncryptedRouteKey;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class UnidadPrenda extends Model
{
    use BelongsToEmpresa, HasEncryptedRouteKey;

    public const ESTADOS = [
        'disponible' => 'Disponible',
        'reservado' => 'Reservado',
        'alquilado' => 'Alquilado',
        'tintoreria_mantenimiento' => 'Tintorería',
        'baja' => 'De baja',
    ];

    protected $table = 'unidades_prenda';

    protected $fillable = [
        'prenda_id',
        'sku',
        'talla',
        'color',
        'estado',
        'token_codigo_qr',
        'notas',
    ];

    public function prenda(): BelongsTo
    {
        return $this->belongsTo(Prenda::class, 'prenda_id');
    }

    public function itemsCarrito(): HasMany
    {
        return $this->hasMany(ItemCarrito::class, 'unidad_prenda_id');
    }

    public function reservas(): HasMany
    {
        return $this->hasMany(Reserva::class, 'unidad_prenda_id');
    }

    public function citas(): HasMany
    {
        return $this->hasMany(Cita::class, 'unidad_prenda_id');
    }

    public function etiquetaEstado(): string
    {
        return self::ESTADOS[$this->estado] ?? ucfirst($this->estado);
    }
}
