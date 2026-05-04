<?php

namespace App\Http\Requests\Api;

use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

class StoreIncidentRequest extends FormRequest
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
            'employee_matricule' => ['required','string', Rule::exists('employees','matricule')],
            'risk_type_id' => ['nullable','integer', Rule::exists('risk_types','id')],
            'incident_item_id' => ['nullable','integer',Rule::exists('incident_items','id')],
            'zone_id' => ['nullable','integer',Rule::exists('zones','id')],

            'custom_risk_description' => ['required_without:risk_type_id','nullable','string','max:2000'],
            'custom_incident_description' => ['required_without:incident_item_id','nullable','string','max:2000'],
            'custom_zone_description' => ['required_without:zone_id','nullable','string','max:2000'],
        ];
    }
}
