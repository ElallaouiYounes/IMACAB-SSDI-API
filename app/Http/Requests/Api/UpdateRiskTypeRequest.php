<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateRiskTypeRequest extends FormRequest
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
        $riskTypeId = $this->route('risk_type')?->id;

        return [
            'key' => ['sometimes', 'required', 'string', 'max:255', 'unique:risk_types,key', Rule::unique('risk_types', 'key')->ignore($riskTypeId),],
            'icon' => ['sometimes', 'required', 'string', 'max:255'],
            'is_active' => ['sometimes', 'boolean'],
            'sort_order' => ['sometimes', 'integer', 'min:0'],

            'translations' => ['sometimes', 'array'],
            'translations.fr.name' => ['sometimes', 'required', 'string', 'max:255'],
            'translations.en.name' => ['sometimes', 'required', 'string', 'max:255'],
        ];
    }
}
