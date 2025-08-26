<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Модель "Марка автомобиля".
 *
 * Описывает бренд (марку) и связи с моделями и автомобилями.
 *
 * @property int $id Идентификатор
 * @property string $name Название марки
 * @property \Illuminate\Support\Carbon|null $created_at Дата создания
 * @property \Illuminate\Support\Carbon|null $updated_at Дата обновления
 *
 * @property-read \Illuminate\Database\Eloquent\Collection<int, CarModel> $models Связанные модели авто
 * @property-read \Illuminate\Database\Eloquent\Collection<int, Car> $cars Связанные автомобили
 */
class Brand extends Model
{
    use HasFactory;

    /**
     * Разрешённые для массового заполнения поля.
     *
     * @var list<string>
     */
    protected $fillable = ['name'];

    /**
     * Связь: у марки много моделей.
     *
     * @return HasMany<CarModel>
     */
    public function models(): HasMany
    {
        return $this->hasMany(CarModel::class);
    }

    /**
     * Связь: у марки много автомобилей.
     *
     * @return HasMany<Car>
     */
    public function cars(): HasMany
    {
        return $this->hasMany(Car::class);
    }
}
