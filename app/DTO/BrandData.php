<?php

namespace App\DTO;

use App\Models\Brand;
use Spatie\LaravelData\Data;

class BrandData extends Data
{
    public function __construct(
        public int $id,
        public string $name
    ) {
    }

    public static function fromModel(Brand $brand): self
    {
        return new self(
            id: $brand->id,
            name: $brand->name,
        );
    }
}
