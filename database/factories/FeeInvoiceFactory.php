<?php

namespace Database\Factories;

use App\Models\FeeInvoice;
use App\Models\Student;
use App\Models\FeeStructure;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<FeeInvoice>
 */
class FeeInvoiceFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $structure = FeeStructure::inRandomOrder()->first() ?? FeeStructure::factory()->create();
        $student = Student::inRandomOrder()->first() ?? Student::factory()->create();

        return [
            'student_id' => $student->id,
            'fee_structure_id' => $structure->id,
            'class' => $student->class,
            'academic_year' => $student->academic_year,
            'fee_type' => $structure->fee_type,
            'amount' => $structure->amount,
            'paid_amount' => 0.00,
            'due_date' => $structure->due_date,
            'status' => 'unpaid',
            'cancelled_at' => null,
        ];
    }
}
