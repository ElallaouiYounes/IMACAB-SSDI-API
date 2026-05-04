<?php

namespace App\Http\Requests\Api;

use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

class StoreIncidentItemRequest extends FormRequest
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
        return [
            'incident_category_id' => ['required', 'integer', Rule::exists('incident_categories', 'id')],
            'key' => ['required', 'string', 'max:255', 'regex:/^[a-z0-9_]+$/', Rule::unique('incident_items', 'key')],
            'icon' => ['required', 'string', 'max:255'],
            'priority' => ['required', Rule::in(['low', 'medium', 'high'])],
            'is_active' => ['sometimes', 'boolean'],
            'sort_order' => ['sometimes', 'integer', 'min:0'],

            'translations' => ['required', 'array'],
            'translations.fr.name' => ['required', 'string', 'max:255'],
            'translations.fr.description' => ['nullable', 'string'],
            'translations.en.name' => ['required', 'string', 'max:255'],
            'translations.en.description' => ['nullable', 'string'],
        ];
    }
}
