<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreLogisticTransactionRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        // Admin and tim can create transactions
        return in_array(auth()->user()?->roles, ['admin', 'tim']);
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        $rules = [
            'type' => 'required|in:in,out',
            'items' => 'required|array|min:1',
            'items.*.logistics_item_id' => 'required|exists:logistics_items,id',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.unit_price' => 'nullable|numeric|min:0',
            'items.*.total_price' => 'nullable|numeric|min:0',
            'reference_type' => 'nullable|string|max:50|in:post_disaster_report,disaster_report,donation',
            'reference_id' => 'nullable|string',
            'note' => 'nullable|string',
            'proof_images' => 'nullable|array',
            'proof_images.*' => 'nullable|file|image|mimes:jpeg,jpg,png,gif|max:5120', // max 5MB per image
        ];

        // For IN transactions, only allow 1 item
        if ($this->type === 'in') {
            $rules['items'] = 'required|array|size:1';
        }

        // Tambahan validasi untuk transaksi keluar (penerima logistik)
        if ($this->type === 'out') {
            $rules['foto_ktp'] = 'nullable|image|max:2048';
            $rules['nik'] = 'nullable|string|digits:16';
            $rules['alamat_lengkap'] = 'nullable|string';
            $rules['no_hp'] = 'nullable|string|max:15';
        }

        return $rules;
    }

    /**
     * Get custom messages for validation errors.
     */
    public function messages(): array
    {
        return [
            'type.required' => 'Transaction type is required',
            'type.in' => 'Transaction type must be either "in" or "out"',
            'items.required' => 'Items are required',
            'items.min' => 'At least 1 item is required',
            'items.size' => 'Transaction type "in" can only have 1 item',
            'items.*.logistics_item_id.required' => 'Logistics item is required',
            'items.*.logistics_item_id.exists' => 'Logistics item not found',
            'items.*.quantity.required' => 'Quantity is required',
            'items.*.quantity.min' => 'Quantity must be at least 1',
        ];
    }
}
