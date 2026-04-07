<x-app-layout>
    <x-slot name="header">
        <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-lg-between gap-3">
            <div>
                <h1 class="h3 mb-1 text-white">{{ __('ui.dashboard_title') }}</h1>
                <p class="mb-0 text-white-50">{{ __('ui.dashboard_subtitle') }}</p>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('boards.index') }}" class="btn btn-light">{{ __('ui.open_boards') }}</a>
                <a href="{{ route('inventory-transactions.index') }}" class="btn btn-outline-light">{{ __('ui.open_transactions') }}</a>
            </div>
        </div>
    </x-slot>

    <div class="container">
        <div class="row g-4">
            <div class="col-lg-8">
                <div class="card admin-card">
                    <div class="card-body p-4">
                        <h3 class="h5 mb-2">{{ __('ui.board_inventory_management') }}</h3>
                        <p class="text-secondary mb-4">{{ __('ui.dashboard_intro') }}</p>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <a href="{{ route('boards.index') }}" class="card h-100 text-decoration-none border-0 bg-light">
                                    <div class="card-body">
                                        <div class="fw-semibold text-dark">{{ __('ui.boards') }}</div>
                                        <div class="small text-secondary mt-1">{{ __('ui.boards_description') }}</div>
                                    </div>
                                </a>
                            </div>
                            <div class="col-md-6">
                                <a href="{{ route('inventory-transactions.index') }}" class="card h-100 text-decoration-none border-0 bg-light">
                                    <div class="card-body">
                                        <div class="fw-semibold text-dark">{{ __('ui.transactions') }}</div>
                                        <div class="small text-secondary mt-1">{{ __('ui.transactions_description') }}</div>
                                    </div>
                                </a>
                            </div>
                            <div class="col-md-6">
                                <a href="{{ route('materials.index') }}" class="card h-100 text-decoration-none border-0 bg-light">
                                    <div class="card-body">
                                        <div class="fw-semibold text-dark">{{ __('ui.materials') }}</div>
                                        <div class="small text-secondary mt-1">{{ __('ui.materials_description') }}</div>
                                    </div>
                                </a>
                            </div>
                            <div class="col-md-6">
                                <a href="{{ route('locations.index') }}" class="card h-100 text-decoration-none border-0 bg-light">
                                    <div class="card-body">
                                        <div class="fw-semibold text-dark">{{ __('ui.locations') }}</div>
                                        <div class="small text-secondary mt-1">{{ __('ui.locations_description') }}</div>
                                    </div>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="card admin-card">
                    <div class="card-body p-4">
                        <h3 class="h6 text-uppercase text-secondary mb-3">{{ __('ui.workflow') }}</h3>
                        <ol class="mb-0 ps-3 text-secondary">
                            <li class="mb-2">{{ __('ui.workflow_step_1') }}</li>
                            <li class="mb-2">{{ __('ui.workflow_step_2') }}</li>
                            <li>{{ __('ui.workflow_step_3') }}</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
