<?php

namespace App\Http\Requests\Api;

use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateIncidentRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return in_array($this->user()?->role, ['super','sub'], true);
    }

    public function rules(): array
    {
        return [
            'status' => ['required', Rule::in(['In Progress','Cancelled','Closed'])]
        ];
    }
}
