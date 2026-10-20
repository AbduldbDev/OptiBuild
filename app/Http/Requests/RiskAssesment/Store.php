<?php

namespace App\Http\Requests\RiskAssesment;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class Store extends FormRequest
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
        $opt = fn(string $key) => array_keys(config("risk.options.$key"));

        return [
            // Project information
            'project_name'           => ['required', 'string', 'max:255'],
            'project_type'           => ['required', Rule::in($opt('project_type'))],
            'start_date'             => ['required', 'date'],
            'target_completion_date' => ['required', 'date', 'after:start_date'],
            'total_budget'           => ['required', 'numeric', 'min:1'],
            'project_location'       => ['required', 'string', 'max:255'],
            'contractor_id'          => ['required', 'exists:contractors,id'],
            'project_manager'        => ['required', 'string', 'max:255'],

            // Progress & budget status
            'planned_completion'      => ['required', 'numeric', 'between:0,100'],
            'actual_completion'       => ['required', 'numeric', 'between:0,100'],
            'budget_utilized'         => ['required', 'numeric', 'between:0,100'],
            'delays_count'            => ['required', 'integer', 'min:0'],
            'design_changes'          => ['required', Rule::in($opt('design_changes'))],
            'scope_adjustments'       => ['required', Rule::in($opt('scope_adjustments'))],
            'permit_issues'           => ['required', Rule::in($opt('permit_issues'))],
            'material_cost_variance'  => ['required', 'numeric', 'between:-100,500'],
            'labor_cost_variance'     => ['nullable', 'numeric', 'between:-100,500'],
            'equipment_cost_variance' => ['nullable', 'numeric', 'between:-100,500'],
            'weather_delay_days'      => ['required', 'integer', 'min:0'],

            // Resource availability
            'required_workforce'        => ['required', 'integer', 'min:1'],
            'available_workforce'       => ['required', 'integer', 'min:0'],
            'equipment_availability'    => ['required', 'numeric', 'between:0,100'],
            'material_delivery_status'  => ['required', Rule::in($opt('material_delivery_status'))],
            'subcontractor_performance' => ['required', Rule::in($opt('subcontractor_performance'))],
            'cash_flow_status'          => ['required', Rule::in($opt('cash_flow_status'))],

            'remarks' => ['nullable', 'string', 'max:2000'],
        ];
    }

    public function messages(): array
    {
        return [
            'target_completion_date.after' => 'The target completion date must be after the start date.',
            'contractor_id.required'       => 'Please select a contractor.',
        ];
    }

    protected function prepareForValidation(): void
    {
        // Blank optional numeric fields default to 0 so the service never sees null.
        $this->merge([
            'labor_cost_variance'     => $this->input('labor_cost_variance') ?: 0,
            'equipment_cost_variance' => $this->input('equipment_cost_variance') ?: 0,
        ]);
    }
}
