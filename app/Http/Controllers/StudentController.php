<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\FeeStructure;
use App\Models\FeeInvoice;
use App\Models\StudentStatusHistory;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;

class StudentController extends Controller
{
    public function index(Request $request)
    {
        $query = Student::query();

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('admission_number', 'like', "%{$search}%");
            });
        }

        if ($request->filled('class')) {
            $query->where('class', $request->input('class'));
        }

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        } else {
            // By default show active students (but allow viewing left/graduated)
            $query->where('status', 'active');
        }

        $students = $query->paginate(10)->withQueryString();
        $classes = Student::select('class')->distinct()->pluck('class');

        return view('students.index', compact('students', 'classes'));
    }

    public function create()
    {
        $lastStudent = Student::orderBy('id', 'desc')->first();
        $nextNum = 1;

        if ($lastStudent && preg_match('/ADM(\d+)/i', $lastStudent->admission_number, $matches)) {
            $nextNum = (int)$matches[1] + 1;
        } else {
            $nextNum = Student::count() + 1;
        }

        $nextAdmissionNumber = 'ADM' . str_pad($nextNum, 3, '0', STR_PAD_LEFT);

        return view('students.create', compact('nextAdmissionNumber'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'admission_number' => 'required|string|max:50|unique:students,admission_number',
            'class' => 'required|string|max:50',
            'academic_year' => 'required|string|max:20',
            'joining_date' => 'required|date',
            'parent_name' => 'nullable|string|max:255',
            'parent_phone' => 'nullable|string|max:20',
            'auto_generate_invoices' => 'nullable|boolean',
        ]);

        $autoGenerate = $request->has('auto_generate_invoices');
        unset($validated['auto_generate_invoices']);

        $student = Student::create($validated);

        // Record status history
        StudentStatusHistory::create([
            'student_id' => $student->id,
            'status_before' => 'none',
            'status_after' => 'active',
            'change_date' => Carbon::today(),
            'reason' => 'New admission',
        ]);

        // Auto-generate invoices if checked
        if ($autoGenerate) {
            $structures = FeeStructure::where('class', $student->class)
                ->where('academic_year', $student->academic_year)
                ->get();

            foreach ($structures as $struct) {
                FeeInvoice::create([
                    'student_id' => $student->id,
                    'fee_structure_id' => $struct->id,
                    'class' => $student->class,
                    'academic_year' => $student->academic_year,
                    'fee_type' => $struct->fee_type,
                    'amount' => $struct->amount,
                    'paid_amount' => 0.00,
                    'due_date' => $struct->due_date,
                    'status' => 'unpaid',
                ]);
            }
        }

        return redirect()->route('students.index')->with('success', 'Student added successfully.');
    }

    public function show(Student $student)
    {
        // Detailed ledger: all invoices + payments
        $invoices = FeeInvoice::where('student_id', $student->id)
            ->with('payments')
            ->orderBy('due_date', 'asc')
            ->get();

        return view('students.show', compact('student', 'invoices'));
    }

    public function edit(Student $student)
    {
        return view('students.edit', compact('student'));
    }

    public function update(Request $request, Student $student)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'admission_number' => "required|string|max:50|unique:students,admission_number,{$student->id}",
            'class' => 'required|string|max:50',
            'academic_year' => 'required|string|max:20',
            'joining_date' => 'required|date',
            'parent_name' => 'nullable|string|max:255',
            'parent_phone' => 'nullable|string|max:20',
        ]);

        $student->update($validated);

        return redirect()->route('students.show', $student->id)->with('success', 'Student details updated.');
    }

    public function destroy(Student $student)
    {
        if (Gate::denies('delete-record')) {
            abort(403, 'Unauthorized action.');
        }

        $student->delete();
        return redirect()->route('students.index')->with('success', 'Student record deleted.');
    }

    // Mark as Left UI Flow: Show the confirmation form + future-dated unpaid invoices
    public function showMarkAsLeftForm(Student $student)
    {
        if ($student->status !== 'active') {
            return redirect()->route('students.show', $student->id)->with('error', 'Student is already marked as ' . $student->status);
        }

        // Find future-dated unpaid or partially paid invoices
        $futureInvoices = FeeInvoice::where('student_id', $student->id)
            ->whereIn('status', ['unpaid', 'partially_paid'])
            ->where('due_date', '>', Carbon::today())
            ->get();

        return view('students.mark-left', compact('student', 'futureInvoices'));
    }

    // Perform Mark as Left action
    public function markAsLeft(Request $request, Student $student)
    {
        if ($student->status !== 'active') {
            return redirect()->route('students.show', $student->id)->with('error', 'Student is already marked as ' . $student->status);
        }

        $request->validate([
            'left_reason' => 'required|string|max:255',
            'cancel_invoices' => 'nullable|array',
            'cancel_invoices.*' => 'exists:fee_invoices,id',
        ]);

        $statusBefore = $student->status;

        // Update student status
        $student->update([
            'status' => 'left',
            'left_at' => Carbon::now(),
            'left_reason' => $request->input('left_reason'),
        ]);

        // Record status history
        StudentStatusHistory::create([
            'student_id' => $student->id,
            'status_before' => $statusBefore,
            'status_after' => 'left',
            'change_date' => Carbon::today(),
            'reason' => $request->input('left_reason'),
        ]);

        // Cancel selected invoices
        if ($request->has('cancel_invoices')) {
            $invoiceIds = $request->input('cancel_invoices');
            FeeInvoice::whereIn('id', $invoiceIds)
                ->where('student_id', $student->id)
                ->update([
                    'status' => 'cancelled',
                    'cancelled_at' => Carbon::now(),
                ]);
        }

        return redirect()->route('students.show', $student->id)->with('success', 'Student marked as left and selected future invoices cancelled.');
    }
}
