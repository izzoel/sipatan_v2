<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateDisasterIdentificationRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        // Check if user is creator or admin
        // $identification = $this->route('identification');
        // return auth()->user()?->roles === 'admin' ||
        //        $identification?->created_by === auth()->id();
        return in_array(auth()->user()?->roles, ['admin', 'tim']);
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'disaster_report_id' => 'sometimes|exists:disaster_reports,id',
            'disaster_category_id' => 'nullable|exists:disaster_categories,id',
            'date' => 'sometimes|date',
            'time' => 'nullable|date_format:H:i:s',
            'location_name' => 'sometimes|string|max:255',
            'latitude' => 'nullable|string|max:50',
            'longitude' => 'nullable|string|max:50',
            'cause' => 'nullable|string',
            'chronology' => 'nullable|string',

            // Damages validation - new structure with item, quantity, estimated_loss
            'damages' => 'nullable|array',
            'damages.*.item' => 'required|string|max:255',
            'damages.*.quantity' => 'required|integer|min:1',
            'damages.*.estimated_loss' => 'required|integer|min:0',

            'losses' => 'nullable|numeric|min:0',
            'actions_taken' => 'nullable|string',
            'urgent_needs' => 'nullable|string',

            // Attachments - support file upload (new images will be added to existing ones)
            'attachments' => 'nullable|array',
            'attachments.*' => 'nullable|file|image|mimes:jpeg,jpg,png,gif|max:5120', // Max 5MB per file
        ];
    }

    /**
     * Get custom messages for validation errors.
     */
    public function messages(): array
    {
        return [
            'disaster_report_id.exists' => 'Disaster report not found',
            'date.date' => 'Invalid date format',
            'location_name.string' => 'Location name must be a string',

            // Damages validation messages
            'damages.*.item.required' => 'Damage item name is required',
            'damages.*.item.string' => 'Damage item must be a string',
            'damages.*.item.max' => 'Damage item name cannot exceed 255 characters',
            'damages.*.quantity.required' => 'Damage quantity is required',
            'damages.*.quantity.integer' => 'Damage quantity must be an integer',
            'damages.*.quantity.min' => 'Damage quantity must be at least 1',
            'damages.*.estimated_loss.required' => 'Estimated loss is required',
            'damages.*.estimated_loss.integer' => 'Estimated loss must be an integer',
            'damages.*.estimated_loss.min' => 'Estimated loss cannot be negative',
        ];
    }
}
