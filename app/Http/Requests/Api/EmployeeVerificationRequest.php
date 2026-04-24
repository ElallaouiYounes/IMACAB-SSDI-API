<?php

namespace App\Http\Requests\Api;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class EmployeeVerificationRequest extends FormRequest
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
            return [
                'matricule' => ['required','string'],
            ];
        }

        public function messages(): array
        {
            return [
                'matricule.required' => 'Matricule is required.',
                'matricule.string' => 'matricule must be a valid string.',
            ];
        }
}
