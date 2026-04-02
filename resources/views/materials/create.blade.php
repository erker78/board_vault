<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">Create Material</h2>
            <p class="mt-1 text-sm text-gray-500">Add a new material master record for future board entries.</p>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-4xl sm:px-6 lg:px-8">
            <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <x-auth-validation-errors class="mb-4" :errors="$errors" />

                    <form method="POST" action="{{ route('materials.store') }}">
                        @include('materials._form', ['submitLabel' => 'Create Material'])
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
