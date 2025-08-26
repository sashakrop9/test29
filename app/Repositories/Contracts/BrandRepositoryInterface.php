<?php

namespace App\Repositories\Contracts;

use Illuminate\Support\Collection;

/**
 * Контракт репозитория брендов.
 */
interface BrandRepositoryInterface
{
    /**
     * Получить все бренды.
     *
     * @return Collection<int, \App\Models\Brand>
     */
    public function all(): Collection;
}
