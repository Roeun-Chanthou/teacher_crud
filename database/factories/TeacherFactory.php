<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Teacher>
 */
class TeacherFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
   public function definition(): array
    {
        return [
            'full_name' => fake()->name(),
            'gender' => fake()->randomElement(['male', 'female', 'other']),
            'degree' => fake()->randomElement([
                'Bachelor of Education',
                'Master of Education',
                'PhD in Education',
                'Bachelor of Science',
                'Master of Science',
                'Bachelor of Arts',
                'Master of Arts',
                'Associate Degree'
            ]),
            'tel' => fake()->phoneNumber(),
        ];
    }
}
