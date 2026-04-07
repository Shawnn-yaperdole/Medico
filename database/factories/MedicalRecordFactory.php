<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\PatientRecord;
use App\Models\Appointment;

class MedicalRecordFactory extends Factory
{
    public function definition(): array
    {
        return [
            'patient_record_id' => PatientRecord::factory(),
            'appointment_id' => null,
            'diagnosis' => $this->faker->randomElement([
                'Common Cold', 'Influenza', 'Hypertension', 'Migraine', 'Bronchitis'
            ]),
            'test_results' => $this->faker->randomElement([
                'Blood work: Normal', 'X-Ray: No abnormalities', 
                'MRI: Normal', 'Blood pressure: Elevated', 'All tests normal'
            ]),
            'prescription' => $this->faker->randomElement([
                'Amoxicillin 500mg', 'Lisinopril 10mg', 'Ibuprofen 400mg',
                'No prescription needed', 'Rest and hydration'
            ]),
            'doctor_notes' => $this->faker->paragraph(),
            'record_date' => $this->faker->dateTimeBetween('-1 year', 'now'),
        ];
    }
}