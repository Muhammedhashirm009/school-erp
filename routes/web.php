<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\FeeController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\PayrollController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\PromotionController;
use App\Http\Controllers\AlumniController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\FeeStructureController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware(['auth', 'verified'])->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Profile (default Laravel Breeze)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Students
    Route::get('/students/{student}/mark-left', [StudentController::class, 'showMarkAsLeftForm'])->name('students.mark-left.form');
    Route::post('/students/{student}/mark-left', [StudentController::class, 'markAsLeft'])->name('students.mark-left');
    Route::resource('students', StudentController::class);

    // Fees
    Route::get('/fees', [FeeController::class, 'index'])->name('fees.index');
    Route::post('/fees/generate-due', [FeeController::class, 'generateDue'])->name('fees.generate-due');
    Route::get('/fees/{invoice}/collect', [FeeController::class, 'collect'])->name('fees.collect');
    Route::post('/fees/{invoice}/payment', [FeeController::class, 'storePayment'])->name('fees.payment.store');
    Route::delete('/fees/payments/{payment}', [FeeController::class, 'destroyPayment'])->name('fees.payment.destroy');
    Route::post('/fees/{invoice}/cancel', [FeeController::class, 'cancel'])->name('fees.cancel');

    // Fee Structures
    Route::resource('fee-structures', FeeStructureController::class)->except(['show', 'create']);

    // Teachers
    Route::resource('teachers', TeacherController::class);

    // Attendance
    Route::get('/attendance', [AttendanceController::class, 'index'])->name('attendance.index');
    Route::post('/attendance', [AttendanceController::class, 'store'])->name('attendance.store');

    // Payroll
    Route::get('/payroll', [PayrollController::class, 'index'])->name('payroll.index');
    Route::post('/payroll/generate', [PayrollController::class, 'generate'])->name('payroll.generate');
    Route::get('/payroll/{payrollRun}/edit', [PayrollController::class, 'edit'])->name('payroll.edit');
    Route::put('/payroll/{payrollRun}', [PayrollController::class, 'update'])->name('payroll.update');
    Route::post('/payroll/{payrollRun}/finalize', [PayrollController::class, 'finalize'])->name('payroll.finalize');
    Route::post('/payroll/{payrollRun}/pay', [PayrollController::class, 'pay'])->name('payroll.pay');

    // Expenses
    Route::get('/expenses/{expense}/receipt', [ExpenseController::class, 'downloadReceipt'])->name('expenses.receipt');
    Route::resource('expenses', ExpenseController::class);

    // Student Promotion
    Route::get('/promotion', [PromotionController::class, 'index'])->name('promotion.index');
    Route::post('/promotion', [PromotionController::class, 'promote'])->name('promotion.promote');

    // Alumni / Left Students
    Route::get('/alumni', [AlumniController::class, 'index'])->name('alumni.index');

    // Reports
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/export', [ReportController::class, 'exportPdf'])->name('reports.export');
});

require __DIR__.'/auth.php';
