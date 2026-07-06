<?php

namespace Database\Factories;

use App\Models\Expense;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Expense>
 */
class ExpenseFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => $this->faker->randomElement(['Electricity Bill', 'Water Bill', 'Internet Bill', 'Office Stationery', 'Classroom Cleaning Supplies', 'AC Maintenance']),
            'amount' => $this->faker->randomFloat(2, 20, 500),
            'expense_date' => $this->faker->dateTimeBetween('-2 months', 'now')->format('Y-m-d'),
            'category' => $this->faker->randomElement(['utilities', 'maintenance', 'supplies', 'rent', 'other']),
            'description' => $this->faker->optional()->sentence(),
        ];
    }
}
