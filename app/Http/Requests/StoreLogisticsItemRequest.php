<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreLogisticsItemRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        // Only admin can create logistics items
        return auth()->user()?->roles === 'admin';
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'code' => 'required|string|max:50|unique:logistics_items,code',
            'name' => 'required|string|max:255',
            'unit' => 'required|string|max:50',
            'initial_stock' => 'required|integer|min:0',
            'min_stock' => 'nullable|integer|min:0',
            'expired_date' => 'nullable|date',
            'description' => 'nullable|string',
        ];
    }

    /**
     * Get custom messages for validation errors.
     */
    public function messages(): array
    {
        return [
            'code.required' => 'Item code is required',
            'code.unique' => 'Item code already exists',
            'name.required' => 'Item name is required',
            'unit.required' => 'Unit is required',
            'initial_stock.required' => 'Initial stock is required',
        ];
    }
}
