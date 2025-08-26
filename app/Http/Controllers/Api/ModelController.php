<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ModelResource;
use App\Models\Brand;
use App\Services\ModelService;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

/**
 * Контроллер API для моделей автомобилей.
 */
class ModelController extends Controller
{
    /**
     * @param ModelService $service Сервисный слой моделей.
     */
    public function __construct(private readonly ModelService $service)
    {
    }

    /**
     * Список всех моделей.
     *
     * @return AnonymousResourceCollection Коллекция ресурсов моделей.
     */
    public function index(): AnonymousResourceCollection
    {
        return ModelResource::collection($this->service->list());
    }

    /**
     * Список моделей по бренду.
     *
     * @param Brand $brand Экземпляр бренда из маршрута.
     * @return AnonymousResourceCollection Коллекция ресурсов моделей.
     */
    public function byBrand(Brand $brand): AnonymousResourceCollection
    {
        return ModelResource::collection($this->service->byBrand($brand->id));
    }
}
