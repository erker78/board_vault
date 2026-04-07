@csrf

<div class="row g-4">
    <div class="col-md-6">
        <x-label for="board_code" :value="__('ui.board_code')" />
        <x-input id="board_code" name="board_code" type="text" class="mt-1" :value="old('board_code', $board->board_code)" required autofocus />
    </div>

    <div class="col-md-6">
        <x-label for="status" :value="__('ui.status')" />
        <select id="status" name="status" class="form-select mt-1">
            @foreach ($statusOptions as $value => $label)
                <option value="{{ $value }}" @selected(old('status', $board->status) === $value)>{{ $label }}</option>
            @endforeach
        </select>
    </div>

    <div class="col-md-6">
        <x-label for="material_id" :value="__('ui.material')" />
        <select id="material_id" name="material_id" class="form-select mt-1" required>
            <option value="">{{ __('ui.select_material') }}</option>
            @foreach ($materials as $material)
                <option value="{{ $material->id }}" @selected((string) old('material_id', $board->material_id) === (string) $material->id)>
                    {{ $material->code }} - {{ $material->name }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="col-md-6">
        <x-label for="location_id" :value="__('ui.location')" />
        <select id="location_id" name="location_id" class="form-select mt-1" required>
            <option value="">{{ __('ui.select_location') }}</option>
            @foreach ($locations as $location)
                <option value="{{ $location->id }}" @selected((string) old('location_id', $board->location_id) === (string) $location->id)>
                    {{ $location->code }} - {{ $location->name }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="col-md-4">
        <x-label for="length_mm" :value="__('ui.length_mm')" />
        <x-input id="length_mm" name="length_mm" type="number" min="1" class="mt-1" :value="old('length_mm', $board->length_mm)" required />
    </div>

    <div class="col-md-4">
        <x-label for="width_mm" :value="__('ui.width_mm')" />
        <x-input id="width_mm" name="width_mm" type="number" min="1" class="mt-1" :value="old('width_mm', $board->width_mm)" required />
    </div>

    <div class="col-md-4">
        <x-label for="thickness_mm" :value="__('ui.thickness_mm')" />
        <x-input id="thickness_mm" name="thickness_mm" type="number" min="1" class="mt-1" :value="old('thickness_mm', $board->thickness_mm)" required />
    </div>

    <div class="col-md-6">
        <x-label for="inbound_at" :value="__('ui.inbound_time')" />
        <x-input id="inbound_at" name="inbound_at" type="datetime-local" class="mt-1" :value="old('inbound_at', optional($board->inbound_at)->format('Y-m-d\\TH:i'))" />
    </div>

    <div class="col-md-6">
        <x-label for="last_moved_at" :value="__('ui.last_moved')" />
        <x-input id="last_moved_at" name="last_moved_at" type="datetime-local" class="mt-1" :value="old('last_moved_at', optional($board->last_moved_at)->format('Y-m-d\\TH:i'))" />
    </div>

    <div class="col-12">
        <x-label for="note" :value="__('ui.note')" />
        <textarea id="note" name="note" rows="4" class="form-control mt-1">{{ old('note', $board->note) }}</textarea>
    </div>
</div>

<div class="mt-4 d-flex align-items-center gap-3">
    <x-button>{{ $submitLabel }}</x-button>
    <a href="{{ route('boards.index') }}" class="btn btn-outline-secondary">
        {{ __('ui.back_to_list') }}
    </a>
</div>
