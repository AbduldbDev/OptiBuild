<?php

namespace App\Http\Requests\Project;

use App\Models\Project;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class Store extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $from = config('risk.scope_years.from') . '-01-01';
        $to   = config('risk.scope_years.to') . '-12-31';

        return [
            'name'                   => ['required', 'string', 'max:255'],
            'project_type'           => ['required', Rule::in(array_keys(config('risk.options.project_type')))],
            'location'               => ['required', Rule::in(config('risk.laguna_municipalities'))],
            'contractor'             => ['required', 'string', 'max:255'],
            'project_manager'        => ['required', 'string', 'max:255'],
            'start_date'             => ['required', 'date', "after_or_equal:$from", "before_or_equal:$to"],
            'target_completion_date' => ['required', 'date', 'after:start_date'],
            'total_budget'           => ['required', 'numeric', 'min:1'],
            'status'                 => ['required', Rule::in(array_keys(Project::STATUSES))],
            'description'            => ['nullable', 'string', 'max:2000'],
        ];
    }

    public function messages(): array
    {
        return [
            'location.in'                => 'Select a city or municipality in Laguna.',
            'start_date.after_or_equal'  => 'The system supports projects from ' . config('risk.scope_years.from') . ' onward.',
            'start_date.before_or_equal' => 'The system supports projects up to ' . config('risk.scope_years.to') . '.',
        ];
    }
}
