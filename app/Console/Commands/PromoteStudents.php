<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Student;
use App\Models\StudentStatusHistory;
use App\Models\FeeInvoice;
use Carbon\Carbon;

class PromoteStudents extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'students:promote 
                            {--student-ids= : Comma-separated list of student IDs to promote} 
                            {--from-class= : Class to promote from (if bulk promoting class)}
                            {--to-class= : Target class (e.g. UKG, Class 1, Graduated)} 
                            {--academic-year= : New academic year} 
                            {--status=active : Target status (active, graduated)}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Bulk promote students, log history, and cancel unpaid future-dated invoices';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $studentIdsInput = $this->option('student-ids');
        $fromClass = $this->option('from-class');
        $toClass = $this->option('to-class');
        $academicYear = $this->option('academic-year');
        $status = $this->option('status');

        if (!$toClass || !$academicYear) {
            $this->error('Target class (--to-class) and academic year (--academic-year) are required.');
            return 1;
        }

        // Determine which students to promote
        $studentsQuery = Student::query();

        if ($studentIdsInput) {
            $ids = explode(',', $studentIdsInput);
            $studentsQuery->whereIn('id', $ids);
        } elseif ($fromClass) {
            $studentsQuery->where('class', $fromClass)->where('status', 'active');
        } else {
            $this->error('Either --student-ids or --from-class must be specified.');
            return 1;
        }

        $students = $studentsQuery->get();

        if ($students->isEmpty()) {
            $this->warning('No students found matching the promotion criteria.');
            return 0;
        }

        $promotedCount = 0;

        foreach ($students as $student) {
            $statusBefore = $student->status;

            // 1. Promote student
            $student->update([
                'class' => $toClass,
                'academic_year' => $academicYear,
                'status' => $status,
            ]);

            // 2. Log history
            StudentStatusHistory::create([
                'student_id' => $student->id,
                'status_before' => $statusBefore,
                'status_after' => $status,
                'change_date' => Carbon::today(),
                'reason' => "Promoted to {$toClass} for academic year {$academicYear}",
            ]);

            // 3. Cancel unpaid future-dated invoices
            $cancelledCount = FeeInvoice::where('student_id', $student->id)
                ->whereIn('status', ['unpaid', 'partially_paid'])
                ->where('due_date', '>', Carbon::today())
                ->update([
                    'status' => 'cancelled',
                    'cancelled_at' => Carbon::now(),
                ]);

            $promotedCount++;
            $this->line("Promoted student: {$student->name} (ID: {$student->id}) to {$toClass}. Cancelled {$cancelledCount} future-dated invoice(s).");
        }

        $this->info("Successfully processed promotions for {$promotedCount} student(s).");
        return 0;
    }
}
