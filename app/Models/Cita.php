<?php

namespace App\Models;

use App\Models\Concerns\BelongsToEmpresa;
use App\Models\Concerns\HasEncryptedRouteKey;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Cita extends Model
{
    use BelongsToEmpresa, HasEncryptedRouteKey;

    public const TURNOS = ['10:00', '11:00', '11:30', '14:00', '15:30', '17:00', '18:00'];

    public const ESTADOS = [
        'agendada' => 'Agendada',
        'asistida' => 'Asistida',
        'reprogramada' => 'Reprogramada',
        'cancelada' => 'Cancelada',
    ];

    protected $table = 'citas';

    protected $fillable = [
        'usuario_id',
        'unidad_prenda_id',
        'reserva_id',
        'nombre_contacto',
        'telefono_contacto',
        'fecha_cita',
        'hora_cita',
        'tipo_servicio',
        'estado',
        'notas_modista',
        'slot_activo',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'fecha_cita' => 'date',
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

    public function reserva(): BelongsTo
    {
        return $this->belongsTo(Reserva::class, 'reserva_id');
    }

    public function etiquetaEstado(): string
    {
        return self::ESTADOS[$this->estado] ?? ucfirst($this->estado);
    }
}
