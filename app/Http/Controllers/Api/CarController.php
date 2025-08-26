<?php

namespace App\Http\Controllers\Api;

use App\DTO\CarCreateData;
use App\DTO\CarUpdateData;
use App\Http\Controllers\Controller;
use App\Http\Requests\CarStoreRequest;
use App\Http\Requests\CarUpdateRequest;
use App\Http\Resources\CarIndexResource;
use App\Http\Resources\CarResource;
use App\Models\Car;
use App\Services\CarService;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Контроллер API для управления автомобилями.
 */
class CarController extends Controller
{
    /**
     * @param CarService $service Сервисный слой для операций с автомобилями.
     */
    public function __construct(private readonly CarService $service)
    {
    }

    /**
     * Список автомобилей (с пагинацией) с возможной фильтрацией по текущему пользователю.
     *
     * @param Request $request HTTP-запрос (читает параметр per_page).
     * @return CarIndexResource Ресурс со списком и метаданными пагинации.
     */
    public function index(Request $request): CarIndexResource
    {
        $perPage = (int) ($request->query('per_page', 15));
        $userId = auth()->check() ? auth()->id() : null;
        $result = $this->service->list($perPage, $userId);
        return new CarIndexResource($result);
    }

    /**
     * Показать один автомобиль (с проверкой доступа пользователя, если он авторизован).
     *
     * @param Car $car Модель автомобиля из маршрута.
     * @return JsonResource Ресурс автомобиля.
     */
    public function show(Car $car): JsonResource
    {
        $userId = auth()->check() ? auth()->id() : null;
        if ($userId !== null && $car->user_id !== $userId) {
            abort(Response::HTTP_FORBIDDEN, 'Forbidden');
        }
        return new CarResource($this->service->find($car->id, $userId));
    }

    /**
     * Создать новый автомобиль.
     * Если пользователь авторизован — привязывает автомобиль к нему.
     *
     * @param CarStoreRequest $request Валидированный запрос на создание.
     * @return \Illuminate\Http\JsonResponse Ответ с ресурсом и статусом 201.
     */
    public function store(CarStoreRequest $request): \Illuminate\Http\JsonResponse
    {
        $dto = CarCreateData::from($request->validated());
        if (auth()->check()) {
            $data = $dto->toArray();
            $data['user_id'] = auth()->id();
            $dto = CarCreateData::from($data);
        }
        $car = $this->service->create($dto);
        return (new CarResource($car))->response()->setStatusCode(Response::HTTP_CREATED);
    }

    /**
     * Обновить данные автомобиля (с проверкой доступа).
     *
     * @param CarUpdateRequest $request Валидированный запрос на обновление.
     * @param Car $car Обновляемая модель автомобиля.
     * @return JsonResource Ресурс обновлённого автомобиля.
     */
    public function update(CarUpdateRequest $request, Car $car): JsonResource
    {
        $userId = auth()->check() ? auth()->id() : null;
        if ($userId !== null && $car->user_id !== $userId) {
            abort(Response::HTTP_FORBIDDEN, 'Forbidden');
        }
        $dto = CarUpdateData::from($request->validated());
        $updated = $this->service->update($car, $dto);
        return new CarResource($updated);
    }

    /**
     * Удалить автомобиль (с проверкой доступа).
     *
     * @param Car $car Удаляемая модель автомобиля.
     * @return \Illuminate\Http\Response Пустой ответ 204.
     */
    public function destroy(Car $car)
    {
        $userId = auth()->check() ? auth()->id() : null;
        if ($userId !== null && $car->user_id !== $userId) {
            abort(Response::HTTP_FORBIDDEN, 'Forbidden');
        }
        $this->service->delete($car);
        return response()->noContent();
    }
}
