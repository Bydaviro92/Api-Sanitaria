<?php

namespace Database\Factories;

use App\Models\Appointment;
use App\Models\Patient;
use App\Models\Professional;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Appointment>
 */
class AppointmentFactory extends Factory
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
            'scheduled_at' => fake()->dateTimeBetween('+1 day', '+1 year'),
            'reason' => fake()->sentence(),
            'status' => 'scheduled',
        ];
    }
}
