<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePostDisasterReportRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        // Check if user is creator or admin
        // $report = $this->route('report');
        // return auth()->user()?->roles === 'admin' ||
        //        $report?->created_by === auth()->id();
        return in_array(auth()->user()?->roles, ['admin', 'tim']);

    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'report_title' => 'sometimes|string|max:255',
            'disaster_report_id' => 'nullable|exists:disaster_reports,id',
            'disaster_category_id' => 'sometimes|exists:disaster_categories,id',
            'sector_id' => 'sometimes|exists:post_disaster_sectors,id',
            'subsector_id' => 'nullable|exists:post_disaster_subsectors,id',
            'facility_id' => 'nullable|exists:post_disaster_facilities,id',
            'infrastructure_id' => 'nullable|exists:post_disaster_infrastructures,id',
            'subdistrict_id' => 'sometimes|exists:subdistricts,id',
            'village_id' => 'sometimes|exists:villages,id',
            'authority' => 'nullable|in:pusat,provinsi,kabupaten,masyarakat/swasta',
            'owner_name' => 'sometimes|string|max:255',
            'owner_nik' => 'sometimes|string|max:50',
            'owner_kk' => 'sometimes|string|max:50',
            'estimated_content_value' => 'nullable|numeric|min:0',
            'officer_name' => 'nullable|string|max:255',
            'damage_level' => 'sometimes|in:berat,sedang,ringan',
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
}
