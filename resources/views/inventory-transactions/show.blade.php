<x-app-layout>
    <x-slot name="header">
        <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-lg-between gap-3">
            <div>
                <h1 class="h3 mb-1 text-white">{{ __('ui.transaction_detail') }}</h1>
                <p class="mb-0 text-white-50">{{ $transaction->tx_uid }}</p>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('boards.show', $transaction->board) }}" class="btn btn-light">{{ __('ui.open_board') }}</a>
            </div>
        </div>
    </x-slot>

    <div class="container">
            @if (session('status'))
                <div class="alert alert-success shadow-sm">
                    {{ session('status') }}
                </div>
            @endif

            <div class="card admin-card">
                <div class="card-body p-4">
                <div class="row g-4">
                    <div class="col-md-6">
                        <div class="small text-uppercase text-secondary fw-semibold">{{ __('ui.board') }}</div>
                        <div class="mt-1">{{ optional($transaction->board)->board_code }}</div>
                    </div>
                    <div class="col-md-6">
                        <div class="small text-uppercase text-secondary fw-semibold">{{ __('ui.action') }}</div>
                        <div class="mt-1">{{ $actionOptions[$transaction->action] ?? $transaction->action }}</div>
                    </div>
                    <div class="col-md-6">
                        <div class="small text-uppercase text-secondary fw-semibold">{{ __('ui.occurred_at') }}</div>
                        <div class="mt-1">{{ optional($transaction->occurred_at)->format('Y-m-d H:i') }}</div>
                    </div>
                    <div class="col-md-6">
                        <div class="small text-uppercase text-secondary fw-semibold">{{ __('ui.source') }}</div>
                        <div class="mt-1">{{ $sourceOptions[$transaction->source] ?? $transaction->source }}</div>
                    </div>
                    <div class="col-md-6">
                        <div class="small text-uppercase text-secondary fw-semibold">{{ __('ui.from') }}</div>
                        <div class="mt-1">{{ optional($transaction->fromLocation)->code ?: '-' }}</div>
                    </div>
                    <div class="col-md-6">
                        <div class="small text-uppercase text-secondary fw-semibold">{{ __('ui.to') }}</div>
                        <div class="mt-1">{{ optional($transaction->toLocation)->code ?: '-' }}</div>
                    </div>
                    <div class="col-md-6">
                        <div class="small text-uppercase text-secondary fw-semibold">{{ __('ui.operator') }}</div>
                        <div class="mt-1">{{ optional($transaction->operator)->name ?: 'System' }}</div>
                    </div>
                    <div class="col-md-6">
                        <div class="small text-uppercase text-secondary fw-semibold">{{ __('ui.current_board_status') }}</div>
                        <div class="mt-1">{{ optional($transaction->board)->status ?: '-' }}</div>
                    </div>
                    <div class="col-12">
                        <div class="small text-uppercase text-secondary fw-semibold">{{ __('ui.remark') }}</div>
                        <div class="mt-1">{{ $transaction->remark ?: '-' }}</div>
                    </div>
                </div>
            </div>
            </div>
        </div>
    </div>
</x-app-layout>
