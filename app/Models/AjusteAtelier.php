<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AjusteAtelier extends Model
{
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
        ];
    }

    public static function actual(): self
    {
        return static::first() ?? new static([
            'nombre_comercial' => 'GalaSoft Atelier',
            'estilista_principal' => 'Elena Morales · Modista Jefe',
            'direccion_salon' => 'Calle 93 # 12-45, Salón Privado · Bogotá',
            'telefono_conserjeria' => '+57 (601) 742 8890',
            'horario_atencion' => 'Lun – Sáb · 10:00 a 19:00',
            'porcentaje_anticipo' => 30,
            'dias_alquiler_sugeridos' => 2,
            'duracion_cita_minutos' => 45,
        ]);
    }
}
