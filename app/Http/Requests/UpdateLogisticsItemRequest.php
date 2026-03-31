<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateLogisticsItemRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        // Only admin can update logistics items
        return auth()->user()?->roles === 'admin';
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        $itemId = $this->route('item') ? $this->route('item')->id : $this->route('id');

        return [
            'code' => [
                'sometimes',
                'string',
                'max:50',
                Rule::unique('logistics_items', 'code')->ignore($itemId)
            ],
            'name' => 'sometimes|string|max:255',
            'unit' => 'sometimes|string|max:50',
            'min_stock' => 'nullable|integer|min:0',
            'expired_date' => 'nullable|date',
            'description' => 'nullable|string',
        ];
    }
}
