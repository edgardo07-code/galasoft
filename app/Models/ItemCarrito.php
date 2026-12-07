<?php

namespace App\Models;

use App\Models\Concerns\BelongsToEmpresa;
use App\Models\Concerns\HasEncryptedRouteKey;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ItemCarrito extends Model
{
    use BelongsToEmpresa, HasEncryptedRouteKey;

    protected $table = 'items_carrito';

    protected $fillable = [
        'usuario_id',
        'sesion_id',
        'unidad_prenda_id',
        'fecha_inicio',
        'fecha_fin',
        'bloqueado_hasta',
        'expira_en',
    ];

    protected function casts(): array
    {
        return [
            'fecha_inicio' => 'date',
            'fecha_fin' => 'date',
            'bloqueado_hasta' => 'date',
            'expira_en' => 'datetime',
        ];
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }

    public function unidadPrenda(): BelongsTo
    {
        return $this->belongsTo(UnidadPrenda::class, 'unidad_prenda_id');
    }
}
