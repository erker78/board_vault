<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
            <div>
                <h2 class="text-xl font-semibold leading-tight text-gray-800">Materials</h2>
                <p class="mt-1 text-sm text-gray-500">Manage the material master data used by board records.</p>
            </div>
            <a href="{{ route('materials.create') }}" class="inline-flex items-center justify-center rounded-md bg-gray-800 px-4 py-2 text-sm font-semibold text-white transition hover:bg-gray-700">
                New Material
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-7xl space-y-6 sm:px-6 lg:px-8">
            @if (session('status'))
                <div class="rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">
                    {{ session('status') }}
                </div>
            @endif

            <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                <div class="border-b border-gray-200 p-6">
                    <form method="GET" action="{{ route('materials.index') }}" class="grid gap-4 md:grid-cols-[2fr,1fr,auto]">
                        <div>
                            <x-label for="keyword" value="Keyword" />
                            <x-input id="keyword" name="keyword" type="text" class="mt-1 block w-full" :value="$filters['keyword']" placeholder="Search by code, name, or brand" />
                        </div>

                        <div>
                            <x-label for="status" value="Status" />
                            <select id="status" name="status" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-gray-500 focus:ring-gray-500">
                                <option value="active" @selected($filters['status'] === 'active')>Active only</option>
                                <option value="inactive" @selected($filters['status'] === 'inactive')>Inactive only</option>
                                <option value="all" @selected($filters['status'] === 'all')>All</option>
                            </select>
                        </div>

                        <div class="flex items-end gap-3">
                            <x-button>Search</x-button>
                            <a href="{{ route('materials.index') }}" class="pb-2 text-sm font-medium text-gray-600 hover:text-gray-900">
                                Clear
                            </a>
                        </div>
                    </form>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Code</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Name</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Brand</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Status</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Updated</th>
                                <th class="px-6 py-3 text-right text-xs font-semibold uppercase tracking-wider text-gray-500">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 bg-white">
                            @forelse ($materials as $material)
                                <tr>
                                    <td class="whitespace-nowrap px-6 py-4 text-sm font-semibold text-gray-900">{{ $material->code }}</td>
                                    <td class="px-6 py-4 text-sm text-gray-700">
                                        <div>{{ $material->name }}</div>
                                        @if ($material->note)
                                            <div class="mt-1 text-xs text-gray-500">{{ \Illuminate\Support\Str::limit($material->note, 50) }}</div>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-700">{{ $material->brand ?: '-' }}</td>
                                    <td class="whitespace-nowrap px-6 py-4 text-sm">
                                        @if ($material->is_active)
                                            <span class="inline-flex rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-800">Active</span>
                                        @else
                                            <span class="inline-flex rounded-full bg-gray-200 px-3 py-1 text-xs font-semibold text-gray-700">Inactive</span>
                                        @endif
                                    </td>
                                    <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-700">{{ optional($material->updated_at)->format('Y-m-d H:i') }}</td>
                                    <td class="whitespace-nowrap px-6 py-4 text-right text-sm">
                                        <div class="flex justify-end gap-3">
                                            <a href="{{ route('materials.edit', $material) }}" class="font-medium text-gray-700 hover:text-gray-900">
                                                Edit
                                            </a>
                                            <form method="POST" action="{{ route('materials.toggle-active', $material) }}">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="font-medium text-red-600 hover:text-red-700">
                                                    {{ $material->is_active ? 'Deactivate' : 'Activate' }}
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-10 text-center text-sm text-gray-500">
                                        No materials match the current filters.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="border-t border-gray-200 px-6 py-4">
                    {{ $materials->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
