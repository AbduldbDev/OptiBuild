<?php

namespace App\Http\Requests\User;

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

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'user_type' => ['required', Rule::in(['admin', 'user'])],
            'functional_role' => ['required', Rule::in(['Project Stakeholder', 'Technical Evaluator / Auditor', 'Municipal Engineering Office (LGU)'])],
            'designation' => ['required', Rule::in(['Civil Engineer', 'Licensed Contractor / PCAB', 'Project Manager', 'Site / QA Engineer', 'Municipal Planning Officer'])],
            'avatar' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif,svg', 'max:2048'],
        ];
    }
}
