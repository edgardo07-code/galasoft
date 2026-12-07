<?php

namespace App\Models;

use App\Models\Concerns\BelongsToEmpresa;
use Spatie\Permission\Models\Role as SpatieRole;

class Role extends SpatieRole
{
    use BelongsToEmpresa;

    protected $fillable = [
        'empresa_id',
        'name',
        'guard_name',
    ];
}
