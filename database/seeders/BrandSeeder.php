<?php

namespace Database\Seeders;

use App\Models\Brand;
use Illuminate\Database\Seeder;

class BrandSeeder extends Seeder
{
    public function run(): void
    {
        $brands = [
            'Toyota',
            'BMW',
            'Audi',
            'Mercedes-Benz',
            'Volkswagen',
            'Honda',
            'Ford',
            'Hyundai',
            'Kia',
            'Nissan',
        ];

        foreach ($brands as $name) {
            Brand::firstOrCreate(['name' => $name]);
        }
    }
}
