<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AppointmentResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'patient_id' => $this->patient_id,
            'professional_id' => $this->professional_id,
            'scheduled_at' => $this->scheduled_at?->toIso8601String(),
            'reason' => $this->reason,
            'status' => $this->status,
            'patient' => PatientResource::make($this->whenLoaded('patient')),
            'professional' => ProfessionalResource::make($this->whenLoaded('professional')),
        ];
    }
}
