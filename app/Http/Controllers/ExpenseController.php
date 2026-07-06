<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class ExpenseController extends Controller
{
    public function index(Request $request)
    {
        $selectedMonth = (int)$request->input('month', Carbon::now()->month);
        $selectedYear = (int)$request->input('year', Carbon::now()->year);
        $search = $request->input('search');

        $query = Expense::whereMonth('expense_date', $selectedMonth)
            ->whereYear('expense_date', $selectedYear);

        if ($request->filled('search')) {
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('category', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $expenses = $query->orderBy('expense_date', 'desc')->paginate(10)->withQueryString();

        // 1. Category-wise summary for the selected month/year
        $categorySummary = Expense::select('category', \Illuminate\Support\Facades\DB::raw('SUM(amount) as total'))
            ->whereMonth('expense_date', $selectedMonth)
            ->whereYear('expense_date', $selectedYear)
            ->groupBy('category')
            ->get();

        // 2. Monthly summary for the selected year
        $monthlySummary = Expense::select(
                \Illuminate\Support\Facades\DB::raw("strftime('%m', expense_date) as month"), 
                \Illuminate\Support\Facades\DB::raw('SUM(amount) as total')
            )
            ->whereYear('expense_date', $selectedYear)
            ->groupBy('month')
            ->orderBy('month')
            ->get()
            ->map(function ($item) {
                $monthName = Carbon::create()->month((int)$item->month)->format('F');
                return [
                    'month_name' => $monthName,
                    'total' => $item->total
                ];
            });

        $currentYear = Carbon::now()->year;
        $years = range($currentYear - 3, $currentYear + 2);
        
        $months = [];
        for ($m = 1; $m <= 12; $m++) {
            $months[$m] = Carbon::create()->month($m)->format('F');
        }

        return view('expenses.index', compact(
            'expenses', 
            'categorySummary', 
            'monthlySummary',
            'selectedMonth',
            'selectedYear',
            'search',
            'months',
            'years'
        ));
    }

    public function create()
    {
        return view('expenses.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|string|max:100',
            'amount' => 'required|numeric|min:0.01',
            'expense_date' => 'required|date',
            'description' => 'nullable|string',
            'receipt' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
        ]);

        $receiptPath = null;
        if ($request->hasFile('receipt')) {
            // Store receipt inside storage/app/receipts
            $receiptPath = $request->file('receipt')->store('receipts');
        }

        Expense::create([
            'title' => $validated['title'],
            'category' => $validated['category'],
            'amount' => $validated['amount'],
            'expense_date' => $validated['expense_date'],
            'description' => $validated['description'] ?? null,
            'receipt_path' => $receiptPath,
        ]);

        return redirect()->route('expenses.index')->with('success', 'Expense recorded successfully.');
    }

    public function edit(Expense $expense)
    {
        return view('expenses.edit', compact('expense'));
    }

    public function update(Request $request, Expense $expense)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|string|max:100',
            'amount' => 'required|numeric|min:0.01',
            'expense_date' => 'required|date',
            'description' => 'nullable|string',
            'receipt' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
        ]);

        $receiptPath = $expense->receipt_path;
        if ($request->hasFile('receipt')) {
            // Delete old receipt if exists
            if ($expense->receipt_path) {
                Storage::delete($expense->receipt_path);
            }
            $receiptPath = $request->file('receipt')->store('receipts');
        }

        $expense->update([
            'title' => $validated['title'],
            'category' => $validated['category'],
            'amount' => $validated['amount'],
            'expense_date' => $validated['expense_date'],
            'description' => $validated['description'] ?? null,
            'receipt_path' => $receiptPath,
        ]);

        return redirect()->route('expenses.index')->with('success', 'Expense updated successfully.');
    }

    public function destroy(Expense $expense)
    {
        if (Gate::denies('delete-record')) {
            abort(403, 'Unauthorized action.');
        }

        if ($expense->receipt_path) {
            Storage::delete($expense->receipt_path);
        }

        $expense->delete();

        return redirect()->route('expenses.index')->with('success', 'Expense record deleted.');
    }

    // Secure receipt viewer/download helper
    public function downloadReceipt(Expense $expense)
    {
        if (!$expense->receipt_path || !Storage::exists($expense->receipt_path)) {
            abort(404, 'Receipt not found.');
        }

        return Storage::download($expense->receipt_path);
    }
}
