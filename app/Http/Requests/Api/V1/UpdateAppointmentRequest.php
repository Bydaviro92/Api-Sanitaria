<?php

namespace App\Http\Requests\Api\V1;

use Illuminate\Foundation\Http\FormRequest;

class UpdateAppointmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'patient_id' => ['sometimes', 'required', 'integer', 'exists:patients,id'],
            'professional_id' => ['sometimes', 'required', 'integer', 'exists:professionals,id'],
            'scheduled_at' => ['sometimes', 'required', 'date'],
            'reason' => ['sometimes', 'required', 'string', 'max:500'],
            'status' => ['sometimes', 'required', 'in:scheduled,completed,cancelled'],
        ];
    }
}
