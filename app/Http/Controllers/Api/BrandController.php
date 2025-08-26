<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\BrandResource;
use App\Services\BrandService;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

/**
 * Контроллер API для брендов.
 */
class BrandController extends Controller
{
    /**
     * @param BrandService $service Сервисный слой брендов.
     */
    public function __construct(private readonly BrandService $service)
    {
    }

    /**
     * Список брендов.
     *
     * @return AnonymousResourceCollection Коллекция ресурсов брендов.
     */
    public function index(): AnonymousResourceCollection
    {
        return BrandResource::collection($this->service->list());
    }
}
