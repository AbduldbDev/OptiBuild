<?php

namespace App\Http\Requests\RiskLevel;

use App\Models\RiskLevel;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class Store extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $id = $this->route('id');

        return [
            'label'          => ['required', 'string', 'max:40', Rule::unique('risk_levels', 'label')->ignore($id)],
            'max_score'      => ['required', 'integer', 'between:1,100', Rule::unique('risk_levels', 'max_score')->ignore($id)],
            'color'          => ['required', Rule::in(array_keys(RiskLevel::COLORS))],
            'interpretation' => ['required', 'string', 'max:255'],
            'summary'        => ['required', 'string', 'max:500'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $v) {
            if ($v->errors()->has('max_score')) {
                return;
            }
            $id = $this->route('riskLevel')?->id;

            $someoneElseReaches100 = RiskLevel::where('max_score', 100)
                ->when($id, fn($q) => $q->where('id', '!=', $id))
                ->exists();

            if ((int) $this->input('max_score') !== 100 && ! $someoneElseReaches100) {
                $v->errors()->add('max_score', 'The highest level must end at 100 so every score belongs to a level.');
            }
        });
    }

    public function attributes(): array
    {
        return [
            'max_score'      => 'upper limit',
            'interpretation' => 'interpretation',
        ];
    }
}
