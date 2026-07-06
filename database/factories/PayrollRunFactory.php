<?php

namespace Database\Factories;

use App\Models\PayrollRun;
use App\Models\Teacher;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<PayrollRun>
 */
class PayrollRunFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'teacher_id' => Teacher::factory(),
            'month' => (int) $this->faker->numberBetween(1, 12),
            'year' => 2026,
            'base_salary' => function (array $attributes) {
                return Teacher::find($attributes['teacher_id'])->salary ?? 3000.00;
            },
            'allowances' => 0.00,
            'deductions' => 0.00,
            'net_salary' => function (array $attributes) {
                return $attributes['base_salary'];
            },
            'status' => $this->faker->randomElement(['draft', 'finalized', 'paid']),
            'paid_at' => function (array $attributes) {
                return $attributes['status'] === 'paid' ? now()->subDays(rand(1, 10)) : null;
            },
        ];
    }
}
