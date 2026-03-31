<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePostDisasterAssessmentRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'sub_indicator_ids' => 'nullable|array',
            'sub_indicator_ids.*' => 'required|exists:damage_sub_indicators,id',
            'is_checked' => 'sometimes|required|boolean',
            'component_count' => 'nullable|integer|min:0',
            'damage_weight' => 'nullable|numeric|min:0|max:100',
            'damage_multiplier' => 'nullable|numeric|min:0',
            'quantity' => 'nullable|numeric|min:0',
            'unit_price' => 'nullable|numeric|min:0',
            'duration' => 'nullable|numeric|min:0',
            'duration_unit' => 'nullable|string|in:hari,bulan,tahun',
            'notes' => 'nullable|string|max:1000',
        ];
    }

    /**
     * Custom validation messages
     */
    public function messages(): array
    {
        return [
            'sub_indicator_ids.array' => 'Sub-indikator harus berupa array',
            'sub_indicator_ids.*.exists' => 'Salah satu sub-indikator tidak ditemukan',
            'is_checked.required' => 'Status checklist wajib diisi',
            'is_checked.boolean' => 'Status checklist harus true atau false',
            'component_count.integer' => 'Jumlah komponen harus berupa angka bulat',
            'component_count.min' => 'Jumlah komponen tidak boleh negatif',
            'damage_weight.numeric' => 'Bobot kerusakan harus berupa angka',
            'damage_weight.min' => 'Bobot kerusakan tidak boleh negatif',
            'damage_weight.max' => 'Bobot kerusakan maksimal 100',
            'quantity.numeric' => 'Kuantitas harus berupa angka',
            'quantity.min' => 'Kuantitas tidak boleh negatif',
            'unit_price.numeric' => 'Harga satuan harus berupa angka',
            'unit_price.min' => 'Harga satuan tidak boleh negatif',
            'duration.numeric' => 'Durasi harus berupa angka',
            'duration.min' => 'Durasi tidak boleh negatif',
            'duration_unit.in' => 'Unit durasi harus hari, bulan, atau tahun',
            'notes.max' => 'Catatan maksimal 1000 karakter',
        ];
    }

    /**
     * Prepare data for validation
     * Note: value calculation is now handled by Observer
     */
    protected function prepareForValidation(): void
    {
        // No need to calculate value here anymore
        // Observer will handle the calculation based on measurement_type
    }
}
