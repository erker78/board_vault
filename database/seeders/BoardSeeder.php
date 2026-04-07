<?php

namespace Database\Seeders;

use App\Models\boards;
use App\Models\locations;
use App\Models\materials;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class BoardSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $materialOak = materials::query()->where('code', 'M001')->first();
        $materialWalnut = materials::query()->where('code', 'M002')->first();
        $locationA01 = locations::query()->where('code', 'A01')->first();
        $locationB02 = locations::query()->where('code', 'B02')->first();

        if (! $materialOak || ! $materialWalnut || ! $locationA01 || ! $locationB02) {
            return;
        }

        $boards = [
            [
                'board_code' => 'B00001',
                'board_uid' => (string) Str::uuid(),
                'material_id' => $materialOak->id,
                'location_id' => $locationA01->id,
                'length_mm' => 2440,
                'width_mm' => 1220,
                'thickness_mm' => 18,
                'status' => boards::STATUS_IN_STOCK,
                'inbound_at' => now()->subDays(3),
                'last_moved_at' => now()->subDays(3),
                'note' => 'Sample board stock',
            ],
            [
                'board_code' => 'B00002',
                'board_uid' => (string) Str::uuid(),
                'material_id' => $materialWalnut->id,
                'location_id' => $locationB02->id,
                'length_mm' => 2440,
                'width_mm' => 1220,
                'thickness_mm' => 25,
                'status' => boards::STATUS_RESERVED,
                'inbound_at' => now()->subDays(1),
                'last_moved_at' => now()->subHours(12),
                'note' => 'Reserved for production',
            ],
        ];

        foreach ($boards as $item) {
            boards::updateOrCreate(
                ['board_code' => $item['board_code']],
                $item
            );
        }
    }
}
