<?php

namespace App\Http\Requests\Api;

use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateIncidentItemRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()?->role === 'super';
    }

    public function rules(): array
    {
        $incidentItemId = $this->route('incident_item')?->id;

        return [
            'incident_category_id' => ['sometimes', 'required', 'integer', Rule::exists('incident_categories', 'id')],
            'key' => ['sometimes', 'required', 'string', 'max:255', 'regex:/^[a-z0-9_]+$/', Rule::unique('incident_items', 'key')->ignore($incidentItemId)],
            'icon' => ['sometimes', 'required', 'string', 'max:255'],
            'priority' => ['sometimes', 'required', Rule::in(['low', 'medium', 'high'])],
            'is_active' => ['sometimes', 'boolean'],
            'sort_order' => ['sometimes', 'integer', 'min:0'],

            'translations' => ['sometimes', 'array'],
            'translations.fr.name' => ['sometimes', 'required', 'string', 'max:255'],
            'translations.fr.description' => ['nullable', 'string'],
            'translations.en.name' => ['sometimes', 'required', 'string', 'max:255'],
            'translations.en.description' => ['nullable', 'string'],
        ];
    }
}
