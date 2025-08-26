<?php

namespace Database\Seeders;

use App\Models\Brand;
use App\Models\CarModel;
use Illuminate\Database\Seeder;

class CarModelSeeder extends Seeder
{
    public function run(): void
    {
        // Ensure brands are seeded first
        $brandsByName = Brand::query()->pluck('id', 'name');

        $data = [
            'Toyota' => ['Corolla', 'Camry', 'RAV4', 'Yaris', 'Land Cruiser'],
            'BMW' => ['3 Series', '5 Series', 'X3', 'X5', '1 Series'],
            'Audi' => ['A3', 'A4', 'A6', 'Q5', 'Q7'],
            'Mercedes-Benz' => ['A-Class', 'C-Class', 'E-Class', 'GLC', 'GLE'],
            'Volkswagen' => ['Golf', 'Passat', 'Tiguan', 'Polo', 'Touareg'],
            'Honda' => ['Civic', 'Accord', 'CR-V', 'Fit', 'HR-V'],
            'Ford' => ['Focus', 'Fiesta', 'Mondeo', 'Kuga', 'Explorer'],
            'Hyundai' => ['Elantra', 'Sonata', 'Tucson', 'Santa Fe', 'Accent'],
            'Kia' => ['Rio', 'Ceed', 'Sportage', 'Sorento', 'Optima'],
            'Nissan' => ['Micra', 'Tiida', 'Qashqai', 'X-Trail', 'Altima'],
        ];

        foreach ($data as $brandName => $models) {
            $brandId = $brandsByName[$brandName] ?? null;
            if (!$brandId) {
                // Skip if brand not present (shouldn't happen if BrandSeeder ran)
                continue;
            }
            foreach ($models as $modelName) {
                CarModel::firstOrCreate([
                    'brand_id' => $brandId,
                    'name' => $modelName,
                ]);
            }
        }
    }
}
