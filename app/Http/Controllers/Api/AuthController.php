<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\AuthLoginRequest;
use App\Http\Requests\AuthLogoutRequest;
use App\Http\Requests\AuthMeRequest;
use App\Http\Requests\AuthRegisterRequest;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

/**
 * Контроллер аутентификации API через Sanctum.
 */
class AuthController extends Controller
{
    /**
     * Зарегистрировать нового пользователя и выдать токен.
     *
     * @param AuthRegisterRequest $request Валидированный запрос регистрации.
     * @return array{token: string, token_type: string, user: array{id:int,name:string,email:string}}
     */
    public function register(AuthRegisterRequest $request): array
    {
        $data = $request->validated();

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => $data['password'],
        ]);

        $deviceName = $data['device_name'] ?? $request->userAgent() ?? 'api-client';
        $token = $user->createToken($deviceName, ['*']);

        return [
            'token' => $token->plainTextToken,
            'token_type' => 'Bearer',
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
            ],
        ];
    }

    /**
     * Войти и получить токен доступа.
     *
     * @param AuthLoginRequest $request Запрос с email и password.
     * @return array{token: string, token_type: string}
     * @throws ValidationException
     */
    public function login(AuthLoginRequest $request): array
    {
        $credentials = $request->validated();

        if (! Auth::attempt(['email' => $credentials['email'], 'password' => $credentials['password']])) {
            throw ValidationException::withMessages([
                'email' => ['Неверные данные для входа.'],
            ]);
        }

        /** @var \App\Models\User $user */
        $user = $request->user();

        $deviceName = $credentials['device_name'] ?? $request->userAgent() ?? 'api-client';
        $token = $user->createToken($deviceName, ['*']);

        return [
            'token' => $token->plainTextToken,
            'token_type' => 'Bearer',
        ];
    }

    /**
     * Выйти и отозвать текущий токен.
     *
     * @param AuthLogoutRequest $request Текущий аутентифицированный запрос.
     * @return array{message: string}
     */
    public function logout(AuthLogoutRequest $request): array
    {
        $user = $request->user();
        if ($user && $request->user()->currentAccessToken()) {
            $request->user()->currentAccessToken()->delete();
        }

        return ['message' => 'Вы вышли из системы.'];
    }

    /**
     * Текущий пользователь.
     *
     * @param AuthMeRequest $request Запрос.
     * @return array{id: int, name: string, email: string}
     */
    public function me(AuthMeRequest $request): array
    {
        $user = $request->user();
        return [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
        ];
    }
}
