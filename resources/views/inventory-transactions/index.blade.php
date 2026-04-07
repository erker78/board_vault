<x-app-layout>
    <x-slot name="header">
        <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-lg-between gap-3">
            <div>
                <h1 class="h3 mb-1 text-white">{{ __('ui.inventory_transactions') }}</h1>
                <p class="mb-0 text-white-50">{{ __('ui.transactions_description') }}</p>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('inventory-transactions.export', request()->query()) }}" class="btn btn-outline-light">Excel</a>
                <a href="{{ route('inventory-transactions.create') }}" class="btn btn-light">{{ __('ui.new_transaction') }}</a>
            </div>
        </div>
    </x-slot>

    <div class="container">
            @if (session('status'))
                <div class="alert alert-success shadow-sm">
                    {{ session('status') }}
                </div>
            @endif

            <div class="card admin-card mb-4">
                <div class="card-body p-4">
                    <form method="GET" action="{{ route('inventory-transactions.index') }}" class="row g-3 admin-filter p-3">
                        <div class="col-lg-5">
                            <x-label for="board_id" :value="__('ui.board')" />
                            <select id="board_id" name="board_id" class="form-select">
                                <option value="">{{ __('ui.all') }} {{ __('ui.boards') }}</option>
                                @foreach ($boards as $board)
                                    <option value="{{ $board->id }}" @selected((string) $filters['board_id'] === (string) $board->id)>{{ $board->board_code }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-lg-4">
                            <x-label for="action" :value="__('ui.action')" />
                            <select id="action" name="action" class="form-select">
                                <option value="all" @selected($filters['action'] === 'all')>{{ __('ui.all_actions') }}</option>
                                @foreach ($actionOptions as $value => $label)
                                    <option value="{{ $value }}" @selected($filters['action'] === $value)>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-lg-3 d-flex align-items-end gap-2">
                            <x-button>{{ __('ui.search') }}</x-button>
                            <a href="{{ route('inventory-transactions.index') }}" class="btn btn-outline-secondary">{{ __('ui.clear') }}</a>
                        </div>
                    </form>
                </div>
            </div>

            <div class="card admin-card">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 admin-table">
                        <thead>
                            <tr>
                                <th class="px-4 py-3">{{ __('ui.time') }}</th>
                                <th class="px-4 py-3">{{ __('ui.board') }}</th>
                                <th class="px-4 py-3">{{ __('ui.action') }}</th>
                                <th class="px-4 py-3">{{ __('ui.route') }}</th>
                                <th class="px-4 py-3">{{ __('ui.operator') }}</th>
                                <th class="px-4 py-3 text-end">{{ __('ui.detail') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($transactions as $transaction)
                                <tr>
                                    <td class="px-4 py-3">{{ optional($transaction->occurred_at)->format('Y-m-d H:i') }}</td>
                                    <td class="px-4 py-3">
                                        {{ optional($transaction->board)->board_code }}
                                    </td>
                                    <td class="px-4 py-3">{{ $actionOptions[$transaction->action] ?? $transaction->action }}</td>
                                    <td class="px-4 py-3">
                                        {{ optional($transaction->fromLocation)->code ?: '-' }} -> {{ optional($transaction->toLocation)->code ?: '-' }}
                                    </td>
                                    <td class="px-4 py-3">{{ optional($transaction->operator)->name ?: 'System' }}</td>
                                    <td class="px-4 py-3 text-end">
                                        <a href="{{ route('inventory-transactions.show', $transaction) }}" class="btn btn-sm btn-outline-secondary">{{ __('ui.view') }}</a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-4 py-5 text-center text-secondary">
                                        {{ __('ui.no_transactions_found') }}
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="card-footer bg-white border-0 pt-0">
                    {{ $transactions->links() }}
                </div>
            </div>
    </div>
</x-app-layout>
