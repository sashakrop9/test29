<?php

namespace Database\Seeders;

use App\Models\Brand;
use App\Models\Car;
use App\Models\CarModel;
use App\Models\User;
use Illuminate\Database\Seeder;

class CarSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::query()->where('email', 'test@example.com')->first();

        $brands = Brand::query()->pluck('id', 'name');

        $pickModelId = function (string $brandName, string $modelName): ?int {
            $brandId = Brand::query()->where('name', $brandName)->value('id');
            if (!$brandId) {
                return null;
            }
            return CarModel::query()
                ->where('brand_id', $brandId)
                ->where('name', $modelName)
                ->value('id');
        };

        $cars = [
            ['Toyota', 'Corolla', 2015, 120000, 'white'],
            ['Toyota', 'Camry', 2019, 65000, 'black'],
            ['BMW', '3 Series', 2018, 80000, 'blue'],
            ['Audi', 'A4', 2020, 40000, 'gray'],
            ['Mercedes-Benz', 'C-Class', 2017, 90000, 'silver'],
            ['Volkswagen', 'Golf', 2016, 110000, 'red'],
            ['Honda', 'Civic', 2021, 25000, 'white'],
            ['Ford', 'Focus', 2014, 150000, 'green'],
            ['Hyundai', 'Tucson', 2019, 70000, 'black'],
            ['Kia', 'Sportage', 2018, 85000, 'blue'],
        ];

        foreach ($cars as [$brandName, $modelName, $year, $mileage, $color]) {
            $brandId = $brands[$brandName] ?? null;
            $modelId = $pickModelId($brandName, $modelName);
            if (!$brandId || !$modelId) {
                continue; // skip if relationships missing
            }

            Car::firstOrCreate(
                [
                    'brand_id' => $brandId,
                    'car_model_id' => $modelId,
                    'year' => $year,
                ],
                [
                    'mileage' => $mileage,
                    'color' => $color,
                    'user_id' => $user?->id, // may be null
                ]
            );
        }
    }
}
