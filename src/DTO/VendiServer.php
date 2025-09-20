<?php

namespace App\DTO;

readonly class VendiServer extends AbstractResource
{
    public function getServerId(): int
    {
        return $this->getId();
    }

    public function getServerName(): string
    {
        return $this->getName();
    }

    protected function getResourceNameKey(): string
    {
        return 'name';
    }
}
