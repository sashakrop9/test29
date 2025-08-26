<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Ресурс автомобиля.
 *
 * @mixin \App\DTO\CarData
 */
class CarResource extends JsonResource
{
    /**
     * Преобразование ресурса в массив.
     *
     * @param Request $request Текущий HTTP-запрос.
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'brand_id' => $this->brand_id,
            'car_model_id' => $this->car_model_id,
            'year' => $this->year,
            'mileage' => $this->mileage,
            'color' => $this->color,
            'user_id' => $this->user_id,
        ];
    }
}
