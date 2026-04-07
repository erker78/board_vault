<x-app-layout>
    <x-slot name="header">
        <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-lg-between gap-3">
            <div>
                <h1 class="h3 mb-1 text-white">{{ __('ui.users') }}</h1>
                <p class="mb-0 text-white-50">{{ __('ui.users_description') }}</p>
            </div>
        </div>
    </x-slot>

    <div class="container">
        @if (session('status'))
            <div class="alert alert-success shadow-sm">{{ session('status') }}</div>
        @endif

        <div class="card admin-card">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 admin-table">
                    <thead>
                        <tr>
                            <th class="px-4 py-3">{{ __('ui.name') }}</th>
                            <th class="px-4 py-3">Email</th>
                            <th class="px-4 py-3">{{ __('ui.role') }}</th>
                            <th class="px-4 py-3">{{ __('ui.updated') }}</th>
                            <th class="px-4 py-3 text-end">{{ __('ui.actions') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($users as $user)
                            <tr>
                                <td class="px-4 py-3 fw-semibold">{{ $user->name }}</td>
                                <td class="px-4 py-3">{{ $user->email }}</td>
                                <td class="px-4 py-3">{{ $roleOptions[$user->role] ?? $user->role }}</td>
                                <td class="px-4 py-3">{{ optional($user->updated_at)->format('Y-m-d H:i') }}</td>
                                <td class="px-4 py-3 text-end">
                                    <a href="{{ route('users.edit', $user) }}" class="btn btn-sm btn-outline-primary">{{ __('ui.edit') }}</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-4 py-5 text-center text-secondary">{{ __('ui.no_users_found') }}</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="card-footer bg-white border-0 pt-0">
                {{ $users->links() }}
            </div>
        </div>
    </div>
</x-app-layout>
