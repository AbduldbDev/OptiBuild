<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class RegisterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'functional_role' => ['required', Rule::in(['Project Stakeholder', 'Technical Evaluator / Auditor', 'Municipal Engineering Office (LGU)'])],
            'designation' => ['required', Rule::in(['Civil Engineer', 'Licensed Contractor / PCAB', 'Project Manager', 'Site / QA Engineer', 'Municipal Planning Officer'])],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'consent' => ['required', 'accepted'],
        ];
    }
}
