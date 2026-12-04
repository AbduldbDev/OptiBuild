<?php

namespace App\Http\Requests\RiskRecommendation;

use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;
use App\Models\Riskrecommendation;

class Store extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'category_key' => ['required', Rule::in(array_keys(RiskRecommendation::categories()))],
            'severity'     => ['required', Rule::in(array_keys(RiskRecommendation::SEVERITIES))],
            'action'       => ['required', 'string', 'min:5', 'max:1000'],
            'is_active'    => ['boolean'],
            'sort_order'   => ['nullable', 'integer', 'min:0', 'max:9999'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'is_active'  => $this->boolean('is_active'),
            'sort_order' => $this->input('sort_order') ?: 0,
            'action'     => trim((string) $this->input('action')),
        ]);
    }

    public function attributes(): array
    {
        return [
            'category_key' => 'risk category',
            'action'       => 'recommendation',
        ];
    }
}
