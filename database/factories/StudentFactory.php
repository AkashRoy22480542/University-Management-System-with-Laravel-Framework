<?php

namespace Database\Factories;

use App\Models\Department;
use Illuminate\Database\Eloquent\Factories\Factory;

class StudentFactory extends Factory
{
    public function definition(): array
    {
        return [
            'department_id' => Department::factory(),
            'student_id' => fake()->unique()->numerify('2026#####'),
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'phone' => fake()->numerify('017########'),
            'admission_date' => fake()->dateTimeBetween('-3 years')->format('Y-m-d'),
        ];
    }
}
