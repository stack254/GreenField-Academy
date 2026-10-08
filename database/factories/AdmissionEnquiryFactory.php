<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class AdmissionEnquiryFactory extends Factory
{
    public function definition(): array
    {
        return ['reference' => (string) Str::uuid(), 'guardian_name' => fake()->name(), 'email' => fake()->safeEmail(), 'phone' => '+254712345678', 'grade' => 'Grade 1', 'entry_year' => now()->year + 1, 'term' => 1, 'message' => 'Please send admissions information.', 'status' => 'new', 'consented_at' => now(), 'privacy_version' => '2026-10-07'];
    }
}
