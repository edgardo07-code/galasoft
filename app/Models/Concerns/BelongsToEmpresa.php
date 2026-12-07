<?php

namespace App\Models\Concerns;

use App\Support\TenantContext;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use LogicException;

trait BelongsToEmpresa
{
    protected static function bootBelongsToEmpresa(): void
    {
        static::addGlobalScope('empresa', function (Builder $builder): void {
            $empresaId = app(TenantContext::class)->id();

            if ($empresaId === null) {
                $builder->whereRaw('1 = 0');

                return;
            }

            $builder->where($builder->getModel()->qualifyColumn('empresa_id'), $empresaId);
        });

        static::creating(function (Model $model): void {
            $empresaId = app(TenantContext::class)->id();

            if ($empresaId === null) {
                throw new LogicException('No se puede crear un registro sin una empresa activa.');
            }

            $model->setAttribute('empresa_id', $empresaId);
        });
    }
}
