<?php

namespace App\Repositories\Eloquent;

use App\Models\CarModel;
use App\Repositories\Contracts\ModelRepositoryInterface;
use Illuminate\Support\Collection;

/**
 * Eloquent-реализация репозитория моделей автомобилей.
 */
class ModelRepository implements ModelRepositoryInterface
{
    /**
     * Получить все модели.
     *
     * @return Collection<int, CarModel>
     */
    public function all(): Collection
    {
        return CarModel::query()->orderBy('name')->get();
    }

    /**
     * Получить модели по бренду.
     *
     * @param int $brandId Идентификатор бренда.
     * @return Collection<int, CarModel>
     */
    public function byBrand(int $brandId): Collection
    {
        return CarModel::query()
            ->where('brand_id', $brandId)
            ->orderBy('name')
            ->get();
    }
}
