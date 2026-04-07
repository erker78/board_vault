<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreboardsRequest;
use App\Http\Requests\UpdateboardsRequest;
use App\Models\boards;
use App\Models\locations;
use App\Models\materials;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Str;

class BoardsController extends Controller
{
    public function __construct()
    {
        $this->authorizeResource(boards::class, 'board');
    }

    public function index(Request $request)
    {
        $filters = $this->filters($request);

        $boards = $this->boardQuery($filters)
            ->orderByDesc('created_at')
            ->paginate(10)
            ->withQueryString();

        return view('boards.index', [
            'boards' => $boards,
            'materials' => materials::query()->where('is_active', true)->orderBy('code')->get(),
            'locations' => locations::query()->where('is_active', true)->orderBy('code')->get(),
            'statusOptions' => boards::statusOptions(),
            'filters' => $filters,
        ]);
    }

    public function export(Request $request)
    {
        $this->authorize('viewAny', boards::class);

        $filters = $this->filters($request);
        $statusOptions = boards::statusOptions();
        $filename = 'boards-report-' . now()->format('Ymd-His') . '.csv';

        return response()->streamDownload(function () use ($filters, $statusOptions) {
            $handle = fopen('php://output', 'w');
            fwrite($handle, "\xEF\xBB\xBF");

            fputcsv($handle, [
                'Board Code',
                'Board UID',
                'Material Code',
                'Material Name',
                'Location Code',
                'Location Name',
                'Status',
                'Length (mm)',
                'Width (mm)',
                'Thickness (mm)',
                'Inbound Time',
                'Last Moved',
                'Note',
            ]);

            $this->boardQuery($filters)
                ->orderByDesc('created_at')
                ->chunk(200, function ($boards) use ($handle, $statusOptions) {
                    foreach ($boards as $board) {
                        fputcsv($handle, [
                            $board->board_code,
                            $board->board_uid,
                            optional($board->material)->code,
                            optional($board->material)->name,
                            optional($board->location)->code,
                            optional($board->location)->name,
                            $statusOptions[$board->status] ?? $board->status,
                            $board->length_mm,
                            $board->width_mm,
                            $board->thickness_mm,
                            optional($board->inbound_at)->format('Y-m-d H:i:s'),
                            optional($board->last_moved_at)->format('Y-m-d H:i:s'),
                            $board->note,
                        ]);
                    }
                });

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    public function create()
    {
        return view('boards.create', [
            'board' => new boards([
                'status' => boards::STATUS_IN_STOCK,
                'board_code' => $this->generateBoardCode(),
                'inbound_at' => now(),
                'last_moved_at' => now(),
            ]),
            'materials' => materials::query()->where('is_active', true)->orderBy('code')->get(),
            'locations' => locations::query()->where('is_active', true)->orderBy('code')->get(),
            'statusOptions' => boards::statusOptions(),
        ]);
    }

    public function store(StoreboardsRequest $request)
    {
        $payload = $request->validated();
        $payload['board_uid'] = (string) Str::uuid();
        $payload['last_moved_at'] = $payload['last_moved_at'] ?? $payload['inbound_at'] ?? now();

        $board = boards::create($payload);

        return redirect()
            ->route('boards.show', $board)
            ->with('status', __('ui.board_created'));
    }

    public function show(boards $board)
    {
        $board->load([
            'material',
            'location',
            'inventoryTransactions.fromLocation',
            'inventoryTransactions.toLocation',
            'inventoryTransactions.operator',
        ]);

        return view('boards.show', [
            'board' => $board,
            'statusOptions' => boards::statusOptions(),
        ]);
    }

    public function qrLabel(boards $board)
    {
        $this->authorize('view', $board);

        $board->load(['material', 'location']);

        return view('boards.qr-label', [
            'board' => $board,
            'statusOptions' => boards::statusOptions(),
        ]);
    }

    public function scan()
    {
        return view('boards.scan');
    }

    public function lookup(Request $request)
    {
        $code = trim((string) $request->input('code'));
        $next = $request->input('next');

        abort_if($code === '', Response::HTTP_UNPROCESSABLE_ENTITY, __('ui.qr_required'));

        $board = boards::query()
            ->where('board_uid', $code)
            ->orWhere('board_code', $code)
            ->first();

        abort_unless($board, Response::HTTP_NOT_FOUND, __('ui.board_not_found'));
        $this->authorize('view', $board);

        if ($next === 'transaction') {
            return redirect()->route('inventory-transactions.create', [
                'board_id' => $board->id,
                'source' => 'qrcode',
            ]);
        }

        return redirect()->route('boards.show', $board);
    }

    public function edit(boards $board)
    {
        return view('boards.edit', [
            'board' => $board,
            'materials' => materials::query()->where('is_active', true)->orderBy('code')->get(),
            'locations' => locations::query()->where('is_active', true)->orderBy('code')->get(),
            'statusOptions' => boards::statusOptions(),
        ]);
    }

    public function update(UpdateboardsRequest $request, boards $board)
    {
        $payload = $request->validated();
        $payload['last_moved_at'] = $payload['last_moved_at'] ?? $board->last_moved_at ?? now();

        $board->update($payload);

        return redirect()
            ->route('boards.show', $board)
            ->with('status', __('ui.board_updated'));
    }

    public function destroy(boards $board)
    {
        $board->delete();

        return redirect()
            ->route('boards.index')
            ->with('status', __('ui.board_archived'));
    }

    protected function generateBoardCode()
    {
        $latestId = boards::withTrashed()->max('id') ?? 0;

        return 'B' . str_pad((string) ($latestId + 1), 5, '0', STR_PAD_LEFT);
    }

    protected function filters(Request $request)
    {
        return [
            'keyword' => trim((string) $request->input('keyword')),
            'status' => $request->input('status', 'all'),
            'material_id' => $request->input('material_id'),
            'location_id' => $request->input('location_id'),
            'length_min' => $request->input('length_min'),
            'length_max' => $request->input('length_max'),
            'width_min' => $request->input('width_min'),
            'width_max' => $request->input('width_max'),
            'thickness_min' => $request->input('thickness_min'),
            'thickness_max' => $request->input('thickness_max'),
        ];
    }

    protected function boardQuery(array $filters)
    {
        return boards::query()
            ->with(['material', 'location'])
            ->when($filters['keyword'] !== '', function ($query) use ($filters) {
                $keyword = $filters['keyword'];

                $query->where(function ($innerQuery) use ($keyword) {
                    $innerQuery
                        ->where('board_code', 'like', "%{$keyword}%")
                        ->orWhere('board_uid', 'like', "%{$keyword}%")
                        ->orWhere('note', 'like', "%{$keyword}%")
                        ->orWhereHas('material', function ($materialQuery) use ($keyword) {
                            $materialQuery
                                ->where('code', 'like', "%{$keyword}%")
                                ->orWhere('name', 'like', "%{$keyword}%");
                        })
                        ->orWhereHas('location', function ($locationQuery) use ($keyword) {
                            $locationQuery
                                ->where('code', 'like', "%{$keyword}%")
                                ->orWhere('name', 'like', "%{$keyword}%");
                        });
                });
            })
            ->when($filters['status'] !== 'all', function ($query) use ($filters) {
                $query->where('status', $filters['status']);
            })
            ->when($filters['material_id'], function ($query) use ($filters) {
                $query->where('material_id', $filters['material_id']);
            })
            ->when($filters['location_id'], function ($query) use ($filters) {
                $query->where('location_id', $filters['location_id']);
            })
            ->when($filters['length_min'] !== null && $filters['length_min'] !== '', function ($query) use ($filters) {
                $query->where('length_mm', '>=', (int) $filters['length_min']);
            })
            ->when($filters['length_max'] !== null && $filters['length_max'] !== '', function ($query) use ($filters) {
                $query->where('length_mm', '<=', (int) $filters['length_max']);
            })
            ->when($filters['width_min'] !== null && $filters['width_min'] !== '', function ($query) use ($filters) {
                $query->where('width_mm', '>=', (int) $filters['width_min']);
            })
            ->when($filters['width_max'] !== null && $filters['width_max'] !== '', function ($query) use ($filters) {
                $query->where('width_mm', '<=', (int) $filters['width_max']);
            })
            ->when($filters['thickness_min'] !== null && $filters['thickness_min'] !== '', function ($query) use ($filters) {
                $query->where('thickness_mm', '>=', (int) $filters['thickness_min']);
            })
            ->when($filters['thickness_max'] !== null && $filters['thickness_max'] !== '', function ($query) use ($filters) {
                $query->where('thickness_mm', '<=', (int) $filters['thickness_max']);
            });
    }
}
