<?php

namespace App\Http\Requests\Api;

use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

class AssignIncidentRequest extends FormRequest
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
            'assigned_to_admin_id' => ['required','intiger',Rule::exists('users','id')->where('role','sub')]
        ];
    }
}
