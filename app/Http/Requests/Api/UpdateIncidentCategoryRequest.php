<?php

namespace App\Http\Requests\Api;

use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateIncidentCategoryRequest extends FormRequest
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
        $incidentCategoryId = $this->route('incident_category')?->id;

        return [
            'risk_type_id' => [
                'sometimes',
                'required',
                'integer',
                Rule::exists('risk_types', 'id'),
            ],
            'key' => [
                'sometimes',
                'required',
                'string',
                'max:255',
                'regex:/^[a-z0-9_]+$/',
                Rule::unique('incident_categories', 'key')->ignore($incidentCategoryId),
            ],
            'is_active' => ['sometimes', 'boolean'],
            'sort_order' => ['sometimes', 'integer', 'min:0'],

            'translations' => ['sometimes', 'array'],
            'translations.fr.name' => ['sometimes', 'required', 'string', 'max:255'],
            'translations.en.name' => ['sometimes', 'required', 'string', 'max:255'],
        ];
    }
}
