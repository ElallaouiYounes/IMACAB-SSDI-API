<?php

namespace App\Http\Requests\Api;

use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

class StoreZoneRequest extends FormRequest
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
            'key' => ['required','string','max:255','regex:/^[a-z0-9_]+$/',Rule::unique('zones', 'key')],
            'icon' => ['required','string','max:255'],
            'is_active' => ['sometimes','boolean'],
            'sort_order' => ['sometimes','integer','min:0'],

            'translations' => ['required','array'],
            'translations.fr.name' => ['required','string','max:255'],
            'translations.fr.description' => ['nullable','string'],
            'descriptions.en.name' => ['required','string','max:255'],
            'description.en.description' => ['nullable','string'],
        ];
    }
}
