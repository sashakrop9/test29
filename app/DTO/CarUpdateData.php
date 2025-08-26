<?php

namespace App\DTO;

use Spatie\LaravelData\Data;

class CarUpdateData extends Data
{
    public function __construct(
        public ?int $brand_id,
        public ?int $car_model_id,
        public ?int $year,
        public ?int $mileage,
        public ?string $color,
    ) {
    }
}
