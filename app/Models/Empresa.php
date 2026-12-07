<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Empresa extends Model
{
    protected $table = 'empresas';

    protected $fillable = [
        'nombre_comercial',
        'slug',
        'identificacion',
        'email_contacto',
        'telefono',
        'direccion',
        'activa',
    ];

    protected function casts(): array
    {
        return ['activa' => 'boolean'];
    }

    public function usuarios(): HasMany
    {
        return $this->hasMany(User::class, 'empresa_id');
    }

    public function dominios(): HasMany
    {
        return $this->hasMany(EmpresaDominio::class, 'empresa_id');
    }
}
