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
            'functional_role' => ['required', Rule::in(array_keys(config('Options.user.functional_roles')))],
            'category' => ['required', Rule::in(array_keys(config('Options.user.categories')))],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'consent' => ['required', 'accepted'],
        ];
    }
}
