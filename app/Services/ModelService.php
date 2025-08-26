<?php

namespace App\Services;

use App\DTO\ModelData;
use App\Repositories\Contracts\ModelRepositoryInterface;

/**
 * Сервис работы с моделями автомобилей.
 */
class ModelService
{
    /**
     * @param ModelRepositoryInterface $models Репозиторий моделей.
     */
    public function __construct(private readonly ModelRepositoryInterface $models)
    {
    }

    /**
     * Получить список всех моделей.
     *
     * @return list<ModelData> Массив DTO моделей.
     */
    public function list(): array
    {
        return $this->models->all()
            ->map(fn ($m) => ModelData::fromModel($m))
            ->values()
            ->all();
    }

    /**
     * Получить список моделей по идентификатору бренда.
     *
     * @param int $brandId Идентификатор бренда.
     * @return list<ModelData> Массив DTO моделей.
     */
    public function byBrand(int $brandId): array
    {
        return $this->models->byBrand($brandId)
            ->map(fn ($m) => ModelData::fromModel($m))
            ->values()
            ->all();
    }
}
