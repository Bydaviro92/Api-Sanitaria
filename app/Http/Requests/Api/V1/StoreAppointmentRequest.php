<?php

namespace App\Http\Requests\Api\V1;

use Illuminate\Foundation\Http\FormRequest;

class StoreAppointmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'patient_id' => ['required', 'integer', 'exists:patients,id'],
            'professional_id' => ['required', 'integer', 'exists:professionals,id'],
            'scheduled_at' => ['required', 'date'],
            'reason' => ['required', 'string', 'max:500'],
            'status' => ['sometimes', 'in:scheduled,completed,cancelled'],
        ];
    }
}
