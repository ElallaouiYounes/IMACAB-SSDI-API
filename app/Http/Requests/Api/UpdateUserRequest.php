<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateUserRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()?->role === 'super';
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $admin = $this->route('admin');

        return [
            'fullname' => ['sometimes','string','max:255'],
            'matricule' => ['sometimes','string','max:10',Rule::unique('users','matricule')->ignore($admin?->id)],
            'email' => ['sometimes','email','max:255',Rule::unique('users','email')->ignore($admin?->id)],
            'password' => ['sometimes','string','min:8','confirmed'],
            'role' => ['sometimes',Rule::in(['super','sub'])],
            'is_protected' => ['sometimes','boolean'],
        ];
    }
}
