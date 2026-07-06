<?php

namespace Database\Factories;

use App\Models\Teacher;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Teacher>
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
            'first_name' => $this->faker->firstName(),
            'last_name' => $this->faker->lastName(),
            'email' => $this->faker->unique()->safeEmail(),
            'phone' => $this->faker->phoneNumber(),
            'joining_date' => $this->faker->dateTimeBetween('-5 years', '-1 year')->format('Y-m-d'),
            'status' => 'active',
            'salary' => $this->faker->randomFloat(2, 2500, 6000),
            'designation' => $this->faker->randomElement(['Class Teacher', 'Math Teacher', 'Science Teacher', 'English Teacher', 'LKG Coordinator', 'UKG Coordinator']),
        ];
    }
}
