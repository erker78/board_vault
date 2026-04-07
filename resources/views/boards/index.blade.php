<x-app-layout>
    <x-slot name="header">
        <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-lg-between gap-3">
            <div>
                <h1 class="h3 mb-1 text-white">{{ __('ui.boards') }}</h1>
                <p class="mb-0 text-white-50">{{ __('ui.boards_description') }}</p>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('boards.export', request()->query()) }}" class="btn btn-outline-light">Excel</a>
                @can('create', App\Models\boards::class)
                    <a href="{{ route('boards.create') }}" class="btn btn-light">{{ __('ui.new_board') }}</a>
                @endcan
            </div>
        </div>
    </x-slot>

    <div class="container">
        <div class="row g-4">
            <div class="col-12">
            @if (session('status'))
                <div class="alert alert-success shadow-sm">
                    {{ session('status') }}
                </div>
            @endif
            </div>

            <div class="col-12">
                <div class="card admin-card">
                    <div class="card-body p-4">
                    <form method="GET" action="{{ route('boards.index') }}" class="row g-3 admin-filter p-3">
                        <div class="col-lg-4">
                            <x-label for="keyword" :value="__('ui.keyword')" />
                            <x-input id="keyword" name="keyword" type="text" :value="$filters['keyword']" />
                        </div>

                        <div class="col-lg-2">
                            <x-label for="status" :value="__('ui.status')" />
                            <select id="status" name="status" class="form-select">
                                <option value="all" @selected($filters['status'] === 'all')>{{ __('ui.all') }}</option>
                                @foreach ($statusOptions as $value => $label)
                                    <option value="{{ $value }}" @selected($filters['status'] === $value)>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-lg-3">
                            <x-label for="material_id" :value="__('ui.material')" />
                            <select id="material_id" name="material_id" class="form-select">
                                <option value="">{{ __('ui.all') }} {{ __('ui.materials') }}</option>
                                @foreach ($materials as $material)
                                    <option value="{{ $material->id }}" @selected((string) $filters['material_id'] === (string) $material->id)>{{ $material->code }} - {{ $material->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-lg-3">
                            <x-label for="location_id" :value="__('ui.location')" />
                            <select id="location_id" name="location_id" class="form-select">
                                <option value="">{{ __('ui.all') }} {{ __('ui.locations') }}</option>
                                @foreach ($locations as $location)
                                    <option value="{{ $location->id }}" @selected((string) $filters['location_id'] === (string) $location->id)>{{ $location->code }} - {{ $location->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-2">
                            <x-label for="length_min" :value="__('ui.length_min')" />
                            <x-input id="length_min" name="length_min" type="number" :value="$filters['length_min']" />
                        </div>

                        <div class="col-md-2">
                            <x-label for="length_max" :value="__('ui.length_max')" />
                            <x-input id="length_max" name="length_max" type="number" :value="$filters['length_max']" />
                        </div>

                        <div class="col-md-2">
                            <x-label for="width_min" :value="__('ui.width_min')" />
                            <x-input id="width_min" name="width_min" type="number" :value="$filters['width_min']" />
                        </div>

                        <div class="col-md-2">
                            <x-label for="width_max" :value="__('ui.width_max')" />
                            <x-input id="width_max" name="width_max" type="number" :value="$filters['width_max']" />
                        </div>

                        <div class="col-md-2">
                            <x-label for="thickness_min" :value="__('ui.thickness_min')" />
                            <x-input id="thickness_min" name="thickness_min" type="number" :value="$filters['thickness_min']" />
                        </div>

                        <div class="col-md-2">
                            <x-label for="thickness_max" :value="__('ui.thickness_max')" />
                            <x-input id="thickness_max" name="thickness_max" type="number" :value="$filters['thickness_max']" />
                        </div>

                        <div class="col-12 d-flex gap-2">
                            <x-button>{{ __('ui.search') }}</x-button>
                            <a href="{{ route('boards.index') }}" class="btn btn-outline-secondary">{{ __('ui.clear') }}</a>
                        </div>
                    </form>
                </div>
                </div>
            </div>

            <div class="col-12">
                <div class="card admin-card">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 admin-table">
                        <thead>
                            <tr>
                                <th class="px-4 py-3">{{ __('ui.board') }}</th>
                                <th class="px-4 py-3">{{ __('ui.material') }}</th>
                                <th class="px-4 py-3">{{ __('ui.size') }}</th>
                                <th class="px-4 py-3">{{ __('ui.location') }}</th>
                                <th class="px-4 py-3">{{ __('ui.status') }}</th>
                                <th class="px-4 py-3 text-end">{{ __('ui.actions') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($boards as $board)
                                <tr>
                                    <td class="px-4 py-3">
                                        <div class="fw-semibold">{{ $board->board_code }}</div>
                                        <div class="small text-secondary">{{ $board->board_uid }}</div>
                                    </td>
                                    <td class="px-4 py-3">
                                        {{ optional($board->material)->code }} - {{ optional($board->material)->name }}
                                    </td>
                                    <td class="px-4 py-3">
                                        {{ $board->length_mm }} x {{ $board->width_mm }} x {{ $board->thickness_mm }} mm
                                    </td>
                                    <td class="px-4 py-3">
                                        {{ optional($board->location)->code }} - {{ optional($board->location)->name }}
                                    </td>
                                    <td class="px-4 py-3">
                                        @php($statusLabel = $statusOptions[$board->status] ?? $board->status)
                                        @php($statusClass = match($board->status) {
                                            'in_stock' => 'badge badge-soft-success',
                                            'reserved' => 'badge badge-soft-warning',
                                            'out' => 'badge badge-soft-secondary',
                                            'scrap' => 'badge badge-soft-danger',
                                            default => 'badge text-bg-light'
                                        })
                                        <span class="{{ $statusClass }}">{{ $statusLabel }}</span>
                                    </td>
                                    <td class="px-4 py-3 text-end">
                                        <div class="d-inline-flex gap-2">
                                            <a href="{{ route('boards.show', $board) }}" class="btn btn-sm btn-outline-secondary">{{ __('ui.view') }}</a>
                                            @can('update', $board)
                                                <a href="{{ route('boards.edit', $board) }}" class="btn btn-sm btn-outline-primary">{{ __('ui.edit') }}</a>
                                            @endcan
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-4 py-5 text-center text-secondary">
                                        {{ __('ui.no_boards_found') }}
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="card-footer bg-white border-0 pt-0">
                    {{ $boards->links() }}
                </div>
            </div>
            </div>
        </div>
    </div>
</x-app-layout>
