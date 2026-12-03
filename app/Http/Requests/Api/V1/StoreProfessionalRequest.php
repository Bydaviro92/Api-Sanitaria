<?php

namespace App\Http\Requests\Api\V1;

use Illuminate\Foundation\Http\FormRequest;

class StoreProfessionalRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'license_number' => ['required', 'string', 'max:60', 'unique:professionals,license_number'],
            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'specialty' => ['required', 'string', 'max:150'],
            'email' => ['nullable', 'email', 'max:255', 'unique:professionals,email'],
            'phone' => ['nullable', 'string', 'max:30'],
        ];
    }
}
