<x-app-layout>
    <x-slot name="header">
        <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-lg-between gap-3">
            <div>
                <h1 class="h3 mb-1 text-white">{{ __('ui.board_detail') }}</h1>
                <p class="mb-0 text-white-50">{{ $board->board_code }} {{ __('ui.master_record') }}</p>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('boards.qr-label', $board) }}" class="btn btn-light">{{ __('ui.print_qr_label') }}</a>
                @can('create', App\Models\inventory_transactions::class)
                    <a href="{{ route('inventory-transactions.create', ['board_id' => $board->id, 'source' => 'qrcode']) }}" class="btn btn-outline-light">{{ __('ui.qr_transaction') }}</a>
                    <a href="{{ route('inventory-transactions.create', ['board_id' => $board->id]) }}" class="btn btn-outline-light">{{ __('ui.new_transaction') }}</a>
                @endcan
                @can('update', $board)
                    <a href="{{ route('boards.edit', $board) }}" class="btn btn-dark">{{ __('ui.edit_board') }}</a>
                @endcan
            </div>
        </div>
    </x-slot>

    <div class="container">
            @if (session('status'))
                <div class="alert alert-success shadow-sm">
                    {{ session('status') }}
                </div>
            @endif

            <div class="row g-4">
                <div class="col-lg-8">
                <div class="card admin-card h-100">
                    <div class="card-header bg-white border-0 pt-4 px-4">
                        <h3 class="h5 mb-0">{{ __('ui.board_information') }}</h3>
                    </div>
                    <div class="card-body px-4 pb-4">
                    <div class="row g-4">
                        <div class="col-md-6">
                            <div class="small text-uppercase text-secondary fw-semibold">{{ __('ui.board_code') }}</div>
                            <div class="mt-1">{{ $board->board_code }}</div>
                        </div>
                        <div class="col-md-6">
                            <div class="small text-uppercase text-secondary fw-semibold">{{ __('ui.board_uid') }}</div>
                            <div class="mt-1 text-break">{{ $board->board_uid }}</div>
                        </div>
                        <div class="col-md-6">
                            <div class="small text-uppercase text-secondary fw-semibold">{{ __('ui.material') }}</div>
                            <div class="mt-1">{{ optional($board->material)->code }} - {{ optional($board->material)->name }}</div>
                        </div>
                        <div class="col-md-6">
                            <div class="small text-uppercase text-secondary fw-semibold">{{ __('ui.location') }}</div>
                            <div class="mt-1">{{ optional($board->location)->code }} - {{ optional($board->location)->name }}</div>
                        </div>
                        <div class="col-md-6">
                            <div class="small text-uppercase text-secondary fw-semibold">{{ __('ui.size') }}</div>
                            <div class="mt-1">{{ $board->length_mm }} x {{ $board->width_mm }} x {{ $board->thickness_mm }} mm</div>
                        </div>
                        <div class="col-md-6">
                            <div class="small text-uppercase text-secondary fw-semibold">{{ __('ui.status') }}</div>
                            <div class="mt-1">{{ $statusOptions[$board->status] ?? $board->status }}</div>
                        </div>
                        <div class="col-md-6">
                            <div class="small text-uppercase text-secondary fw-semibold">{{ __('ui.inbound_time') }}</div>
                            <div class="mt-1">{{ optional($board->inbound_at)->format('Y-m-d H:i') ?: '-' }}</div>
                        </div>
                        <div class="col-md-6">
                            <div class="small text-uppercase text-secondary fw-semibold">{{ __('ui.last_moved') }}</div>
                            <div class="mt-1">{{ optional($board->last_moved_at)->format('Y-m-d H:i') ?: '-' }}</div>
                        </div>
                        <div class="col-12">
                            <div class="small text-uppercase text-secondary fw-semibold">{{ __('ui.note') }}</div>
                            <div class="mt-1">{{ $board->note ?: '-' }}</div>
                        </div>
                    </div>
                </div>
                </div>
                </div>

                <div class="col-lg-4">
                <div class="d-grid gap-4">
                    <div class="card admin-card">
                        <div class="card-header bg-white border-0 pt-4 px-4">
                            <h3 class="h5 mb-0">{{ __('ui.qr_code') }}</h3>
                        </div>
                        <div class="card-body px-4 pb-4 text-center">
                            <div
                                id="board-qr"
                                class="d-inline-flex align-items-center justify-content-center rounded border bg-white p-3"
                                data-qr-value="{{ $board->board_uid }}"
                            ></div>
                            <div class="small text-secondary mt-3">{{ __('ui.scan_value') }}</div>
                            <div class="fw-semibold text-break">{{ $board->board_uid }}</div>
                            <div class="d-grid gap-2 mt-3">
                                <a href="{{ route('boards.qr-label', $board) }}" class="btn btn-outline-primary">{{ __('ui.open_print_label') }}</a>
                                @can('create', App\Models\inventory_transactions::class)
                                    <a href="{{ route('inventory-transactions.create', ['board_id' => $board->id, 'source' => 'qrcode']) }}" class="btn btn-outline-secondary">{{ __('ui.create_qr_transaction') }}</a>
                                @endcan
                            </div>
                        </div>
                    </div>

                    <div class="card admin-card">
                        <div class="card-header bg-white border-0 pt-4 px-4">
                            <h3 class="h5 mb-0">{{ __('ui.quick_actions') }}</h3>
                        </div>
                        <div class="card-body px-4 pb-4 d-grid gap-2">
                            @can('create', App\Models\inventory_transactions::class)
                                <a href="{{ route('inventory-transactions.create', ['board_id' => $board->id]) }}" class="btn btn-outline-secondary">{{ __('ui.record_transaction') }}</a>
                            @endcan
                            @can('update', $board)
                                <a href="{{ route('boards.edit', $board) }}" class="btn btn-dark">{{ __('ui.edit_board') }}</a>
                            @endcan
                            @can('delete', $board)
                                <form method="POST" action="{{ route('boards.destroy', $board) }}" onsubmit="return confirm('{{ __('ui.archive_confirm') }}');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger w-100">{{ __('ui.archive_board') }}</button>
                                </form>
                            @endcan
                        </div>
                    </div>

                    <div class="card admin-card">
                        <div class="card-header bg-white border-0 pt-4 px-4">
                            <h3 class="h5 mb-0">{{ __('ui.recent_transactions') }}</h3>
                        </div>
                        <div class="card-body px-4 pb-4">
                            @forelse ($board->inventoryTransactions->take(5) as $transaction)
                                <div class="border-bottom py-3 last:border-b-0">
                                    <div class="d-flex align-items-center justify-content-between gap-3">
                                        <div>
                                            <div class="fw-semibold">{{ $transaction->action }}</div>
                                            <div class="small text-secondary mt-1">
                                                {{ optional($transaction->occurred_at)->format('Y-m-d H:i') }} |
                                                {{ optional($transaction->fromLocation)->code ?: '-' }} -> {{ optional($transaction->toLocation)->code ?: '-' }}
                                            </div>
                                        </div>
                                        <a href="{{ route('inventory-transactions.show', $transaction) }}" class="btn btn-sm btn-outline-secondary">
                                            {{ __('ui.view') }}
                                        </a>
                                    </div>
                                </div>
                            @empty
                                <div class="text-secondary">{{ __('ui.no_transactions_recorded') }}</div>
                            @endforelse
                        </div>
                    </div>
                </div>
                </div>
            </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const qrContainer = document.getElementById('board-qr');

            if (!qrContainer) {
                return;
            }

            const value = qrContainer.dataset.qrValue;

            if (!value || typeof QRCode === 'undefined') {
                qrContainer.textContent = value || '{{ __('ui.qr_code') }}';
                return;
            }

            qrContainer.innerHTML = '';

            try {
                new QRCode(qrContainer, {
                    text: value,
                    width: 180,
                    height: 180,
                    correctLevel: QRCode.CorrectLevel.M,
                });
            } catch (error) {
                qrContainer.textContent = value;
            }
        });
    </script>
</x-app-layout>
