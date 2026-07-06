<?php

namespace Database\Factories;

use App\Models\StudentStatusHistory;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<StudentStatusHistory>
 */
class StudentStatusHistoryFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'student_id' => \App\Models\Student::factory(),
            'status_before' => $this->faker->randomElement(['active', 'graduated', 'left']),
            'status_after' => $this->faker->randomElement(['active', 'graduated', 'left']),
            'change_date' => $this->faker->dateTimeBetween('-1 year', 'now')->format('Y-m-d'),
            'reason' => $this->faker->optional(0.7)->sentence(),
        ];
    }
}
