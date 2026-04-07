<?php

namespace Database\Seeders;

use App\Models\boards;
use App\Models\inventory_transactions;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class InventoryTransactionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $boardOne = boards::query()->where('board_code', 'B00001')->first();
        $boardTwo = boards::query()->where('board_code', 'B00002')->first();
        $user = User::query()->first();

        if (! $boardOne || ! $boardTwo) {
            return;
        }

        $transactions = [
            [
                'tx_uid' => (string) Str::uuid(),
                'board_id' => $boardOne->id,
                'action' => inventory_transactions::ACTION_IN,
                'from_location_id' => null,
                'to_location_id' => $boardOne->location_id,
                'occurred_at' => now()->subDays(3),
                'operator_user_id' => optional($user)->id,
                'source' => inventory_transactions::SOURCE_MANUAL,
                'remark' => 'Initial stock inbound',
            ],
            [
                'tx_uid' => (string) Str::uuid(),
                'board_id' => $boardTwo->id,
                'action' => inventory_transactions::ACTION_MOVE,
                'from_location_id' => $boardTwo->location_id,
                'to_location_id' => $boardTwo->location_id,
                'occurred_at' => now()->subHours(12),
                'operator_user_id' => optional($user)->id,
                'source' => inventory_transactions::SOURCE_MANUAL,
                'remark' => 'Sample move record',
            ],
        ];

        foreach ($transactions as $item) {
            inventory_transactions::updateOrCreate(
                [
                    'board_id' => $item['board_id'],
                    'action' => $item['action'],
                    'occurred_at' => $item['occurred_at'],
                ],
                $item
            );
        }
    }
}
