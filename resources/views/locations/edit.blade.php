<x-app-layout>
    <x-slot name="header">
        <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-lg-between gap-2">
            <div>
                <h2 class="h3 fw-bold mb-1">{{ __('ui.edit_location') }}</h2>
                <p class="mb-0 text-white-50">{{ __('ui.edit_location_description') }}</p>
            </div>
            <div class="small text-white-50">
                {{ __('ui.updated') }}: {{ optional($location->updated_at)->format('Y-m-d H:i') }}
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
                <x-auth-validation-errors class="mb-4" :errors="$errors" />

                <form method="POST" action="{{ route('locations.update', $location) }}">
                    @method('PUT')
                    @include('locations._form', ['submitLabel' => __('ui.save_changes')])
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
