<?php

namespace App\Models;

use App\Models\Concerns\BelongsToEmpresa;
use App\Models\Concerns\HasEncryptedRouteKey;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Reserva extends Model
{
    use BelongsToEmpresa, HasEncryptedRouteKey;

    protected $table = 'reservas';

    protected $fillable = [
        'codigo_reserva',
        'usuario_id',
        'pedido_id',
        'unidad_prenda_id',
        'fecha_inicio',
        'fecha_fin',
        'bloqueado_hasta',
        'monto_total_alquiler',
        'monto_deposito_garantia',
        'monto_abono',
        'saldo_pendiente',
        'costo_envio',
        'direccion_envio',
        'estado',
        'metodo_entrega',
    ];

    protected function casts(): array
    {
        return [
            'fecha_inicio' => 'date',
            'fecha_fin' => 'date',
            'bloqueado_hasta' => 'date',
            'monto_total_alquiler' => 'decimal:2',
            'monto_deposito_garantia' => 'decimal:2',
            'monto_abono' => 'decimal:2',
            'saldo_pendiente' => 'decimal:2',
            'costo_envio' => 'decimal:2',
        ];
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }

    public function pedido(): BelongsTo
    {
        return $this->belongsTo(Pedido::class, 'pedido_id');
    }

    public function unidadPrenda(): BelongsTo
    {
        return $this->belongsTo(UnidadPrenda::class, 'unidad_prenda_id');
    }

    public function pagos(): HasMany
    {
        return $this->hasMany(Pago::class, 'reserva_id');
    }

    public function citas(): HasMany
    {
        return $this->hasMany(Cita::class, 'reserva_id');
    }
}
