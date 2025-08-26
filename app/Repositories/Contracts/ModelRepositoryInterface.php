<?php

namespace App\Repositories\Contracts;

use Illuminate\Support\Collection;

/**
 * Контракт репозитория моделей автомобилей.
 */
interface ModelRepositoryInterface
{
    /**
     * Получить все модели.
     *
     * @return Collection<int, \App\Models\CarModel>
     */
    public function all(): Collection;

    /**
     * Получить модели по идентификатору бренда.
     *
     * @param int $brandId Идентификатор бренда.
     * @return Collection<int, \App\Models\CarModel>
     */
    public function byBrand(int $brandId): Collection;
}
