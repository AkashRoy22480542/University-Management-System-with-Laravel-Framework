<?php

namespace Database\Factories;

use App\Models\Department;
use Illuminate\Database\Eloquent\Factories\Factory;

class CourseFactory extends Factory
{
    public function definition(): array
    {
        return [
            'department_id' => Department::factory(),
            'code' => strtoupper(fake()->unique()->bothify('???-###')),
            'title' => ucfirst(fake()->words(3, true)),
            'credit' => fake()->numberBetween(1, 4),
        ];
    }
}
