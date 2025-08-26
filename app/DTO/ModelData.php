<?php

namespace App\DTO;

use App\Models\CarModel;
use Spatie\LaravelData\Data;

class ModelData extends Data
{
    public function __construct(
        public int $id,
        public int $brand_id,
        public string $name
    ) {
    }

    public static function fromModel(CarModel $model): self
    {
        return new self(
            id: $model->id,
            brand_id: $model->brand_id,
            name: $model->name,
        );
    }
}
