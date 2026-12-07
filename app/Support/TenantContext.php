<?php

namespace App\Support;

use App\Models\Empresa;
use LogicException;

class TenantContext
{
    private ?Empresa $empresa = null;

    public function set(Empresa $empresa): void
    {
        $this->empresa = $empresa;
    }

    public function clear(): void
    {
        $this->empresa = null;
    }

    public function empresa(): ?Empresa
    {
        return $this->empresa;
    }

    public function id(): ?int
    {
        return $this->empresa?->getKey();
    }

    public function requireId(): int
    {
        return $this->id() ?? throw new LogicException('No hay una empresa activa para esta operación.');
    }
}
