<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Запрос на создание автомобиля.
 */
class CarStoreRequest extends FormRequest
{
    /**
     * Авторизация запроса.
     *
     * @return bool Разрешён ли запрос.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Правила валидации входных данных.
     *
     * @return array Правила валидации.
     */
    public function rules(): array
    {
        return [
            'brand_id' => ['required', 'integer', 'exists:brands,id'],
            'car_model_id' => ['required', 'integer', 'exists:car_models,id'],
            'year' => ['nullable', 'integer', 'min:1886', 'max:' . (int) date('Y') + 1],
            'mileage' => ['nullable', 'integer', 'min:0'],
            'color' => ['nullable', 'string', 'max:255'],
        ];
    }
}
