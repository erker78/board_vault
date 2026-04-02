@csrf

<div class="grid gap-6 md:grid-cols-2">
    <div>
        <x-label for="code" value="Material Code" />
        <x-input id="code" name="code" type="text" class="mt-1 block w-full" :value="old('code', $material->code)" required autofocus />
        <p class="mt-1 text-xs text-gray-500">Use a fixed pattern such as `M001`.</p>
    </div>

    <div>
        <x-label for="name" value="Material Name" />
        <x-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name', $material->name)" required />
    </div>

    <div>
        <x-label for="brand" value="Brand" />
        <x-input id="brand" name="brand" type="text" class="mt-1 block w-full" :value="old('brand', $material->brand)" />
    </div>

    <div class="flex items-center gap-3 pt-6">
        <input type="hidden" name="is_active" value="0">
        <input
            id="is_active"
            name="is_active"
            type="checkbox"
            value="1"
            class="rounded border-gray-300 text-gray-800 shadow-sm focus:ring-gray-500"
            @checked(old('is_active', $material->is_active ?? true))
        >
        <x-label for="is_active" value="Enable this material" />
    </div>

    <div class="md:col-span-2">
        <x-label for="note" value="Note" />
        <textarea id="note" name="note" rows="4" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-gray-500 focus:ring-gray-500">{{ old('note', $material->note) }}</textarea>
    </div>
</div>

<div class="mt-6 flex items-center gap-3">
    <x-button>{{ $submitLabel }}</x-button>
    <a href="{{ route('materials.index') }}" class="text-sm font-medium text-gray-600 hover:text-gray-900">
        Back to list
    </a>
</div>
