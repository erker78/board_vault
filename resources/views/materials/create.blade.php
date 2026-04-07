<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="h3 fw-bold mb-1">{{ __('ui.create_material') }}</h2>
            <p class="mb-0 text-white-50">{{ __('ui.create_material_description') }}</p>
        </div>
    </x-slot>

    <div class="container">
        <div class="card admin-card">
            <div class="card-body p-4">
                <x-auth-validation-errors class="mb-4" :errors="$errors" />

                <form method="POST" action="{{ route('materials.store') }}">
                    @include('materials._form', ['submitLabel' => __('ui.create_material')])
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
