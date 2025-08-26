<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\BrandController;
use App\Http\Controllers\Api\ModelController;
use App\Http\Controllers\Api\CarController;
use App\Http\Controllers\Api\AuthController;

Route::prefix('v1')->group(function () {
    // Публичные маршруты
    Route::get('/brands', [BrandController::class, 'index']);
    Route::get('/models', [ModelController::class, 'index']);
    Route::get('/brands/{brand}/models', [ModelController::class, 'byBrand']);

    // Аутентификация Sanctum
    Route::post('/auth/register', [AuthController::class, 'register']);
    Route::post('/auth/login', [AuthController::class, 'login']);

    // Защищённые маршруты
    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/auth/logout', [AuthController::class, 'logout']);
        Route::get('/auth/user', [AuthController::class, 'me']);

        Route::get('/cars', [CarController::class, 'index']);
        Route::get('/cars/{car}', [CarController::class, 'show']);
        Route::post('/cars', [CarController::class, 'store']);
        Route::put('/cars/{car}', [CarController::class, 'update']);
        Route::delete('/cars/{car}', [CarController::class, 'destroy']);
    });
});
