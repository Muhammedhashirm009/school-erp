<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Teacher;
use App\Models\FeeInvoice;
use App\Models\FeePayment;
use App\Models\TeacherAttendance;
use App\Models\Expense;
use App\Models\FeeStructure;
use App\Models\Setting;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $startOfMonth = Carbon::now()->startOfMonth();
        $endOfMonth = Carbon::now()->endOfMonth();
        $today = Carbon::today();

        // 1. Collection total this month
        $collectionTotal = FeePayment::whereBetween('payment_date', [$startOfMonth, $endOfMonth])
            ->sum('amount');

        // 2. Count of pending dues (unpaid and partially paid invoices)
        $pendingDuesCount = FeeInvoice::whereIn('status', ['unpaid', 'partially_paid'])
            ->count();

        // 3. Today's teacher attendance summary
        $totalActiveTeachers = Teacher::where('status', 'active')->count();
        $todayAttendances = TeacherAttendance::whereDate('date', $today)->get();
        
        $attendanceSummary = [
            'present' => $todayAttendances->where('status', 'present')->count(),
            'absent' => $todayAttendances->where('status', 'absent')->count(),
            'half_day' => $todayAttendances->where('status', 'half_day')->count(),
            'paid_leave' => $todayAttendances->where('status', 'paid_leave')->count(),
            'unpaid_leave' => $todayAttendances->where('status', 'unpaid_leave')->count(),
            'unmarked' => max(0, $totalActiveTeachers - $todayAttendances->count()),
        ];

        // 4. This month's total expenses
        $monthlyExpenses = Expense::whereBetween('expense_date', [$startOfMonth, $endOfMonth])
            ->sum('amount');

        // 5. Billing audit anomalies
        $anomalies = $this->getBillingAnomalies();

        // Load audit warning setting and prepend if exists
        $auditWarning = Setting::where('key', 'fees_audit_warning')->value('value');
        if ($auditWarning) {
            array_unshift($anomalies, [
                'message' => $auditWarning,
                'url' => route('fees.index')
            ]);
        }

        return view('dashboard', compact(
            'collectionTotal',
            'pendingDuesCount',
            'attendanceSummary',
            'monthlyExpenses',
            'anomalies',
            'totalActiveTeachers'
        ));
    }

    private function getBillingAnomalies()
    {
        $anomalies = [];

        // Anomaly 1: Active students without any invoices for their current academic year & class
        $activeStudents = Student::where('status', 'active')->get();
        foreach ($activeStudents as $student) {
            $hasInvoice = FeeInvoice::where('student_id', $student->id)
                ->where('class', $student->class)
                ->where('academic_year', $student->academic_year)
                ->exists();
            if (!$hasInvoice) {
                // Only alert if there are fee structures defined for this class
                $hasStructure = FeeStructure::where('class', $student->class)
                    ->where('academic_year', $student->academic_year)
                    ->exists();
                if ($hasStructure) {
                    $anomalies[] = [
                        'message' => "Student {$student->name} ({$student->admission_number}) in {$student->class} has no fee invoices generated for academic year {$student->academic_year}.",
                        'url' => route('students.show', $student->id)
                    ];
                }
            }
        }

        // Anomaly 2: Invoices marked 'paid' but paid_amount < amount
        $underpaidPaidInvoices = FeeInvoice::where('status', 'paid')
            ->whereColumn('paid_amount', '<', 'amount')
            ->with('student')
            ->get();
        foreach ($underpaidPaidInvoices as $inv) {
            $anomalies[] = [
                'message' => "Invoice #{$inv->id} for {$inv->student->name} is marked as PAID, but only ₹{$inv->paid_amount} of ₹{$inv->amount} was received.",
                'url' => route('students.show', $inv->student_id)
            ];
        }

        // Anomaly 3: Invoices where paid_amount exceeds amount
        $overpaidInvoices = FeeInvoice::whereColumn('paid_amount', '>', 'amount')
            ->with('student')
            ->get();
        foreach ($overpaidInvoices as $inv) {
            $anomalies[] = [
                'message' => "Invoice #{$inv->id} for {$inv->student->name} has received ₹{$inv->paid_amount}, which exceeds the invoice amount of ₹{$inv->amount}.",
                'url' => route('students.show', $inv->student_id)
            ];
        }

        // Anomaly 4: Discrepancy between student class and fee structure amounts
        // i.e., student's total invoices for class/academic year != sum of fee structures for that class/academic year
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
                $anomalies[] = [
                    'message' => "Fee mismatch for {$student->name} ({$student->admission_number}): Invoiced amount is ₹{$actualTotal}, but fee structures for {$student->class} expect ₹{$expectedTotal}.",
                    'url' => route('students.show', $student->id)
                ];
            }
        }

        return $anomalies;
    }
}
