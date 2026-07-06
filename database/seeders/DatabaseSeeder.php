<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\FeeStructure;
use App\Models\FeeInvoice;
use App\Models\FeePayment;
use App\Models\TeacherAttendance;
use App\Models\Expense;
use App\Models\PayrollRun;
use App\Models\StudentStatusHistory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Users
        $admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        $staff = User::create([
            'name' => 'Staff User',
            'email' => 'staff@example.com',
            'password' => Hash::make('password'),
            'role' => 'staff',
        ]);

        // 2. Students
        $studentsData = [
            ['name' => 'Alice Jones', 'admission_number' => 'ADM001', 'class' => 'LKG', 'status' => 'active', 'academic_year' => '2026-2027', 'joining_date' => '2026-06-01', 'parent_name' => 'Michael Jones', 'parent_phone' => '1234567890'],
            ['name' => 'Bob Smith', 'admission_number' => 'ADM002', 'class' => 'LKG', 'status' => 'active', 'academic_year' => '2026-2027', 'joining_date' => '2026-06-01', 'parent_name' => 'Robert Smith', 'parent_phone' => '2345678901'],
            ['name' => 'Charlie Brown', 'admission_number' => 'ADM003', 'class' => 'LKG', 'status' => 'active', 'academic_year' => '2026-2027', 'joining_date' => '2026-06-02', 'parent_name' => 'Arthur Brown', 'parent_phone' => '3456789012'],
            ['name' => 'David Miller', 'admission_number' => 'ADM004', 'class' => 'LKG', 'status' => 'active', 'academic_year' => '2026-2027', 'joining_date' => '2026-06-03', 'parent_name' => 'Richard Miller', 'parent_phone' => '4567890123'],
            ['name' => 'Eva Davis', 'admission_number' => 'ADM005', 'class' => 'UKG', 'status' => 'active', 'academic_year' => '2026-2027', 'joining_date' => '2026-06-01', 'parent_name' => 'Thomas Davis', 'parent_phone' => '5678901234'],
            ['name' => 'Frank Wilson', 'admission_number' => 'ADM006', 'class' => 'UKG', 'status' => 'active', 'academic_year' => '2026-2027', 'joining_date' => '2026-06-01', 'parent_name' => 'Joseph Wilson', 'parent_phone' => '6789012345'],
            ['name' => 'Grace Taylor', 'admission_number' => 'ADM007', 'class' => 'UKG', 'status' => 'active', 'academic_year' => '2026-2027', 'joining_date' => '2026-06-05', 'parent_name' => 'Charles Taylor', 'parent_phone' => '7890123456'],
            ['name' => 'Henry Anderson', 'admission_number' => 'ADM008', 'class' => 'UKG', 'status' => 'active', 'academic_year' => '2026-2027', 'joining_date' => '2026-06-05', 'parent_name' => 'Paul Anderson', 'parent_phone' => '8901234567'],
            ['name' => 'Ivy Thomas', 'admission_number' => 'ADM009', 'class' => 'LKG', 'status' => 'left', 'academic_year' => '2026-2027', 'joining_date' => '2026-06-01', 'parent_name' => 'Mark Thomas', 'parent_phone' => '9012345678', 'left_at' => Carbon::now()->subDays(2), 'left_reason' => 'Relocated to another city'],
            ['name' => 'Jack Martin', 'admission_number' => 'ADM010', 'class' => 'UKG', 'status' => 'graduated', 'academic_year' => '2025-2026', 'joining_date' => '2025-06-01', 'parent_name' => 'Donald Martin', 'parent_phone' => '0123456789'],
        ];

        $students = [];
        foreach ($studentsData as $data) {
            $student = Student::create($data);
            $students[$student->admission_number] = $student;

            // Seed status history for left or graduated students
            if ($student->status !== 'active') {
                StudentStatusHistory::create([
                    'student_id' => $student->id,
                    'status_before' => 'active',
                    'status_after' => $student->status,
                    'change_date' => $student->left_at ?? Carbon::now(),
                    'reason' => $student->left_reason ?? 'Completed school'
                ]);
            }
        }

        // 3. Teachers
        $teachersData = [
            ['first_name' => 'John', 'last_name' => 'Doe', 'email' => 'john@example.com', 'phone' => '9876543210', 'joining_date' => '2025-01-10', 'status' => 'active', 'salary' => 3000.00, 'designation' => 'Class Teacher'],
            ['first_name' => 'Jane', 'last_name' => 'Smith', 'email' => 'jane@example.com', 'phone' => '8765432109', 'joining_date' => '2024-05-15', 'status' => 'active', 'salary' => 5000.00, 'designation' => 'Principal'],
            ['first_name' => 'Bob', 'last_name' => 'Johnson', 'email' => 'bob@example.com', 'phone' => '7654321098', 'joining_date' => '2025-08-01', 'status' => 'inactive', 'salary' => 2000.00, 'designation' => 'Music Teacher'],
        ];

        $teachers = [];
        foreach ($teachersData as $data) {
            $teachers[] = Teacher::create($data);
        }

        // 4. Fee Structures
        $structures = [
            FeeStructure::create(['class' => 'LKG', 'academic_year' => '2026-2027', 'fee_type' => 'Tuition', 'amount' => 1500.00, 'due_date' => '2026-08-31']),
            FeeStructure::create(['class' => 'LKG', 'academic_year' => '2026-2027', 'fee_type' => 'Transport', 'amount' => 300.00, 'due_date' => '2026-08-31']),
            FeeStructure::create(['class' => 'UKG', 'academic_year' => '2026-2027', 'fee_type' => 'Tuition', 'amount' => 1800.00, 'due_date' => '2026-08-31']),
            FeeStructure::create(['class' => 'UKG', 'academic_year' => '2026-2027', 'fee_type' => 'Transport', 'amount' => 400.00, 'due_date' => '2026-08-31']),
        ];

        // 5. Fee Invoices and Payments
        // Alice (LKG): Tuition (₹1500.00) - Paid
        $inv1 = FeeInvoice::create([
            'student_id' => $students['ADM001']->id,
            'fee_structure_id' => $structures[0]->id,
            'class' => 'LKG',
            'academic_year' => '2026-2027',
            'fee_type' => 'Tuition',
            'amount' => 1500.00,
            'paid_amount' => 1500.00,
            'due_date' => '2026-08-31',
            'status' => 'paid'
        ]);
        FeePayment::create([
            'fee_invoice_id' => $inv1->id,
            'amount' => 1500.00,
            'payment_date' => '2026-07-01',
            'payment_method' => 'cash',
            'reference_number' => 'REF001'
        ]);

        // Bob (LKG): Tuition (₹1500.00) - Partially Paid
        $inv2 = FeeInvoice::create([
            'student_id' => $students['ADM002']->id,
            'fee_structure_id' => $structures[0]->id,
            'class' => 'LKG',
            'academic_year' => '2026-2027',
            'fee_type' => 'Tuition',
            'amount' => 1500.00,
            'paid_amount' => 500.00,
            'due_date' => '2026-08-31',
            'status' => 'partially_paid'
        ]);
        FeePayment::create([
            'fee_invoice_id' => $inv2->id,
            'amount' => 500.00,
            'payment_date' => '2026-07-02',
            'payment_method' => 'card',
            'reference_number' => 'REF002'
        ]);

        // Charlie (LKG): Tuition (₹1500.00) - Unpaid
        FeeInvoice::create([
            'student_id' => $students['ADM003']->id,
            'fee_structure_id' => $structures[0]->id,
            'class' => 'LKG',
            'academic_year' => '2026-2027',
            'fee_type' => 'Tuition',
            'amount' => 1500.00,
            'paid_amount' => 0.00,
            'due_date' => '2026-08-31',
            'status' => 'unpaid'
        ]);

        // David (LKG): Tuition (₹1500.00) - Cancelled
        FeeInvoice::create([
            'student_id' => $students['ADM004']->id,
            'fee_structure_id' => $structures[0]->id,
            'class' => 'LKG',
            'academic_year' => '2026-2027',
            'fee_type' => 'Tuition',
            'amount' => 1500.00,
            'paid_amount' => 0.00,
            'due_date' => '2026-08-31',
            'status' => 'cancelled',
            'cancelled_at' => Carbon::now()->subDays(1)
        ]);

        // Eva (UKG): Tuition (₹1800.00) - Paid
        $inv5 = FeeInvoice::create([
            'student_id' => $students['ADM005']->id,
            'fee_structure_id' => $structures[2]->id,
            'class' => 'UKG',
            'academic_year' => '2026-2027',
            'fee_type' => 'Tuition',
            'amount' => 1800.00,
            'paid_amount' => 1800.00,
            'due_date' => '2026-08-31',
            'status' => 'paid'
        ]);
        FeePayment::create([
            'fee_invoice_id' => $inv5->id,
            'amount' => 1800.00,
            'payment_date' => '2026-07-03',
            'payment_method' => 'bank_transfer',
            'reference_number' => 'TXN998877'
        ]);

        // Frank (UKG): Tuition (₹1800.00) - Unpaid
        FeeInvoice::create([
            'student_id' => $students['ADM006']->id,
            'fee_structure_id' => $structures[2]->id,
            'class' => 'UKG',
            'academic_year' => '2026-2027',
            'fee_type' => 'Tuition',
            'amount' => 1800.00,
            'paid_amount' => 0.00,
            'due_date' => '2026-08-31',
            'status' => 'unpaid'
        ]);

        // 6. Teacher Attendance
        $today = Carbon::today();
        $yesterday = Carbon::yesterday();

        TeacherAttendance::create(['teacher_id' => $teachers[0]->id, 'date' => $today, 'status' => 'present', 'remarks' => 'On time']);
        TeacherAttendance::create(['teacher_id' => $teachers[1]->id, 'date' => $today, 'status' => 'present', 'remarks' => 'On time']);

        TeacherAttendance::create(['teacher_id' => $teachers[0]->id, 'date' => $yesterday, 'status' => 'half_day', 'remarks' => 'Left early for doctor appointment']);
        TeacherAttendance::create(['teacher_id' => $teachers[1]->id, 'date' => $yesterday, 'status' => 'paid_leave', 'remarks' => 'Family function']);

        // 7. Expenses
        Expense::create(['title' => 'Paper, Pens & Notebooks', 'category' => 'stationery', 'amount' => 150.00, 'expense_date' => '2026-07-01', 'description' => 'Office stationary items']);
        Expense::create(['title' => 'School Building Rent', 'category' => 'rent', 'amount' => 1200.00, 'expense_date' => '2026-07-02', 'description' => 'Rent for July']);
        Expense::create(['title' => 'Electricity Bill', 'category' => 'utilities', 'amount' => 350.00, 'expense_date' => '2026-07-05', 'description' => 'Power utility bill']);

        // 8. Payroll Runs
        // June 2026 (Paid)
        PayrollRun::create([
            'teacher_id' => $teachers[0]->id,
            'month' => 6,
            'year' => 2026,
            'base_salary' => 3000.00,
            'allowances' => 200.00,
            'deductions' => 50.00,
            'net_salary' => 3150.00,
            'status' => 'paid',
            'paid_at' => Carbon::parse('2026-07-01 10:00:00')
        ]);
        PayrollRun::create([
            'teacher_id' => $teachers[1]->id,
            'month' => 6,
            'year' => 2026,
            'base_salary' => 5000.00,
            'allowances' => 500.00,
            'deductions' => 100.00,
            'net_salary' => 5400.00,
            'status' => 'paid',
            'paid_at' => Carbon::parse('2026-07-01 10:00:00')
        ]);

        // July 2026 (Draft)
        PayrollRun::create([
            'teacher_id' => $teachers[0]->id,
            'month' => 7,
            'year' => 2026,
            'base_salary' => 3000.00,
            'allowances' => 0.00,
            'deductions' => 0.00,
            'net_salary' => 3000.00,
            'status' => 'draft'
        ]);
        PayrollRun::create([
            'teacher_id' => $teachers[1]->id,
            'month' => 7,
            'year' => 2026,
            'base_salary' => 5000.00,
            'allowances' => 0.00,
            'deductions' => 0.00,
            'net_salary' => 5000.00,
            'status' => 'draft'
        ]);
    }
}
