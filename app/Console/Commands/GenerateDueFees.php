<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Student;
use App\Models\FeeStructure;
use App\Models\FeeInvoice;
use Carbon\Carbon;

class GenerateDueFees extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'fees:generate-due';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generate joining fees on admission and recurring fees every 3 months for active students';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info("Starting fee generation process...");
        $activeStudents = Student::where('status', 'active')->get();
        $generatedCount = 0;

        foreach ($activeStudents as $student) {
            // Get all fee structures for this student's class and academic year
            $structures = FeeStructure::where('class', $student->class)
                ->where('academic_year', $student->academic_year)
                ->get();

            foreach ($structures as $structure) {
                $frequency = $structure->frequency ?: 'quarterly';

                if ($frequency === 'one_time' || $structure->fee_type === 'Admission') {
                    // 1. One-time/Joining Fees (generate once on admission)
                    $exists = FeeInvoice::where('student_id', $student->id)
                        ->where('fee_structure_id', $structure->id)
                        ->exists();

                    if (!$exists) {
                        FeeInvoice::create([
                            'student_id' => $student->id,
                            'fee_structure_id' => $structure->id,
                            'class' => $student->class, // Snapshot current class
                            'academic_year' => $student->academic_year, // Snapshot academic year
                            'fee_type' => $structure->fee_type,
                            'amount' => $structure->amount, // Snapshot amount
                            'paid_amount' => 0.00,
                            'due_date' => $structure->due_date ?? Carbon::today()->addDays(30),
                            'status' => 'unpaid',
                        ]);
                        $generatedCount++;
                        $this->line("Generated one-time fee ({$structure->fee_type}) for student: {$student->name} (ID: {$student->id})");
                    }
                } else {
                    // 2. Recurring Fees (Tuition, Transport, etc. every 1 or 3 months)
                    // Get latest invoice for this student, structure, and type (exclude cancelled)
                    $latestInvoice = FeeInvoice::where('student_id', $student->id)
                        ->where('fee_structure_id', $structure->id)
                        ->where('status', '!=', 'cancelled')
                        ->orderBy('created_at', 'desc')
                        ->first();

                    $intervalMonths = ($frequency === 'monthly') ? 1 : 3;

                    if (!$latestInvoice) {
                        // First generation of this recurring fee
                        FeeInvoice::create([
                            'student_id' => $student->id,
                            'fee_structure_id' => $structure->id,
                            'class' => $student->class, // Snapshot current class
                            'academic_year' => $student->academic_year, // Snapshot academic year
                            'fee_type' => $structure->fee_type,
                            'amount' => $structure->amount, // Snapshot amount
                            'paid_amount' => 0.00,
                            'due_date' => $structure->due_date ?? Carbon::today()->addDays(30),
                            'status' => 'unpaid',
                        ]);
                        $generatedCount++;
                        $this->line("Generated initial recurring fee ({$structure->fee_type}) for student: {$student->name} (ID: {$student->id})");
                    } else {
                        // Subsequent generations (every 1 or 3 months)
                        $monthsSinceLast = Carbon::parse($latestInvoice->created_at)->diffInMonths(Carbon::now());
                        
                        if ($monthsSinceLast >= $intervalMonths) {
                            // Calculate new due date
                            $newDueDate = Carbon::parse($latestInvoice->due_date)->addMonths($intervalMonths);

                            FeeInvoice::create([
                                'student_id' => $student->id,
                                'fee_structure_id' => $structure->id,
                                'class' => $student->class, // Snapshot current class
                                'academic_year' => $student->academic_year, // Snapshot academic year
                                'fee_type' => $structure->fee_type,
                                'amount' => $structure->amount, // Snapshot amount
                                'paid_amount' => 0.00,
                                'due_date' => $newDueDate,
                                'status' => 'unpaid',
                            ]);
                            $generatedCount++;
                            $this->line("Generated recurring fee ({$structure->fee_type}) for student: {$student->name} (ID: {$student->id})");
                        }
                    }
                }
            }
        }

        $this->info("Fee generation completed. Total invoices generated: {$generatedCount}");
        return 0;
    }
}
