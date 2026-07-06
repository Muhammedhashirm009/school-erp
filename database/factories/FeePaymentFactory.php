<?php

namespace Database\Factories;

use App\Models\FeePayment;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<FeePayment>
 */
class FeePaymentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'fee_invoice_id' => \App\Models\FeeInvoice::factory(),
            'amount' => function (array $attributes) {
                return \App\Models\FeeInvoice::find($attributes['fee_invoice_id'])->amount ?? 500;
            },
            'payment_date' => $this->faker->dateTimeBetween('-1 month', 'now')->format('Y-m-d'),
            'payment_method' => $this->faker->randomElement(['cash', 'card', 'bank_transfer', 'online']),
            'reference_number' => 'REF-' . $this->faker->unique()->numberBetween(100000, 999999),
        ];
    }
}
