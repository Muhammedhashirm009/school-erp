<?php

namespace App\Http\Controllers;

use App\Models\FeeStructure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class FeeStructureController extends Controller
{
    public function index()
    {
        if (Gate::denies('manage-fee-structures')) {
            abort(403, 'Unauthorized action. Only administrators can manage fee structures.');
        }

        $structures = FeeStructure::orderBy('class')
            ->orderBy('academic_year', 'desc')
            ->orderBy('fee_type')
            ->get();

        // Group structures by class for clean presentation
        $groupedStructures = $structures->groupBy('class');

        return view('fees.structures.index', compact('groupedStructures'));
    }

    public function store(Request $request)
    {
        if (Gate::denies('manage-fee-structures')) {
            abort(403, 'Unauthorized action. Only administrators can manage fee structures.');
        }

        $validated = $request->validate([
            'class' => 'required|string|in:LKG,UKG',
            'academic_year' => 'required|string|max:20|regex:/^\d{4}-\d{4}$/',
            'fee_type' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0',
            'due_date' => 'required|date',
            'frequency' => 'required|string|in:one_time,monthly,quarterly',
        ], [
            'academic_year.regex' => 'The academic year must be in YYYY-YYYY format (e.g. 2026-2027).'
        ]);

        FeeStructure::create($validated);

        return redirect()->route('fee-structures.index')
            ->with('success', 'Fee structure created successfully.');
    }

    public function edit(FeeStructure $feeStructure)
    {
        if (Gate::denies('manage-fee-structures')) {
            abort(403, 'Unauthorized action. Only administrators can manage fee structures.');
        }

        return view('fees.structures.edit', compact('feeStructure'));
    }

    public function update(Request $request, FeeStructure $feeStructure)
    {
        if (Gate::denies('manage-fee-structures')) {
            abort(403, 'Unauthorized action. Only administrators can manage fee structures.');
        }

        $validated = $request->validate([
            'class' => 'required|string|in:LKG,UKG',
            'academic_year' => 'required|string|max:20|regex:/^\d{4}-\d{4}$/',
            'fee_type' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0',
            'due_date' => 'required|date',
            'frequency' => 'required|string|in:one_time,monthly,quarterly',
        ], [
            'academic_year.regex' => 'The academic year must be in YYYY-YYYY format (e.g. 2026-2027).'
        ]);

        $feeStructure->update($validated);

        return redirect()->route('fee-structures.index')
            ->with('success', 'Fee structure updated successfully.');
    }

    public function destroy(FeeStructure $feeStructure)
    {
        if (Gate::denies('manage-fee-structures')) {
            abort(403, 'Unauthorized action. Only administrators can manage fee structures.');
        }

        // Check if there are already invoices associated with this fee structure
        if ($feeStructure->feeInvoices()->exists()) {
            return back()->with('error', 'Cannot delete this fee structure because there are already invoices generated under it. You can cancel those invoices first if needed.');
        }

        $feeStructure->delete();

        return redirect()->route('fee-structures.index')
            ->with('success', 'Fee structure deleted successfully.');
    }
}
