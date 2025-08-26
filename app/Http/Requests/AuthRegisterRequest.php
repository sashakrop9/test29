<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Запрос на регистрацию нового пользователя.
 */
class AuthRegisterRequest extends FormRequest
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
     * Правила валидации входных данных для регистрации.
     *
     * @return array Правила валидации.
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string'],
            'device_name' => ['sometimes', 'string', 'max:255'],
        ];
    }
}
