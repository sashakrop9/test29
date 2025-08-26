<?php

namespace App\Services;

use App\DTO\BrandData;
use App\Repositories\Contracts\BrandRepositoryInterface;

/**
 * Сервис работы с брендами.
 */
class BrandService
{
    /**
     * @param BrandRepositoryInterface $brands Репозиторий брендов.
     */
    public function __construct(private readonly BrandRepositoryInterface $brands)
    {
    }

    /**
     * Получить список брендов.
     *
     * @return list<BrandData> Массив DTO брендов.
     */
    public function list(): array
    {
        return $this->brands->all()
            ->map(fn ($b) => BrandData::fromModel($b))
            ->values()
            ->all();
    }
}
