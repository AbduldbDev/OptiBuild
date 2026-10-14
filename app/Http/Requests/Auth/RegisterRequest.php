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
            'functional_role' => ['required', Rule::in(['stakeholder', 'evaluator', 'municipal', 'research'])],
            'designation' => ['required', Rule::in(['civil_eng', 'contractor', 'proj_mgr', 'site_eng', 'lgu_official'])],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'consent' => ['required', 'accepted'],
        ];
    }
}
