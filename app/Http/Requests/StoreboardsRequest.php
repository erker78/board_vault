<?php

namespace App\Http\Requests;

use App\Models\boards;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreboardsRequest extends FormRequest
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
            'board_code' => [
                'required',
                'string',
                'max:50',
                Rule::unique('boards', 'board_code'),
            ],
            'material_id' => ['required', 'integer', 'exists:materials,id'],
            'location_id' => ['required', 'integer', 'exists:locations,id'],
            'length_mm' => ['required', 'integer', 'min:1', 'max:100000'],
            'width_mm' => ['required', 'integer', 'min:1', 'max:100000'],
            'thickness_mm' => ['required', 'integer', 'min:1', 'max:10000'],
            'status' => ['required', Rule::in(array_keys(boards::statusOptions()))],
            'inbound_at' => ['nullable', 'date'],
            'last_moved_at' => ['nullable', 'date'],
            'note' => ['nullable', 'string', 'max:2000'],
        ];
    }

    protected function prepareForValidation()
    {
        $this->merge([
            'board_code' => strtoupper(trim((string) $this->input('board_code'))),
            'note' => $this->filled('note') ? trim((string) $this->input('note')) : null,
            'status' => $this->input('status', boards::STATUS_IN_STOCK),
        ]);
    }
}
