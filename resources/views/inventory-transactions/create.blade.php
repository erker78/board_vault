<x-app-layout>
    <x-slot name="header">
        <div>
            <h1 class="h3 mb-1 text-white">{{ __('ui.create_transaction') }}</h1>
            <p class="mb-0 text-white-50">{{ __('ui.transaction_create_description') }}</p>
        </div>
    </x-slot>

    <div class="container">
            @if ($selectedBoard)
                <div class="card admin-card mb-4">
                    <div class="card-body">
                    <div class="text-secondary">
                        {{ __('ui.selected_board') }}:
                        <span class="fw-semibold text-dark">{{ $selectedBoard->board_code }}</span>
                        | {{ optional($selectedBoard->material)->name }}
                        | {{ __('ui.current_location') }}: {{ optional($selectedBoard->location)->code ?: '-' }}
                    </div>
                </div>
                </div>
            @endif

            <div class="card admin-card">
                <div class="card-body p-4">
                    <x-auth-validation-errors class="mb-4" :errors="$errors" />

                    <form method="POST" action="{{ route('inventory-transactions.store') }}">
                        @include('inventory-transactions._form', ['submitLabel' => __('ui.create_transaction')])
                    </form>
                </div>
            </div>
    </div>
</x-app-layout>
