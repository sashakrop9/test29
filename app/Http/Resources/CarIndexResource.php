<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Обёртка списка автомобилей с метаданными из сервиса.
 *
 * @property array{data: array<int, \App\DTO\CarData>, meta: array<string, mixed>} $resource
 */
class CarIndexResource extends JsonResource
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
            'data' => CarResource::collection($this->resource['data']),
            'meta' => $this->resource['meta'] ?? [],
        ];
    }
}
