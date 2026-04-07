@csrf

<div class="row g-4">
    <div class="col-12">
        <x-label for="board_id" :value="__('ui.board')" />
        <select id="board_id" name="board_id" class="form-select mt-1" required>
            <option value="">{{ __('ui.board') }}</option>
            @foreach ($boards as $boardOption)
                <option value="{{ $boardOption->id }}" @selected((string) old('board_id', $transaction->board_id) === (string) $boardOption->id)>
                    {{ $boardOption->board_code }} | {{ optional($boardOption->material)->name }} | {{ $boardOption->length_mm }}x{{ $boardOption->width_mm }}x{{ $boardOption->thickness_mm }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="col-md-6">
        <x-label for="action" :value="__('ui.action')" />
        <select id="action" name="action" class="form-select mt-1" required>
            @foreach ($actionOptions as $value => $label)
                <option value="{{ $value }}" @selected(old('action', $transaction->action) === $value)>{{ $label }}</option>
            @endforeach
        </select>
    </div>

    <div class="col-md-6">
        <x-label for="source" :value="__('ui.source')" />
        <select id="source" name="source" class="form-select mt-1" required>
            @foreach ($sourceOptions as $value => $label)
                <option value="{{ $value }}" @selected(old('source', $transaction->source) === $value)>{{ $label }}</option>
            @endforeach
        </select>
    </div>

    <div class="col-md-6">
        <x-label for="from_location_id" :value="__('ui.from_location')" />
        <select id="from_location_id" name="from_location_id" class="form-select mt-1">
            <option value="">{{ __('ui.clear') }}</option>
            @foreach ($locations as $location)
                <option value="{{ $location->id }}" @selected((string) old('from_location_id', $transaction->from_location_id) === (string) $location->id)>
                    {{ $location->code }} - {{ $location->name }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="col-md-6">
        <x-label for="to_location_id" :value="__('ui.to_location')" />
        <select id="to_location_id" name="to_location_id" class="form-select mt-1">
            <option value="">{{ __('ui.clear') }}</option>
            @foreach ($locations as $location)
                <option value="{{ $location->id }}" @selected((string) old('to_location_id', $transaction->to_location_id) === (string) $location->id)>
                    {{ $location->code }} - {{ $location->name }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="col-md-6">
        <x-label for="occurred_at" :value="__('ui.occurred_at')" />
        <x-input id="occurred_at" name="occurred_at" type="datetime-local" class="mt-1" :value="old('occurred_at', optional($transaction->occurred_at)->format('Y-m-d\TH:i'))" required />
    </div>

    <div class="col-12">
        <x-label for="remark" :value="__('ui.remark')" />
        <textarea id="remark" name="remark" rows="4" class="form-control mt-1">{{ old('remark', $transaction->remark) }}</textarea>
    </div>
</div>

<div class="mt-4 d-flex align-items-center gap-3">
    <x-button>{{ $submitLabel }}</x-button>
    <a href="{{ route('inventory-transactions.index') }}" class="btn btn-outline-secondary">
        {{ __('ui.back_to_list') }}
    </a>
</div>
