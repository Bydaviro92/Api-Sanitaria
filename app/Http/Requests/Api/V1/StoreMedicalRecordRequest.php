<?php

namespace App\Http\Requests\Api\V1;

use App\Models\Appointment;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class StoreMedicalRecordRequest extends FormRequest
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
            'appointment_id' => ['nullable', 'integer', 'exists:appointments,id'],
            'diagnosis' => ['required', 'string'],
            'treatment' => ['nullable', 'string'],
            'notes' => ['nullable', 'string'],
            'recorded_at' => ['required', 'date'],
        ];
    }

    public function after(): array
    {
        return [
            function (Validator $validator): void {
                if ($validator->errors()->hasAny(['patient_id', 'professional_id', 'appointment_id'])) {
                    return;
                }

                $appointmentId = $this->input('appointment_id');

                if ($appointmentId === null) {
                    return;
                }

                $appointment = Appointment::find($appointmentId);

                if ($appointment === null) {
                    return;
                }

                if ($appointment->patient_id !== (int) $this->input('patient_id')) {
                    $validator->errors()->add('appointment_id', 'La cita debe pertenecer al paciente indicado.');
                }

                if ($appointment->professional_id !== (int) $this->input('professional_id')) {
                    $validator->errors()->add('appointment_id', 'La cita debe pertenecer al profesional indicado.');
                }
            },
        ];
    }
}
