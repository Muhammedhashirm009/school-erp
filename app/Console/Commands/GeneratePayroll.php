<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Teacher;
use App\Models\TeacherAttendance;
use App\Models\PayrollRun;
use Carbon\Carbon;
use Illuminate\Support\Str;

class GeneratePayroll extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'payroll:generate {month} {year}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Tally attendance and generate draft payroll runs for active teachers';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $month = (int) $this->argument('month');
        $year = (int) $this->argument('year');

        if ($month < 1 || $month > 12) {
            $this->error('Month must be between 1 and 12.');
            return 1;
        }

        $daysInMonth = Carbon::create($year, $month)->daysInMonth;
        $activeTeachers = Teacher::where('status', 'active')->get();
        $generatedCount = 0;
        $skippedCount = 0;

        foreach ($activeTeachers as $teacher) {
            // Check if payroll run already exists for this teacher, month, and year
            $existingRun = PayrollRun::where('teacher_id', $teacher->id)
                ->where('month', $month)
                ->where('year', $year)
                ->first();

            // If it exists and is finalized or paid, skip it
            if ($existingRun && $existingRun->status !== 'draft') {
                $skippedCount++;
                $this->line("Skipped teacher: {$teacher->first_name} {$teacher->last_name} (ID: {$teacher->id}) - Payroll is already {$existingRun->status}");
                continue;
            }

            // Determine if teacher is daily wage or monthly salary
            // Treat designations containing "daily" or "wage" (case-insensitive) as daily wage
            $isDailyWage = Str::contains(strtolower($teacher->designation), ['daily', 'wage']);

            if ($isDailyWage) {
                // Daily wage teacher calculation:
                // Net Salary = Daily Rate * worked days (present + paid_leave = 1.0, half_day = 0.5)
                $presents = TeacherAttendance::where('teacher_id', $teacher->id)
                    ->whereYear('date', $year)
                    ->whereMonth('date', $month)
                    ->whereIn('status', ['present', 'paid_leave'])
                    ->count();

                $halfDays = TeacherAttendance::where('teacher_id', $teacher->id)
                    ->whereYear('date', $year)
                    ->whereMonth('date', $month)
                    ->where('status', 'half_day')
                    ->count();

                $workedDays = $presents + ($halfDays * 0.5);
                $baseSalary = $teacher->salary * $workedDays;
                $deductions = 0.00;
                $netSalary = $baseSalary;
            } else {
                // Monthly salary teacher calculation:
                // Base salary is the monthly salary. Deductions are made for unpaid leaves or absences.
                // Deductions = Daily Rate * absent/unpaid_leave days (absent/unpaid_leave = 1.0, half_day = 0.5)
                $absents = TeacherAttendance::where('teacher_id', $teacher->id)
                    ->whereYear('date', $year)
                    ->whereMonth('date', $month)
                    ->whereIn('status', ['absent', 'unpaid_leave'])
                    ->count();

                $halfDays = TeacherAttendance::where('teacher_id', $teacher->id)
                    ->whereYear('date', $year)
                    ->whereMonth('date', $month)
                    ->where('status', 'half_day')
                    ->count();

                $absentDays = $absents + ($halfDays * 0.5);
                $dailyRate = $teacher->salary / $daysInMonth;
                
                $baseSalary = $teacher->salary;
                $deductions = round($dailyRate * $absentDays, 2);
                $netSalary = max(0.00, $baseSalary - $deductions);
                $workedDays = $daysInMonth - $absentDays;
            }

            // Create or update the payroll run
            PayrollRun::updateOrCreate(
                [
                    'teacher_id' => $teacher->id,
                    'month' => $month,
                    'year' => $year,
                ],
                [
                    'base_salary' => $baseSalary,
                    'allowances' => 0.00,
                    'deductions' => $deductions,
                    'net_salary' => $netSalary,
                    'status' => 'draft',
                ]
            );

            $typeLabel = $isDailyWage ? 'Daily wage' : 'Monthly';
            $this->line("Generated payroll for {$teacher->first_name} {$teacher->last_name} ({$typeLabel}, Net: {$netSalary})");
            $generatedCount++;
        }

        $this->info("Payroll generation completed. Generated/Updated: {$generatedCount}, Skipped (non-draft): {$skippedCount}");
        return 0;
    }
}
