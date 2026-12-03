<?php

namespace Database\Seeders;

use App\Models\Appointment;
use App\Models\MedicalRecord;
use App\Models\Patient;
use App\Models\Professional;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class HealthDataSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $professionalUser = User::updateOrCreate(
            ['email' => 'profesional@salud.local'],
            ['name' => 'Ana Profesional', 'password' => 'password', 'role' => 'professional'],
        );
        $patientUser = User::updateOrCreate(
            ['email' => 'paciente@salud.local'],
            ['name' => 'Luis Paciente', 'password' => 'password', 'role' => 'patient'],
        );

        User::updateOrCreate(
            ['email' => 'admin@salud.local'],
            ['name' => 'Administración Salud', 'password' => 'password', 'role' => 'admin'],
        );

        $professional = Professional::updateOrCreate(
            ['license_number' => 'MED-DEMO-001'],
            [
                'user_id' => $professionalUser->id,
                'first_name' => 'Ana',
                'last_name' => 'Profesional',
                'specialty' => 'Medicina general',
                'email' => 'profesional@salud.local',
                'phone' => '600000001',
            ],
        );
        $patient = Patient::updateOrCreate(
            ['national_id' => '00000000-DEMO'],
            [
                'user_id' => $patientUser->id,
                'first_name' => 'Luis',
                'last_name' => 'Paciente',
                'date_of_birth' => '1990-01-01',
                'gender' => 'unspecified',
                'phone' => '600000002',
                'email' => 'paciente@salud.local',
                'address' => 'Dirección ficticia',
            ],
        );

        $appointment = Appointment::updateOrCreate(
            [
                'patient_id' => $patient->id,
                'professional_id' => $professional->id,
                'scheduled_at' => '2035-01-15 10:00:00',
            ],
            ['reason' => 'Consulta de seguimiento', 'status' => 'scheduled'],
        );

        MedicalRecord::updateOrCreate(
            ['appointment_id' => $appointment->id],
            [
                'patient_id' => $patient->id,
                'professional_id' => $professional->id,
                'diagnosis' => 'Registro de ejemplo sin datos clínicos reales.',
                'treatment' => 'Sin tratamiento indicado.',
                'notes' => 'Dato ficticio para pruebas locales.',
                'recorded_at' => '2035-01-15 10:30:00',
            ],
        );
    }
}
