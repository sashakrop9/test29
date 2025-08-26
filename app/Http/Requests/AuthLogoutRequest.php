<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Запрос на выход из системы (аннулирование текущего токена).
 */
class AuthLogoutRequest extends FormRequest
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
     * Правила валидации.
     *
     * @return array Правила валидации.
     */
    public function rules(): array
    {
        return [];
    }
}
