<?php

namespace App\Http\Requests\RiskAssesment;

use App\Models\Project;
use Illuminate\Foundation\Http\FormRequest;

class Store extends FormRequest
{
    public function authorize(): bool
    {
        // $project = $this->route('id');
        // return $project && ! $project->isArchived();
        return true;
    }

    protected function prepareForValidation(): void
    {
        if (blank($this->input('assessment_date'))) {
            $this->merge(['assessment_date' => now()->toDateString()]);
        }
    }

    public function rules(): array
    {
        $id = $this->route('id');

        $project = Project::findOrFail($id);

        // Get all disruption and cost factors from config
        $disruptionFactors = [];
        $costFactors = [];
        
        foreach (config('risk.factors', []) as $key => $factor) {
            if ($factor['model'] === 'disruption') {
                $disruptionFactors[] = $key;
            } elseif ($factor['model'] === 'cost') {
                $costFactors[] = $key;
            }
        }

        // Build validation rules for factors
        $factorRules = [];
        foreach (array_keys(config('risk.factors')) as $key) {
            // All disruption factors are required for regression model
            if (in_array($key, $disruptionFactors)) {
                $factorRules["factor_$key"] = ['required', 'integer', 'between:1,5'];
            } else {
                $factorRules["factor_$key"] = ['nullable', 'integer', 'between:1,5'];
            }
        }

        $rating = ['required', 'integer', 'between:1,5'];

        return [
            'assessment_date' => [
                'required',
                'date',
                'after_or_equal:' . $project->start_date->toDateString(),
                'before_or_equal:today',
            ],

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

            'remarks'         => ['nullable', 'string', 'max:2000'],
            'privacy_consent' => ['accepted'],
        ] + $factorRules;
    }

    public function messages(): array
    {
        return [
            'assessment_date.after_or_equal' => 'The assessment date cannot be before the project start date.',
            'privacy_consent.accepted'       => 'You must agree to the data privacy notice to continue.',
        ];
    }
}
