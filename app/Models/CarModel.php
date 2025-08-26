<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model as EloquentModel;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Модель "Модель автомобиля".
 *
 * Описывает конкретную модель в рамках бренда.
 *
 * @property int $id Идентификатор
 * @property int $brand_id Идентификатор бренда
 * @property string $name Название модели
 * @property \Illuminate\Support\Carbon|null $created_at Дата создания
 * @property \Illuminate\Support\Carbon|null $updated_at Дата обновления
 *
 * @property-read Brand $brand Связанный бренд
 * @property-read \Illuminate\Database\Eloquent\Collection<int, Car> $cars Связанные автомобили
 */
class CarModel extends EloquentModel
{
    use HasFactory;

    /**
     * Имя таблицы.
     * @var string
     */
    protected $table = 'car_models';

    /**
     * Разрешённые для массового заполнения поля.
     *
     * @var list<string>
     */
    protected $fillable = ['name', 'brand_id'];

    /**
     * Связь: модель принадлежит бренду.
     *
     * @return BelongsTo<Brand, CarModel>
     */
    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class);
    }

    /**
     * Связь: у модели много автомобилей.
     *
     * @return HasMany<Car>
     */
    public function cars(): HasMany
    {
        return $this->hasMany(Car::class);
    }
}
