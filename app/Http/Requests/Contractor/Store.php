<?php

namespace App\Http\Requests\Contractor;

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
            'business_name' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'contractor_classification' => ['required', 'string'],
            'services_offered' => ['required', 'string'],
            'logo' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif,svg', 'max:2048'],
            'pcab_license_number' => ['nullable', 'string', 'max:255', Rule::unique('contractors', 'pcab_license_number')],
            'license_issued_at' => ['nullable', 'date'],
            'license_expires_at' => ['nullable', 'date', 'after_or_equal:license_issued_at',],
            'contact_person' => ['nullable', 'string', 'max:255'],
            'position' => ['nullable', 'string', 'max:255',],
            'contact_number' => ['nullable', 'string', 'min:10', 'max:12'],
            'website' => ['nullable', 'string', 'max:255',],
            'email' => ['nullable', 'string', 'max:255',],
            'facebook' => ['nullable', 'string', 'max:255',],
            'instagram' => ['nullable', 'string', 'max:255',],
            'region' => ['nullable', 'string', 'max:255',],
            'province' => ['nullable', 'string', 'max:255',],
            'city' => ['nullable', 'string', 'max:255',],
            'barangay' => ['nullable', 'string', 'max:255',],
            'street' => ['nullable', 'string', 'max:255',],
            'remarks' => ['nullable', 'string'],
        ];
    }
}
