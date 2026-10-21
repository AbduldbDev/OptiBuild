<?php

namespace App\Http\Requests\RiskAssesment;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * NOTE: I have not seen your current Store request. Compare this with it and merge,
 * keeping any custom messages / authorize() logic you already have.
 */
class Store extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        // Default the "as of" date to today when the field is empty.
        if (blank($this->input('assessment_date'))) {
            $this->merge(['assessment_date' => now()->toDateString()]);
        }
    }

    public function rules(): array
    {
        $from = config('risk.scope_years.from') . '-01-01';
        $to   = config('risk.scope_years.to') . '-12-31';

        // Table 1 / Table 2 indicators: 1-5, optional (blank = skipped, weights renormalize).
        // Change 'nullable' to 'required' once you want every indicator to be mandatory.
        $factorRules = [];
        foreach (array_keys(config('risk.factors')) as $key) {
            $factorRules["factor_$key"] = ['nullable', 'integer', 'between:1,5'];
        }

        $rating = ['required', 'integer', 'between:1,5'];

        return [
            // Project information
            'project_name'           => ['required', 'string', 'max:255'],
            'project_type'           => ['required', Rule::in(array_keys(config('risk.options.project_type')))],
            'project_location'       => ['required', Rule::in(config('risk.laguna_municipalities'))],
            'start_date'             => ['required', 'date', "after_or_equal:$from", "before_or_equal:$to"],
            'target_completion_date' => ['required', 'date', 'after:start_date'],
            'assessment_date'        => ['required', 'date', 'after_or_equal:start_date', 'before_or_equal:today'],
            'total_budget'           => ['required', 'numeric', 'min:1'],
            'contractor_id'          => ['required', 'exists:contractors,id'],
            'project_manager'        => ['required', 'string', 'max:255'],

            // Progress & budget status
            'planned_completion'      => ['required', 'numeric', 'between:0,100'],
            'actual_completion'       => ['required', 'numeric', 'between:0,100'],
            'budget_utilized'         => ['required', 'numeric', 'between:0,100'],
            'delays_count'            => ['required', 'integer', 'min:0'],
            'design_changes'          => $rating,
            'scope_adjustments'       => $rating,
            'permit_issues'           => $rating,
            'weather_delay_days'      => ['required', 'integer', 'min:0'],
            'material_cost_variance'  => ['required', 'numeric', 'between:-100,1000'],
            'labor_cost_variance'     => ['nullable', 'numeric', 'between:-100,1000'],
            'equipment_cost_variance' => ['nullable', 'numeric', 'between:-100,1000'],

            // Resource availability
            'required_workforce'        => ['required', 'integer', 'min:1'],
            'available_workforce'       => ['required', 'integer', 'min:0'],
            'equipment_availability'    => ['required', 'numeric', 'between:0,100'],
            'material_delivery_status'  => $rating,
            'subcontractor_performance' => $rating,
            'cash_flow_status'          => $rating,

            'remarks' => ['nullable', 'string', 'max:2000'],

            // Data privacy consent (Ethical Considerations)
            'privacy_consent' => ['accepted'],
        ] + $factorRules;
    }

    public function messages(): array
    {
        return [
            'project_location.in'      => 'Select a city or municipality in Laguna.',
            'start_date.after_or_equal' => 'The study covers projects from ' . config('risk.scope_years.from') . ' onward.',
            'start_date.before_or_equal' => 'The study covers projects up to ' . config('risk.scope_years.to') . '.',
            'privacy_consent.accepted' => 'You must agree to the data privacy notice to continue.',
        ];
    }
}
