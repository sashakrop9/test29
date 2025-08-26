<?php

namespace App\Repositories\Eloquent;

use App\Models\Brand;
use App\Repositories\Contracts\BrandRepositoryInterface;
use Illuminate\Support\Collection;

/**
 * Eloquent-реализация репозитория брендов.
 */
class BrandRepository implements BrandRepositoryInterface
{
    /**
     * Получить все бренды.
     *
     * @return Collection<int, Brand>
     */
    public function all(): Collection
    {
        return Brand::query()->orderBy('name')->get();
    }
}
