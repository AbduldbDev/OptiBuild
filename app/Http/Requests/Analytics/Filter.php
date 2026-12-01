<?php

namespace App\Http\Requests\Analytics;

use App\Models\RiskLevel;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class Filter extends FormRequest
{
    public const RANGES = ['today', '7d', '30d', '3m', '6m', 'year', 'custom'];

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'range'        => ['nullable', Rule::in(self::RANGES)],
            'start_date'   => ['nullable', 'required_if:range,custom', 'date'],
            'end_date'     => ['nullable', 'required_if:range,custom', 'date', 'after_or_equal:start_date'],
            'project_type' => ['nullable', Rule::in(array_keys(config('risk.options.project_type')))],
            'risk_level'   => ['nullable', Rule::in(RiskLevel::query()->pluck('label')->all())],
            'location'     => ['nullable', Rule::in(config('risk.laguna_municipalities'))],
        ];
    }

    public function messages(): array
    {
        return [
            'start_date.required_if' => 'The start date is required for a custom range.',
            'end_date.required_if'   => 'The end date is required for a custom range.',
            'end_date.after_or_equal' => 'The start date cannot be later than the end date.',
        ];
    }

    public function filters(): array
    {
        $validated = $this->validated();

        return [
            'range'        => $validated['range'] ?? '',
            'start_date'   => $validated['start_date'] ?? null,
            'end_date'     => $validated['end_date'] ?? null,
            'project_type' => $validated['project_type'] ?? null,
            'risk_level'   => $validated['risk_level'] ?? null,
            'location'     => $validated['location'] ?? null,
        ];
    }
}
