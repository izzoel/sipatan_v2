<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

/**
 * FormRequest untuk validasi pembuatan detail kerusakan baru
 */
class StorePostDisasterDamageDetailRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        // Authorization logic bisa ditambahkan di sini
        // Untuk sekarang, return true (policy akan handle di controller)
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
            'damage_indicator_id' => [
                'required',
                'integer',
                'exists:damage_indicators,id',
            ],
            'damage_level' => [
                'required',
                'string',
                'in:ringan,sedang,berat',
            ],
            'unit_price' => [
                'nullable',
                'numeric',
                'min:0',
                'max:999999999999.99',
            ],
            'total_damage_value' => [
                'nullable',
                'numeric',
                'min:0',
                'max:999999999999.99',
            ],
            'notes' => [
                'nullable',
                'string',
                'max:65535',
            ],
        ];
    }

    /**
     * Get custom attributes for validator errors.
     *
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'damage_indicator_id' => 'indikator kerusakan',
            'damage_level' => 'tingkat kerusakan',
            'unit_price' => 'harga satuan',
            'total_damage_value' => 'nilai total kerusakan',
            'notes' => 'catatan',
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'damage_indicator_id.required' => 'Indikator kerusakan wajib dipilih.',
            'damage_indicator_id.exists' => 'Indikator kerusakan yang dipilih tidak valid.',
            'damage_level.required' => 'Tingkat kerusakan wajib dipilih.',
            'damage_level.in' => 'Tingkat kerusakan harus salah satu dari: ringan, sedang, berat.',
            'unit_price.numeric' => 'Harga satuan harus berupa angka.',
            'unit_price.min' => 'Harga satuan tidak boleh negatif.',
            'total_damage_value.numeric' => 'Nilai total kerusakan harus berupa angka.',
            'total_damage_value.min' => 'Nilai total kerusakan tidak boleh negatif.',
            'notes.max' => 'Catatan terlalu panjang (maksimal 65535 karakter).',
        ];
    }

    /**
     * Handle a failed validation attempt.
     *
     * @param  \Illuminate\Contracts\Validation\Validator  $validator
     * @return void
     *
     * @throws \Illuminate\Http\Exceptions\HttpResponseException
     */
    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(
            response()->json([
                'success' => false,
                'message' => 'Validasi gagal.',
                'errors' => $validator->errors(),
            ], 422)
        );
    }
}
