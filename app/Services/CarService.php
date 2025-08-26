<?php

namespace App\Services;

use App\DTO\CarCreateData;
use App\DTO\CarData;
use App\DTO\CarUpdateData;
use App\Models\Car;
use App\Repositories\Contracts\CarRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

/**
 * Сервис работы с автомобилями.
 */
class CarService
{
    /**
     * @param CarRepositoryInterface $cars Репозиторий автомобилей.
     */
    public function __construct(
        private readonly CarRepositoryInterface $cars)
    {
    }

    /**
     * Получить список автомобилей с пагинацией и метаданными.
     *
     * @param int $perPage Размер страницы.
     * @param int|null $userId Идентификатор пользователя для фильтрации, либо null.
     * @return array{data: list<CarData>, meta: array} Данные и метаданные пагинации.
     */
    public function list(int $perPage = 15, ?int $userId = null): array
    {
        $paginator = $this->cars->paginate($perPage, $userId);
        $data = collect($paginator->items())
            ->map(fn (Car $c) => CarData::fromModel($c))
            ->values()
            ->all();

        return [
            'data' => $data,
            'meta' => [
                'current_page' => $paginator->currentPage(),
                'per_page' => $paginator->perPage(),
                'total' => $paginator->total(),
                'last_page' => $paginator->lastPage(),
            ],
        ];
    }

    /**
     * Найти автомобиль по идентификатору с учётом опциональной фильтрации по пользователю.
     *
     * @param int $id Идентификатор автомобиля.
     * @param int|null $userId Идентификатор пользователя или null.
     * @return CarData|null Найденный автомобиль или null.
     */
    public function find(int $id, ?int $userId = null): ?CarData
    {
        $car = $this->cars->find($id, $userId);
        return $car ? CarData::fromModel($car) : null;
    }

    /**
     * Создать автомобиль из DTO.
     *
     * @param CarCreateData $dto Данные для создания.
     * @return CarData Созданный автомобиль.
     */
    public function create(CarCreateData $dto): CarData
    {
        $car = $this->cars->create($dto->toArray());
        return CarData::fromModel($car);
    }

    /**
     * Обновить автомобиль по DTO.
     *
     * @param Car $car Экземпляр автомобиля для обновления.
     * @param CarUpdateData $dto Данные для обновления.
     * @return CarData Обновлённый автомобиль.
     */
    public function update(Car $car, CarUpdateData $dto): CarData
    {
        $updated = $this->cars->update($car, array_filter($dto->toArray(), fn ($v) => $v !== null));
        return CarData::fromModel($updated);
    }

    /**
     * Удалить автомобиль.
     *
     * @param Car $car Экземпляр автомобиля для удаления.
     * @return void
     */
    public function delete(Car $car): void
    {
        $this->cars->delete($car);
    }
}
