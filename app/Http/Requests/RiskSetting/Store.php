<?php

namespace App\Http\Requests\RiskSetting;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class Store extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'r_squared_disruption'      => ['required', 'numeric', 'between:0,1'],
            'r_squared_cost'            => ['required', 'numeric', 'between:0,1'],
            'r_squared_strong'          => ['required', 'numeric', 'between:0,1', 'gte:r_squared_moderate'],
            'r_squared_moderate'        => ['required', 'numeric', 'between:0,1'],
            'overall_weight_disruption' => ['required', 'numeric', 'between:0,1'],
            'overall_weight_cost'       => ['required', 'numeric', 'between:0,1'],
            'recommendation_threshold'  => ['required', 'integer', 'between:0,100'],
            'high_threshold'            => ['required', 'integer', 'between:0,100', 'gt:recommendation_threshold'],
            'remarks'                   => ['nullable', 'string', 'max:255'],
        ];
    }
}
