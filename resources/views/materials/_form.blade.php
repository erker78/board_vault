@csrf

<div class="row g-4">
    <div class="col-md-6">
        <x-label for="code" :value="__('ui.material_code')" />
        <x-input id="code" name="code" type="text" class="mt-1" :value="old('code', $material->code)" required autofocus />
        <p class="form-text">{{ __('ui.use_fixed_pattern_material') }}</p>
    </div>

    <div class="col-md-6">
        <x-label for="name" :value="__('ui.material_name')" />
        <x-input id="name" name="name" type="text" class="mt-1" :value="old('name', $material->name)" required />
    </div>

    <div class="col-md-6">
        <x-label for="brand" :value="__('ui.brand')" />
        <x-input id="brand" name="brand" type="text" class="mt-1" :value="old('brand', $material->brand)" />
    </div>

    <div class="col-md-6 d-flex align-items-center gap-3 pt-md-4">
        <input type="hidden" name="is_active" value="0">
        <input
            id="is_active"
            name="is_active"
            type="checkbox"
            value="1"
            class="form-check-input mt-0"
            @checked(old('is_active', $material->is_active ?? true))
        >
        <x-label for="is_active" :value="__('ui.enable_this_material')" />
    </div>

    <div class="col-12">
        <x-label for="note" :value="__('ui.note')" />
        <textarea id="note" name="note" rows="4" class="form-control mt-1">{{ old('note', $material->note) }}</textarea>
    </div>
</div>

<div class="mt-4 d-flex align-items-center gap-3">
    <x-button>{{ $submitLabel }}</x-button>
    <a href="{{ route('materials.index') }}" class="btn btn-outline-secondary">
        {{ __('ui.back_to_list') }}
    </a>
</div>
