<?php

namespace App\Models\Concerns;

use App\Support\EncryptedId;
use Illuminate\Database\Eloquent\Builder;

trait HasEncryptedRouteKey
{
    public function getRouteKey(): string
    {
        return EncryptedId::encode((string) $this->getKey());
    }

    public function resolveRouteBindingQuery($query, $value, $field = null): Builder
    {
        if ($field !== null && $field !== $this->getRouteKeyName()) {
            return parent::resolveRouteBindingQuery($query, $value, $field);
        }

        $key = EncryptedId::decode($value);

        if ($key === null) {
            return $query->whereRaw('1 = 0');
        }

        return parent::resolveRouteBindingQuery($query, (string) $key, $field);
    }
}
