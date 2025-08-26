<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Запрос на обновление автомобиля.
 */
class CarUpdateRequest extends FormRequest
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
            'brand_id' => ['sometimes', 'integer', 'exists:brands,id'],
            'car_model_id' => ['sometimes', 'integer', 'exists:car_models,id'],
            'year' => ['sometimes', 'nullable', 'integer', 'min:1886', 'max:' . (int) date('Y') + 1],
            'mileage' => ['sometimes', 'nullable', 'integer', 'min:0'],
            'color' => ['sometimes', 'nullable', 'string', 'max:255'],
        ];
    }
}
