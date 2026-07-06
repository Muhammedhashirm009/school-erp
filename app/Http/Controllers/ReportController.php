<?php

namespace App\Http\Controllers;

use App\Models\FeePayment;
use App\Models\Expense;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $startDateStr = $request->input('start_date', Carbon::now()->startOfMonth()->toDateString());
        $endDateStr = $request->input('end_date', Carbon::now()->toDateString());

        $startDate = Carbon::parse($startDateStr)->startOfDay();
        $endDate = Carbon::parse($endDateStr)->endOfDay();

        // 1. Fetch collections (payments received) in this range
        $payments = FeePayment::whereBetween('payment_date', [$startDate, $endDate])
            ->with('invoice.student')
            ->orderBy('payment_date', 'desc')
            ->get();

        // 2. Fetch expenses in this range
        $expenses = Expense::whereBetween('expense_date', [$startDate, $endDate])
            ->orderBy('expense_date', 'desc')
            ->get();

        $totalCollections = $payments->sum('amount');
        $totalExpenses = $expenses->sum('amount');
        $netSummary = $totalCollections - $totalExpenses;

        return view('reports.index', compact(
            'payments',
            'expenses',
            'startDateStr',
            'endDateStr',
            'totalCollections',
            'totalExpenses',
            'netSummary'
        ));
    }

    public function exportPdf(Request $request)
    {
        $startDateStr = $request->input('start_date', Carbon::now()->startOfMonth()->toDateString());
        $endDateStr = $request->input('end_date', Carbon::now()->toDateString());

        $startDate = Carbon::parse($startDateStr)->startOfDay();
        $endDate = Carbon::parse($endDateStr)->endOfDay();

        $payments = FeePayment::whereBetween('payment_date', [$startDate, $endDate])
            ->with('invoice.student')
            ->orderBy('payment_date', 'asc')
            ->get();

        $expenses = Expense::whereBetween('expense_date', [$startDate, $endDate])
            ->orderBy('expense_date', 'asc')
            ->get();

        $totalCollections = $payments->sum('amount');
        $totalExpenses = $expenses->sum('amount');

        $pdf = Pdf::loadView('reports.pdf', compact(
            'payments',
            'expenses',
            'startDateStr',
            'endDateStr',
            'totalCollections',
            'totalExpenses'
        ));

        return $pdf->download("financial-report-{$startDateStr}-to-{$endDateStr}.pdf");
    }
}
