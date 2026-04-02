<?php

namespace Database\Seeders;

use App\Models\materials;
use Illuminate\Database\Seeder;

class MaterialSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $materials = [
            [
                'code' => 'M001',
                'name' => 'White Oak',
                'brand' => 'Egger',
                'note' => 'Sample seeded material',
                'is_active' => true,
            ],
            [
                'code' => 'M002',
                'name' => 'Walnut',
                'brand' => 'Finsa',
                'note' => 'Sample seeded material',
                'is_active' => true,
            ],
            [
                'code' => 'M003',
                'name' => 'Matte White',
                'brand' => 'Aica',
                'note' => 'Sample seeded material',
                'is_active' => true,
            ],
        ];

        foreach ($materials as $item) {
            materials::updateOrCreate(
                ['code' => $item['code']],
                $item
            );
        }
    }
}
