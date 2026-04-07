<?php

namespace App\Http\Controllers;

use App\Http\Requests\Storeinventory_transactionsRequest;
use App\Http\Requests\Updateinventory_transactionsRequest;
use App\Models\boards;
use App\Models\inventory_transactions;
use App\Models\locations;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class InventoryTransactionsController extends Controller
{
    public function __construct()
    {
        $this->authorizeResource(inventory_transactions::class, 'inventoryTransaction');
    }

    public function index(Request $request)
    {
        $filters = $this->filters($request);

        $transactions = $this->transactionQuery($filters)
            ->orderByDesc('occurred_at')
            ->paginate(15)
            ->withQueryString();

        return view('inventory-transactions.index', [
            'transactions' => $transactions,
            'boards' => boards::query()->orderBy('board_code')->get(),
            'actionOptions' => inventory_transactions::actionOptions(),
            'filters' => $filters,
        ]);
    }

    public function export(Request $request)
    {
        $this->authorize('viewAny', inventory_transactions::class);

        $filters = $this->filters($request);
        $actionOptions = inventory_transactions::actionOptions();
        $sourceOptions = inventory_transactions::sourceOptions();
        $filename = 'inventory-transactions-report-' . now()->format('Ymd-His') . '.csv';

        return response()->streamDownload(function () use ($filters, $actionOptions, $sourceOptions) {
            $handle = fopen('php://output', 'w');
            fwrite($handle, "\xEF\xBB\xBF");

            fputcsv($handle, [
                'Occurred At',
                'Transaction UID',
                'Board Code',
                'Material',
                'Action',
                'Source',
                'From Location',
                'To Location',
                'Operator',
                'Remark',
            ]);

            $this->transactionQuery($filters)
                ->orderByDesc('occurred_at')
                ->chunk(200, function ($transactions) use ($handle, $actionOptions, $sourceOptions) {
                    foreach ($transactions as $transaction) {
                        fputcsv($handle, [
                            optional($transaction->occurred_at)->format('Y-m-d H:i:s'),
                            $transaction->tx_uid,
                            optional($transaction->board)->board_code,
                            optional(optional($transaction->board)->material)->name,
                            $actionOptions[$transaction->action] ?? $transaction->action,
                            $sourceOptions[$transaction->source] ?? $transaction->source,
                            optional($transaction->fromLocation)->code,
                            optional($transaction->toLocation)->code,
                            optional($transaction->operator)->name ?: 'System',
                            $transaction->remark,
                        ]);
                    }
                });

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    public function create(Request $request)
    {
        $board = null;

        if ($request->filled('board_id')) {
            $board = boards::query()->with(['material', 'location'])->find($request->input('board_id'));
        }

        return view('inventory-transactions.create', [
            'transaction' => new inventory_transactions([
                'board_id' => optional($board)->id,
                'action' => inventory_transactions::ACTION_IN,
                'from_location_id' => optional($board)->location_id,
                'to_location_id' => optional($board)->location_id,
                'occurred_at' => now(),
                'source' => $request->input('source', inventory_transactions::SOURCE_MANUAL),
            ]),
            'boards' => boards::query()->with(['material', 'location'])->orderBy('board_code')->get(),
            'locations' => locations::query()->where('is_active', true)->orderBy('code')->get(),
            'actionOptions' => inventory_transactions::actionOptions(),
            'sourceOptions' => inventory_transactions::sourceOptions(),
            'selectedBoard' => $board,
        ]);
    }

    public function store(Storeinventory_transactionsRequest $request)
    {
        $payload = $request->validated();
        $transaction = null;

        DB::transaction(function () use ($payload, &$transaction) {
            $board = boards::query()->lockForUpdate()->findOrFail($payload['board_id']);

            $transactionData = array_merge($payload, [
                'tx_uid' => (string) Str::uuid(),
                'operator_user_id' => Auth::id(),
                'from_location_id' => $payload['from_location_id'] ?? $board->location_id,
                'to_location_id' => $payload['to_location_id'] ?? $board->location_id,
            ]);

            $transaction = inventory_transactions::create($transactionData);

            $boardUpdate = [
                'last_moved_at' => $payload['occurred_at'],
            ];

            switch ($payload['action']) {
                case inventory_transactions::ACTION_IN:
                    $boardUpdate['location_id'] = $transactionData['to_location_id'];
                    $boardUpdate['status'] = boards::STATUS_IN_STOCK;
                    $boardUpdate['inbound_at'] = $payload['occurred_at'];
                    break;
                case inventory_transactions::ACTION_OUT:
                    $boardUpdate['status'] = boards::STATUS_OUT;
                    break;
                case inventory_transactions::ACTION_MOVE:
                    $boardUpdate['location_id'] = $transactionData['to_location_id'];
                    break;
                case inventory_transactions::ACTION_SCRAP:
                    $boardUpdate['status'] = boards::STATUS_SCRAP;
                    break;
                case inventory_transactions::ACTION_ADJUST:
                    if (! empty($transactionData['to_location_id'])) {
                        $boardUpdate['location_id'] = $transactionData['to_location_id'];
                    }
                    break;
            }

            $board->update($boardUpdate);
        });

        return redirect()
            ->route('inventory-transactions.show', $transaction)
            ->with('status', __('ui.transaction_recorded'));
    }

    public function show(inventory_transactions $inventoryTransaction)
    {
        $inventoryTransaction->load(['board.material', 'board.location', 'fromLocation', 'toLocation', 'operator']);

        return view('inventory-transactions.show', [
            'transaction' => $inventoryTransaction,
            'actionOptions' => inventory_transactions::actionOptions(),
            'sourceOptions' => inventory_transactions::sourceOptions(),
        ]);
    }

    protected function filters(Request $request)
    {
        return [
            'board_id' => $request->input('board_id'),
            'action' => $request->input('action', 'all'),
        ];
    }

    protected function transactionQuery(array $filters)
    {
        return inventory_transactions::query()
            ->with(['board.material', 'board.location', 'fromLocation', 'toLocation', 'operator'])
            ->when($filters['board_id'], function ($query) use ($filters) {
                $query->where('board_id', $filters['board_id']);
            })
            ->when($filters['action'] !== 'all', function ($query) use ($filters) {
                $query->where('action', $filters['action']);
            });
    }
}
