@csrf

<div class="row g-4">
    <div class="col-md-6">
        <x-label for="code" :value="__('ui.location_code')" />
        <x-input id="code" name="code" type="text" class="mt-1" :value="old('code', $location->code)" required autofocus />
        <p class="form-text">{{ __('ui.use_fixed_pattern_location') }}</p>
    </div>

    <div class="col-md-6">
        <x-label for="name" :value="__('ui.location_name')" />
        <x-input id="name" name="name" type="text" class="mt-1" :value="old('name', $location->name)" required />
    </div>

    <div class="col-12">
        <x-label for="note" :value="__('ui.note')" />
        <textarea id="note" name="note" rows="4" class="form-control mt-1">{{ old('note', $location->note) }}</textarea>
    </div>

    <div class="col-md-6 d-flex align-items-center gap-3">
        <input type="hidden" name="is_active" value="0">
        <input
            id="is_active"
            name="is_active"
            type="checkbox"
            value="1"
            class="form-check-input mt-0"
            @checked(old('is_active', $location->is_active ?? true))
        >
        <x-label for="is_active" :value="__('ui.enable_this_location')" />
    </div>
</div>

<div class="mt-4 d-flex align-items-center gap-3">
    <x-button>{{ $submitLabel }}</x-button>
    <a href="{{ route('locations.index') }}" class="btn btn-outline-secondary">
        {{ __('ui.back_to_list') }}
    </a>
</div>
