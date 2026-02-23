<?php

namespace App\Support;

class TenantContext
{
    protected ?int $companyId = null;

    public function setTenantId(int $companyId): void
    {
        $this->companyId = $companyId;
    }

    public function getTenantId(): ?int
    {
        return $this->companyId;
    }
}
