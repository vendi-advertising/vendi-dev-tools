<?php

namespace App\DTO;

use SpinupWp\Resources\Resource;
use SpinupWp\Resources\ResourceCollection;
use Stringable;

abstract readonly class AbstractResource implements Stringable
{
    public function __construct(
        protected Resource $resource
    )
    {
    }

    public function getResource(): Resource
    {
        return $this->resource;
    }

    abstract protected function getResourceNameKey(): string;

    public function getId(): int
    {
        return (int)$this->resource->id;
    }

    public function getName(): string
    {
        $key = $this->getResourceNameKey();
        return $this->resource->$key;
    }

    public function __toString(): string
    {
        return $this->getName();
    }

    public static function createFromResourceCollection(ResourceCollection $resources): array
    {
        return array_map(fn(Resource $resource) => new static($resource), $resources->toArray());

    }
}
