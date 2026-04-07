<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\PatientRecord;
use App\Models\Appointment;
use App\Models\MedicalRecord;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create 15 patient records
        PatientRecord::factory(15)
            ->create()
            ->each(function ($patient) {
                // Each patient gets 2-5 appointments
                Appointment::factory(rand(2, 5))
                    ->create(['patient_record_id' => $patient->id])
                    ->each(function ($appointment) use ($patient) {
                        // 70% of appointments have medical records
                        if (rand(1, 100) <= 70) {
                            MedicalRecord::factory()
                                ->create([
                                    'patient_record_id' => $patient->id,
                                    'appointment_id' => $appointment->id
                                ]);
                        }
                    });
            });
    }
}