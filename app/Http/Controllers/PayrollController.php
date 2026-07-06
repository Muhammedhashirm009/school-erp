<?php

namespace App\Http\Controllers;

use App\Models\Teacher;
use App\Models\PayrollRun;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Gate;
use Carbon\Carbon;

class PayrollController extends Controller
{
    public function index(Request $request)
    {
        $month = (int) $request->input('month', Carbon::now()->month);
        $year = (int) $request->input('year', Carbon::now()->year);

        $payrollRuns = PayrollRun::where('month', $month)
            ->where('year', $year)
            ->with('teacher')
            ->get();

        return view('payroll.index', compact('payrollRuns', 'month', 'year'));
    }

    public function generate(Request $request)
    {
        $request->validate([
            'month' => 'required|integer|between:1,12',
            'year' => 'required|integer|min:2020|max:2050',
        ]);

        $month = $request->input('month');
        $year = $request->input('year');

        // Call the artisan command under the hood
        Artisan::call('payroll:generate', [
            'month' => $month,
            'year' => $year
        ]);

        $output = Artisan::output();

        return redirect()->route('payroll.index', ['month' => $month, 'year' => $year])
            ->with('success', trim($output) ?: 'Payroll run generated.');
    }

    public function edit(PayrollRun $payrollRun)
    {
        // Staff can edit draft payrolls. Finalized/paid require admin role.
        if (Gate::denies('modify-payroll', $payrollRun)) {
            abort(403, 'Unauthorized action. Finalized/paid payrolls can only be modified by admins.');
        }

        return view('payroll.edit', compact('payrollRun'));
    }

    public function update(Request $request, PayrollRun $payrollRun)
    {
        if (Gate::denies('modify-payroll', $payrollRun)) {
            abort(403, 'Unauthorized action. Finalized/paid payrolls can only be modified by admins.');
        }

        $validated = $request->validate([
            'base_salary' => 'required|numeric|min:0',
            'allowances' => 'required|numeric|min:0',
            'deductions' => 'required|numeric|min:0',
        ]);

        $netSalary = $validated['base_salary'] + $validated['allowances'] - $validated['deductions'];

        $payrollRun->update([
            'base_salary' => $validated['base_salary'],
            'allowances' => $validated['allowances'],
            'deductions' => $validated['deductions'],
            'net_salary' => $netSalary,
        ]);

        return redirect()->route('payroll.index', ['month' => $payrollRun->month, 'year' => $payrollRun->year])
            ->with('success', 'Payroll record updated.');
    }

    public function finalize(PayrollRun $payrollRun)
    {
        if ($payrollRun->status !== 'draft') {
            return back()->with('error', 'Only draft payroll runs can be finalized.');
        }

        $payrollRun->update(['status' => 'finalized']);

        return redirect()->route('payroll.index', ['month' => $payrollRun->month, 'year' => $payrollRun->year])
            ->with('success', 'Payroll run finalized.');
    }

    public function pay(PayrollRun $payrollRun)
    {
        if ($payrollRun->status !== 'finalized') {
            return back()->with('error', 'Only finalized payroll runs can be paid.');
        }

        // Paying finalized runs is restricted to admin
        if (Gate::denies('modify-payroll', $payrollRun)) {
            abort(403, 'Unauthorized action. Only admins can pay finalized payroll runs.');
        }

        $payrollRun->update([
            'status' => 'paid',
            'paid_at' => Carbon::now(),
        ]);

        return redirect()->route('payroll.index', ['month' => $payrollRun->month, 'year' => $payrollRun->year])
            ->with('success', 'Payroll record marked as paid.');
    }
}
