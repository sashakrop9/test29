<?php

namespace App\Repositories\Eloquent;

use App\Models\Car;
use App\Repositories\Contracts\CarRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

/**
 * Eloquent-реализация репозитория автомобилей.
 */
class CarRepository implements CarRepositoryInterface
{
    /**
        * Пагинация автомобилей с опциональной фильтрацией по пользователю.
        *
        * @param int $perPage Размер страницы.
        * @param int|null $userId Идентификатор пользователя или null.
        * @return LengthAwarePaginator<Car>
        */
    public function paginate(int $perPage = 15, ?int $userId = null): LengthAwarePaginator
    {
        $query = Car::query()->with(['brand', 'model']);
        if ($userId !== null) {
            $query->where('user_id', $userId);
        }
        return $query->orderByDesc('id')->paginate($perPage);
    }

    /**
     * Найти автомобиль по идентификатору.
     *
     * @param int $id Идентификатор автомобиля.
     * @param int|null $userId Идентификатор пользователя или null.
     * @return Car|null
     */
    public function find(int $id, ?int $userId = null): ?Car
    {
        $query = Car::query()->with(['brand', 'model'])->whereKey($id);
        if ($userId !== null) {
            $query->where('user_id', $userId);
        }
        return $query->first();
    }

    /**
     * Создать новый автомобиль.
     *
     * @param array $attributes Атрибуты.
     * @return Car
     */
    public function create(array $attributes): Car
    {
        return Car::create($attributes);
    }

    /**
     * Обновить существующий автомобиль.
     *
     * @param Car $car Модель.
     * @param array $attributes Атрибуты для обновления.
     * @return Car
     */
    public function update(Car $car, array $attributes): Car
    {
        $car->fill($attributes);
        $car->save();
        return $car;
    }

    /**
     * Удалить автомобиль.
     *
     * @param Car $car Модель.
     * @return void
     */
    public function delete(Car $car): void
    {
        $car->delete();
    }
}
