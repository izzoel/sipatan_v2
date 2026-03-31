<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePostDisasterAssessmentRequest extends FormRequest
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
            'post_disaster_report_id' => 'required|exists:post_disaster_reports,id',
            'assessments' => 'required|array|min:1',
            'assessments.*.indicator_id' => 'required|exists:damage_indicators,id',
            'assessments.*.sub_indicator_ids' => 'nullable|array',
            'assessments.*.sub_indicator_ids.*' => 'required|exists:damage_sub_indicators,id',
            'assessments.*.measurement_type' => 'required|in:kerusakan,kerugian',
            'assessments.*.is_checked' => 'required|boolean',
            'assessments.*.component_count' => 'nullable|integer|min:0',
            'assessments.*.damage_weight' => 'nullable|numeric|min:0|max:100',
            'assessments.*.damage_multiplier' => 'nullable|numeric|min:0',
            'assessments.*.quantity' => 'nullable|numeric|min:0',
            'assessments.*.unit_price' => 'nullable|numeric|min:0',
            'assessments.*.duration' => 'nullable|numeric|min:0',
            'assessments.*.duration_unit' => 'nullable|string|in:hari,bulan,tahun',
            'assessments.*.notes' => 'nullable|string|max:1000',
        ];
    }

    /**
     * Custom validation messages
     */
    public function messages(): array
    {
        return [
            'post_disaster_report_id.required' => 'ID laporan pasca bencana wajib diisi',
            'post_disaster_report_id.exists' => 'Laporan pasca bencana tidak ditemukan',
            'assessments.required' => 'Data assessment wajib diisi',
            'assessments.array' => 'Data assessment harus berupa array',
            'assessments.min' => 'Minimal harus ada 1 assessment',
            'assessments.*.indicator_id.required' => 'ID indikator wajib diisi',
            'assessments.*.indicator_id.exists' => 'Indikator tidak ditemukan',
            'assessments.*.sub_indicator_ids.array' => 'Sub-indikator harus berupa array',
            'assessments.*.sub_indicator_ids.*.exists' => 'Salah satu sub-indikator tidak ditemukan',
            'assessments.*.measurement_type.required' => 'Tipe pengukuran wajib diisi',
            'assessments.*.measurement_type.in' => 'Tipe pengukuran harus kerusakan atau kerugian',
            'assessments.*.is_checked.required' => 'Status checklist wajib diisi',
            'assessments.*.is_checked.boolean' => 'Status checklist harus true atau false',
            'assessments.*.component_count.integer' => 'Jumlah komponen harus berupa angka bulat',
            'assessments.*.component_count.min' => 'Jumlah komponen tidak boleh negatif',
            'assessments.*.damage_weight.numeric' => 'Bobot kerusakan harus berupa angka',
            'assessments.*.damage_weight.min' => 'Bobot kerusakan tidak boleh negatif',
            'assessments.*.damage_weight.max' => 'Bobot kerusakan maksimal 100',
            'assessments.*.quantity.numeric' => 'Kuantitas harus berupa angka',
            'assessments.*.quantity.min' => 'Kuantitas tidak boleh negatif',
            'assessments.*.unit_price.numeric' => 'Harga satuan harus berupa angka',
            'assessments.*.unit_price.min' => 'Harga satuan tidak boleh negatif',
            'assessments.*.duration.numeric' => 'Durasi harus berupa angka',
            'assessments.*.duration.min' => 'Durasi tidak boleh negatif',
            'assessments.*.duration_unit.in' => 'Unit durasi harus hari, bulan, atau tahun',
            'assessments.*.notes.max' => 'Catatan maksimal 1000 karakter',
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
