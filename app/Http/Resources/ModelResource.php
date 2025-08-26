<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Ресурс модели автомобиля.
 *
 * @mixin \App\DTO\ModelData
 */
class ModelResource extends JsonResource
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
            'name' => $this->name,
        ];
    }
}
