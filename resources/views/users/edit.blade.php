<x-app-layout>
    <x-slot name="header">
        <div>
            <h1 class="h3 mb-1 text-white">{{ __('ui.edit_user') }}</h1>
            <p class="mb-0 text-white-50">{{ $user->name }}</p>
        </div>
    </x-slot>

    <div class="container">
        @if (session('status'))
            <div class="alert alert-success shadow-sm">{{ session('status') }}</div>
        @endif

        <div class="card admin-card">
            <div class="card-body p-4">
                <x-auth-validation-errors class="mb-4" :errors="$errors" />

                <form method="POST" action="{{ route('users.update', $user) }}" class="row g-3">
                    @csrf
                    @method('PUT')

                    <div class="col-md-6">
                        <x-label for="name" :value="__('ui.name')" />
                        <x-input id="name" name="name" type="text" :value="old('name', $user->name)" required />
                    </div>

                    <div class="col-md-6">
                        <x-label for="email" value="Email" />
                        <x-input id="email" name="email" type="email" :value="old('email', $user->email)" required />
                    </div>

                    <div class="col-md-6">
                        <x-label for="role" :value="__('ui.role')" />
                        <select id="role" name="role" class="form-select" required>
                            @foreach ($roleOptions as $value => $label)
                                <option value="{{ $value }}" @selected(old('role', $user->role) === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-12 d-flex gap-2">
                        <x-button>{{ __('ui.save_changes') }}</x-button>
                        <a href="{{ route('users.index') }}" class="btn btn-outline-secondary">{{ __('ui.back_to_list') }}</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
