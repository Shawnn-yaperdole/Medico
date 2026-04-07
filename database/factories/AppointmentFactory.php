<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\PatientRecord;

class AppointmentFactory extends Factory
{
    public function definition(): array
    {
        return [
            'patient_record_id' => PatientRecord::factory(),
            'doctor_name' => $this->faker->name('male'),
            'doctor_specialty' => $this->faker->randomElement([
                'Cardiology', 'Neurology', 'Pediatrics', 'Orthopedics', 'Dermatology'
            ]),
            'appointment_date' => $this->faker->dateTimeBetween('now', '+30 days'),
            'status' => $this->faker->randomElement(['scheduled', 'completed', 'cancelled']),
            'notes' => $this->faker->sentence(),
        ];
    }
}