<?php

namespace App\Http\Requests;

use App\Models\inventory_transactions;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class Storeinventory_transactionsRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'board_id' => ['required', 'integer', 'exists:boards,id'],
            'action' => ['required', Rule::in(array_keys(inventory_transactions::actionOptions()))],
            'from_location_id' => ['nullable', 'integer', 'exists:locations,id'],
            'to_location_id' => ['nullable', 'integer', 'exists:locations,id'],
            'occurred_at' => ['required', 'date'],
            'source' => ['required', Rule::in(array_keys(inventory_transactions::sourceOptions()))],
            'remark' => ['nullable', 'string', 'max:2000'],
        ];
    }

    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            $action = $this->input('action');

            if ($action === inventory_transactions::ACTION_IN && ! $this->filled('to_location_id')) {
                $validator->errors()->add('to_location_id', __('ui.to_location_required_inbound'));
            }

            if ($action === inventory_transactions::ACTION_OUT && ! $this->filled('from_location_id')) {
                $validator->errors()->add('from_location_id', __('ui.from_location_required_outbound'));
            }

            if ($action === inventory_transactions::ACTION_MOVE) {
                if (! $this->filled('from_location_id')) {
                    $validator->errors()->add('from_location_id', __('ui.from_location_required_move'));
                }

                if (! $this->filled('to_location_id')) {
                    $validator->errors()->add('to_location_id', __('ui.to_location_required_move'));
                }
            }
        });
    }

    protected function prepareForValidation()
    {
        $this->merge([
            'remark' => $this->filled('remark') ? trim((string) $this->input('remark')) : null,
            'source' => $this->input('source', inventory_transactions::SOURCE_MANUAL),
        ]);
    }
}
