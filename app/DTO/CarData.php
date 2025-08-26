<?php

namespace App\DTO;

use App\Models\Car;
use Spatie\LaravelData\Data;

class CarData extends Data
{
    public function __construct(
        public int $id,
        public int $brand_id,
        public int $car_model_id,
        public ?int $year,
        public ?int $mileage,
        public ?string $color,
        public ?int $user_id
    ) {
    }

    public static function fromModel(Car $car): self
    {
        return new self(
            id: $car->id,
            brand_id: $car->brand_id,
            car_model_id: $car->car_model_id,
            year: $car->year,
            mileage: $car->mileage,
            color: $car->color,
            user_id: $car->user_id,
        );
    }
}
