<?php

namespace Database\Factories;

use App\Models\MedicalRecord;
use App\Models\Patient;
use App\Models\Professional;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<MedicalRecord>
 */
class MedicalRecordFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'patient_id' => Patient::factory(),
            'professional_id' => Professional::factory(),
            'appointment_id' => null,
            'diagnosis' => fake()->sentence(),
            'treatment' => fake()->optional()->sentence(),
            'notes' => fake()->optional()->paragraph(),
            'recorded_at' => now(),
        ];
    }
}
