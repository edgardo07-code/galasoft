<?php

namespace App\Models;

use App\Models\Concerns\BelongsToEmpresa;
use App\Models\Concerns\HasEncryptedRouteKey;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pedido extends Model
{
    use BelongsToEmpresa, HasEncryptedRouteKey;

    public const ESTADOS = [
        'pendiente_abono' => 'Pendiente de abono',
        'confirmada' => 'Confirmado',
        'en_curso' => 'En curso',
        'completada' => 'Completado',
        'cancelada' => 'Cancelado',
    ];

    public const ESTADOS_ENVIO = [
        'pendiente' => 'Pendiente',
        'preparando' => 'En preparación',
        'despachado' => 'Despachado',
        'en_transito' => 'En tránsito',
        'entregado' => 'Entregado',
        'devuelto' => 'Devuelto',
    ];

    protected $fillable = [
        'codigo_pedido',
        'token_seguimiento',
        'usuario_id',
        'nombre_cliente',
        'correo_cliente',
        'telefono_cliente',
        'metodo_entrega',
        'direccion_envio',
        'subtotal_alquiler',
        'monto_deposito_garantia',
        'costo_envio',
        'total',
        'monto_abono',
        'saldo_pendiente',
        'estado',
        'estado_envio',
        'transportadora',
        'numero_guia',
        'enviado_en',
        'entregado_en',
    ];

    protected function casts(): array
    {
        return [
            'subtotal_alquiler' => 'decimal:2',
            'monto_deposito_garantia' => 'decimal:2',
            'costo_envio' => 'decimal:2',
            'total' => 'decimal:2',
            'monto_abono' => 'decimal:2',
            'saldo_pendiente' => 'decimal:2',
            'enviado_en' => 'datetime',
            'entregado_en' => 'datetime',
        ];
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }

    public function reservas(): HasMany
    {
        return $this->hasMany(Reserva::class, 'pedido_id');
    }

    public function seguimientos(): HasMany
    {
        return $this->hasMany(SeguimientoEnvio::class, 'pedido_id')->latest();
    }
}
