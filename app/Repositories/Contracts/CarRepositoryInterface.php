<?php

namespace App\Repositories\Contracts;

use App\Models\Car;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

/**
 * Контракт репозитория автомобилей.
 */
interface CarRepositoryInterface
{
    /**
     * Пагинировать автомобили с опциональной фильтрацией по пользователю.
     *
     * @param int $perPage Размер страницы.
     * @param int|null $userId Идентификатор пользователя или null.
     * @return LengthAwarePaginator<Car>
     */
    public function paginate(int $perPage = 15, ?int $userId = null): LengthAwarePaginator;

    /**
     * Найти автомобиль по идентификатору (с опциональной проверкой пользователя).
     *
     * @param int $id Идентификатор автомобиля.
     * @param int|null $userId Идентификатор пользователя или null.
     * @return Car|null
     */
    public function find(int $id, ?int $userId = null): ?Car;

    /**
     * Создать автомобиль.
     *
     * @param array $attributes Атрибуты создания.
     * @return Car
     */
    public function create(array $attributes): Car;

    /**
     * Обновить автомобиль.
     *
     * @param Car $car Экземпляр.
     * @param array $attributes Атрибуты для обновления.
     * @return Car
     */
    public function update(Car $car, array $attributes): Car;

    /**
     * Удалить автомобиль.
     *
     * @param Car $car Экземпляр.
     * @return void
     */
    public function delete(Car $car): void;
}
