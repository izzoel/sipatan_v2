<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePostDisasterReportRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        // Admin and tim can create post-disaster reports
        return in_array(auth()->user()?->roles, ['admin', 'tim']);
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'report_title' => 'required|string|max:255',
            'disaster_report_id' => 'nullable|exists:disaster_reports,id',
            'disaster_category_id' => 'required|exists:disaster_categories,id',
            'sector_id' => 'required|exists:post_disaster_sectors,id',
            'subsector_id' => 'nullable|exists:post_disaster_subsectors,id',
            'facility_id' => 'nullable|exists:post_disaster_facilities,id',
            'infrastructure_id' => 'nullable|exists:post_disaster_infrastructures,id',
            'subdistrict_id' => 'required|exists:subdistricts,id',
            'village_id' => 'required|exists:villages,id',
            'authority' => 'nullable|in:pusat,provinsi,kabupaten,masyarakat/swasta',
            'owner_name' => 'required|string|max:255',
            'owner_nik' => 'nullable|string|max:50',
            'owner_kk' => 'nullable|string|max:50',
            'estimated_content_value' => 'nullable|numeric|min:0',
            'officer_name' => 'nullable|string|max:255',
            'damage_level' => 'required|in:berat,sedang,ringan',
            'unit' => 'nullable|string|max:50',
            'average_size' => 'nullable|string|max:100',
            'unit_price' => 'nullable|numeric|min:0',
            'estimated_damage' => 'nullable|numeric|min:0',
            'estimated_loss' => 'nullable|numeric|min:0',
            'total_estimated' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string',
            'images' => 'nullable|array',
            'images.*' => 'nullable|file|image|mimes:jpeg,jpg,png,gif|max:5120', // max 5MB per image
            'latitude' => 'nullable|string|max:50',
            'longitude' => 'nullable|string|max:50',
        ];
    }

    /**
     * Get custom messages for validation errors.
     */
    public function messages(): array
    {
        return [
            'report_title.required' => 'Report title is required',
            'disaster_category_id.required' => 'Disaster category is required',
            'sector_id.required' => 'Sector is required',
            'subdistrict_id.required' => 'Subdistrict is required',
            'village_id.required' => 'Village is required',
            'owner_name.required' => 'Owner name is required',
            'damage_level.required' => 'Damage level is required',
        ];
    }
}
