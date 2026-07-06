<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Student;
use App\Models\FeeStructure;
use App\Models\FeeInvoice;
use App\Models\Setting;
use Illuminate\Support\Facades\File;
use Carbon\Carbon;

class AuditFees extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'fees:audit';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Perform billing validation, log anomalies to fees-audit.log, and update dashboard warning setting';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $logPath = storage_path('logs/fees-audit.log');
        $timestamp = Carbon::now()->toDateTimeString();
        $this->logMessage($logPath, "--- Audit Started at {$timestamp} ---");

        $anomalies = [];

        // Rule 1: Active students without any invoices for their current academic year & class
        $activeStudents = Student::where('status', 'active')->get();
        foreach ($activeStudents as $student) {
            $hasInvoice = FeeInvoice::where('student_id', $student->id)
                ->where('class', $student->class)
                ->where('academic_year', $student->academic_year)
                ->exists();

            if (!$hasInvoice) {
                $hasStructure = FeeStructure::where('class', $student->class)
                    ->where('academic_year', $student->academic_year)
                    ->exists();

                if ($hasStructure) {
                    $anomalies[] = "Student {$student->name} ({$student->admission_number}) in {$student->class} has no fee invoices generated for academic year {$student->academic_year}.";
                }
            }
        }

        // Rule 2: Invoices marked 'paid' but paid_amount < amount
        $underpaidInvoices = FeeInvoice::where('status', 'paid')
            ->whereColumn('paid_amount', '<', 'amount')
            ->with('student')
            ->get();
        foreach ($underpaidInvoices as $inv) {
            $studentName = $inv->student ? $inv->student->name : 'Unknown';
            $anomalies[] = "Invoice #{$inv->id} for {$studentName} is marked as PAID, but only {$inv->paid_amount} of {$inv->amount} was received.";
        }

        // Rule 3: Invoices where paid_amount exceeds amount
        $overpaidInvoices = FeeInvoice::whereColumn('paid_amount', '>', 'amount')
            ->with('student')
            ->get();
        foreach ($overpaidInvoices as $inv) {
            $studentName = $inv->student ? $inv->student->name : 'Unknown';
            $anomalies[] = "Invoice #{$inv->id} for {$studentName} has received {$inv->paid_amount}, which exceeds the invoice amount of {$inv->amount}.";
        }

        // Rule 4: Discrepancy between student class and fee structure amounts
        foreach ($activeStudents as $student) {
            $expectedTotal = FeeStructure::where('class', $student->class)
                ->where('academic_year', $student->academic_year)
                ->sum('amount');
                
            $actualTotal = FeeInvoice::where('student_id', $student->id)
                ->where('class', $student->class)
                ->where('academic_year', $student->academic_year)
                ->where('status', '!=', 'cancelled')
                ->sum('amount');

            if ($expectedTotal > 0 && $expectedTotal != $actualTotal) {
                $anomalies[] = "Fee mismatch for {$student->name} ({$student->admission_number}): Invoiced amount is {$actualTotal}, but fee structures for {$student->class} expect {$expectedTotal}.";
            }
        }

        // Rule 5: Overdue unpaid invoices
        $overdueInvoices = FeeInvoice::whereIn('status', ['unpaid', 'partially_paid'])
            ->where('due_date', '<', Carbon::today())
            ->with('student')
            ->get();
        foreach ($overdueInvoices as $inv) {
            $studentName = $inv->student ? $inv->student->name : 'Unknown';
            $anomalies[] = "Invoice #{$inv->id} for {$studentName} is OVERDUE (Due: {$inv->due_date->format('Y-m-d')}, Amount: {$inv->amount}, Paid: {$inv->paid_amount}).";
        }

        // Rule 6: Inactive students (left/graduated) with outstanding balances
        $inactiveWithBalances = FeeInvoice::whereIn('status', ['unpaid', 'partially_paid'])
            ->whereHas('student', function ($query) {
                $query->whereIn('status', ['left', 'graduated']);
            })
            ->with('student')
            ->get();
        foreach ($inactiveWithBalances as $inv) {
            $studentName = $inv->student ? $inv->student->name : 'Unknown';
            $studentStatus = $inv->student ? $inv->student->status : 'inactive';
            $anomalies[] = "Inactive student ({$studentStatus}) {$studentName} ({$inv->student->admission_number}) has outstanding balance of " . ($inv->amount - $inv->paid_amount) . " on invoice #{$inv->id}.";
        }

        // 2. Write anomalies to log
        if (count($anomalies) > 0) {
            foreach ($anomalies as $anomaly) {
                $this->logMessage($logPath, "WARNING: " . $anomaly);
            }
            $this->logMessage($logPath, "INFO: Audit completed. " . count($anomalies) . " issue(s) detected.");
            $this->warn(count($anomalies) . " anomalies detected. Written to storage/logs/fees-audit.log.");

            // 3. Update dashboard warning setting
            $warningMessage = "Billing audit warning: " . count($anomalies) . " anomaly/anomalies detected. Please review logs/fees-audit.log.";
            Setting::updateOrCreate(
                ['key' => 'fees_audit_warning'],
                ['value' => $warningMessage]
            );
        } else {
            $this->logMessage($logPath, "INFO: Audit completed. 0 anomalies detected.");
            $this->info("Audit completed. 0 anomalies detected.");

            // Clear dashboard warning setting
            Setting::where('key', 'fees_audit_warning')->delete();
        }

        return 0;
    }

    private function logMessage($logPath, $message)
    {
        File::append($logPath, $message . PHP_EOL);
    }
}
