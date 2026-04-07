<x-app-layout>
    <x-slot name="header">
        <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-lg-between gap-3">
            <div>
                <h1 class="h3 mb-1 text-white">{{ __('ui.materials') }}</h1>
                <p class="mb-0 text-white-50">{{ __('ui.materials_description') }}</p>
            </div>
            @can('create', App\Models\materials::class)
                <a href="{{ route('materials.create') }}" class="btn btn-light">{{ __('ui.new_material') }}</a>
            @endcan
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
                    <form method="GET" action="{{ route('materials.index') }}" class="row g-3 admin-filter p-3">
                        <div class="col-lg-6">
                            <x-label for="keyword" :value="__('ui.keyword')" />
                            <x-input id="keyword" name="keyword" type="text" :value="$filters['keyword']" placeholder="Search by code, name, or brand" />
                        </div>

                        <div class="col-lg-3">
                            <x-label for="status" :value="__('ui.status')" />
                            <select id="status" name="status" class="form-select">
                                <option value="active" @selected($filters['status'] === 'active')>{{ __('ui.active_only') }}</option>
                                <option value="inactive" @selected($filters['status'] === 'inactive')>{{ __('ui.inactive_only') }}</option>
                                <option value="all" @selected($filters['status'] === 'all')>{{ __('ui.all') }}</option>
                            </select>
                        </div>

                        <div class="col-lg-3 d-flex align-items-end gap-2">
                            <x-button>{{ __('ui.search') }}</x-button>
                            <a href="{{ route('materials.index') }}" class="btn btn-outline-secondary">{{ __('ui.clear') }}</a>
                        </div>
                    </form>
                </div>
            </div>

            <div class="card admin-card">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 admin-table">
                        <thead>
                            <tr>
                                <th class="px-4 py-3">{{ __('ui.code') }}</th>
                                <th class="px-4 py-3">{{ __('ui.name') }}</th>
                                <th class="px-4 py-3">{{ __('ui.brand') }}</th>
                                <th class="px-4 py-3">{{ __('ui.status') }}</th>
                                <th class="px-4 py-3">{{ __('ui.updated') }}</th>
                                <th class="px-4 py-3 text-end">{{ __('ui.actions') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($materials as $material)
                                <tr>
                                    <td class="px-4 py-3 fw-semibold">{{ $material->code }}</td>
                                    <td class="px-4 py-3">
                                        <div>{{ $material->name }}</div>
                                        @if ($material->note)
                                            <div class="small text-secondary mt-1">{{ \Illuminate\Support\Str::limit($material->note, 50) }}</div>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3">{{ $material->brand ?: '-' }}</td>
                                    <td class="px-4 py-3">
                                        @if ($material->is_active)
                                            <span class="badge badge-soft-success">{{ __('ui.active') }}</span>
                                        @else
                                            <span class="badge badge-soft-secondary">{{ __('ui.inactive') }}</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3">{{ optional($material->updated_at)->format('Y-m-d H:i') }}</td>
                                    <td class="px-4 py-3 text-end">
                                        <div class="d-inline-flex gap-2">
                                            @can('update', $material)
                                                <a href="{{ route('materials.edit', $material) }}" class="btn btn-sm btn-outline-primary">{{ __('ui.edit') }}</a>
                                                <form method="POST" action="{{ route('materials.toggle-active', $material) }}">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit" class="btn btn-sm btn-outline-secondary">
                                                        {{ $material->is_active ? __('ui.inactive') : __('ui.active') }}
                                                    </button>
                                                </form>
                                            @endcan
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-4 py-5 text-center text-secondary">
                                        {{ __('ui.no_materials_found') }}
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="card-footer bg-white border-0 pt-0">
                    {{ $materials->links() }}
                </div>
            </div>
    </div>
</x-app-layout>
