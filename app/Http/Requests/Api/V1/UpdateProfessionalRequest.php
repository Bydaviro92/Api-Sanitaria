<?php

namespace App\Http\Requests\Api\V1;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateProfessionalRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $professional = $this->route('professional');

        return [
            'license_number' => ['sometimes', 'required', 'string', 'max:60', Rule::unique('professionals', 'license_number')->ignore($professional)],
            'first_name' => ['sometimes', 'required', 'string', 'max:100'],
            'last_name' => ['sometimes', 'required', 'string', 'max:100'],
            'specialty' => ['sometimes', 'required', 'string', 'max:150'],
            'email' => ['sometimes', 'nullable', 'email', 'max:255', Rule::unique('professionals', 'email')->ignore($professional)],
            'phone' => ['sometimes', 'nullable', 'string', 'max:30'],
        ];
    }
}
