<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateProfileRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }


    public function rules(): array
    {
        $user = $this->user();

        return [
            'fullname' => ['sometimes', 'string', 'max:255'],
            'matricule' => ['sometimes', 'string', 'max:10', Rule::unique('users', 'matricule')->ignore($user?->id),],
            'email' => ['sometimes', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user?->id),]
        ];
    }
}
