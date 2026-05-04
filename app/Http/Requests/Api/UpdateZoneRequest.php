<?php

namespace App\Http\Requests\Api;

use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateZoneRequest extends FormRequest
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
        $zoneId = $this->route('zone')?->id;

        return [
            'key' => ['sometimes','required','string','max:255','regex:/^[a-z0-9_]+$/',Rule::unique('zones', 'key')->ignore($zoneId)],
            'icon' => ['sometimes','required','string','max:255'],
            'is_active' => ['sometimes','boolean'],
            'sort_order' => ['sometimes','integer','min:0'],

            'translations' => ['sometimes','array'],
            'translations.fr.name' => ['sometimes','required','string','max:255'],
            'translations.fr.description' => ['nullable','string'],
            'descriptions.en.name' => ['sometimes','required','string','max:255'],
            'description.en.description' => ['nullable','string'],
        ];
    }
}
