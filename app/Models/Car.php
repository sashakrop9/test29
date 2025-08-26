<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Модель "Автомобиль".
 *
 * Представляет конкретный автомобиль.
 *
 * @property int $id Идентификатор
 * @property int $brand_id Идентификатор марки
 * @property int $car_model_id Идентификатор модели
 * @property int|null $year Год выпуска (опционально)
 * @property int|null $mileage Пробег (опционально)
 * @property string|null $color Цвет (опционально)
 * @property int|null $user_id Идентификатор пользователя-владельца (опционально)
 * @property \Illuminate\Support\Carbon|null $created_at Дата создания
 * @property \Illuminate\Support\Carbon|null $updated_at Дата обновления
 *
 * @property-read Brand $brand Связанная марка
 * @property-read CarModel $model Связанная модель
 * @property-read User|null $user Связанный пользователь
 */
class Car extends Model
{
    use HasFactory;

    /**
     * Разрешённые для массового заполнения поля.
     *
     * @var list<string>
     */
    protected $fillable = [
        'brand_id',
        'car_model_id',
        'year',
        'mileage',
        'color',
        'user_id',
    ];

    /**
     * Связь: автомобиль принадлежит марке.
     *
     * @return BelongsTo<Brand, Car>
     */
    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class);
    }

    /**
     * Связь: автомобиль принадлежит модели.
     *
     * @return BelongsTo<CarModel, Car>
     */
    public function model(): BelongsTo
    {
        return $this->belongsTo(CarModel::class, 'car_model_id');
    }

    /**
     * Связь: автомобиль может принадлежать пользователю.
     *
     * @return BelongsTo<User, Car>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
