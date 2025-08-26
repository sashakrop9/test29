<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Ресурс бренда.
 *
 * @mixin \App\DTO\BrandData
 */
class BrandResource extends JsonResource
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
            'name' => $this->name,
        ];
    }
}
