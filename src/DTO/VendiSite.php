<?php

namespace App\DTO;

readonly class VendiSite extends AbstractResource
{
    public function getSiteId(): int
    {
        return (int)$this->resource->id;
    }

    public function getSiteName(): string
    {
        return $this->resource->name;
    }

    protected function getResourceNameKey(): string
    {
        return 'domain';
    }
}
