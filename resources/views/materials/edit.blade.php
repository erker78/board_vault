<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-2 md:flex-row md:items-center md:justify-between">
            <div>
                <h2 class="text-xl font-semibold leading-tight text-gray-800">Edit Material</h2>
                <p class="mt-1 text-sm text-gray-500">Update the code, name, brand, note, and active status.</p>
            </div>
            <div class="text-sm text-gray-500">
                Last updated: {{ optional($material->updated_at)->format('Y-m-d H:i') }}
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-4xl space-y-6 sm:px-6 lg:px-8">
            @if (session('status'))
                <div class="rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">
                    {{ session('status') }}
                </div>
            @endif

            <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <x-auth-validation-errors class="mb-4" :errors="$errors" />

                    <form method="POST" action="{{ route('materials.update', $material) }}">
                        @method('PUT')
                        @include('materials._form', ['submitLabel' => 'Save Changes'])
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
