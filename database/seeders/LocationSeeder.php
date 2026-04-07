<?php

namespace Database\Seeders;

use App\Models\locations;
use Illuminate\Database\Seeder;

class LocationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $locations = [
            [
                'code' => 'A01',
                'name' => 'Rack A01',
                'note' => 'Primary storage rack',
                'is_active' => true,
            ],
            [
                'code' => 'B02',
                'name' => 'Rack B02',
                'note' => 'Secondary storage rack',
                'is_active' => true,
            ],
            [
                'code' => 'QC01',
                'name' => 'QC Hold',
                'note' => 'Temporary inspection area',
                'is_active' => true,
            ],
        ];

        foreach ($locations as $item) {
            locations::updateOrCreate(
                ['code' => $item['code']],
                $item
            );
        }
    }
}
