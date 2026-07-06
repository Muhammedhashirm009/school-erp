<?php

namespace App\Http\Controllers;

use App\Models\FeeInvoice;
use App\Models\FeePayment;
use App\Models\Student;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\Gate;

class FeeController extends Controller
{
    public function index(Request $request)
    {
        $query = FeeInvoice::query()
            ->whereIn('status', ['unpaid', 'partially_paid'])
            ->with('student')
            ->orderBy('due_date', 'asc');

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->whereHas('student', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('admission_number', 'like', "%{$search}%");
            });
        }

        if ($request->filled('class')) {
            $query->where('class', $request->input('class'));
        }

        if ($request->filled('student_id')) {
            $query->where('student_id', $request->input('student_id'));
        }

        $pendingInvoices = $query->paginate(50)->withQueryString();
        $classes = Student::select('class')->distinct()->pluck('class');
        $students = Student::where('status', 'active')->orderBy('name')->get();

        return view('fees.index', compact('pendingInvoices', 'classes', 'students'));
    }

    public function collect(FeeInvoice $invoice)
    {
        if (in_array($invoice->status, ['paid', 'cancelled'])) {
            return redirect()->route('fees.index')->with('error', 'This invoice is already paid or cancelled.');
        }

        $remaining = $invoice->amount - $invoice->paid_amount;

        return view('fees.collect', compact('invoice', 'remaining'));
    }

    public function storePayment(Request $request, FeeInvoice $invoice)
    {
        if (in_array($invoice->status, ['paid', 'cancelled'])) {
            return redirect()->route('fees.index')->with('error', 'This invoice is already paid or cancelled.');
        }

        $remaining = $invoice->amount - $invoice->paid_amount;

        $validated = $request->validate([
            'amount' => "required|numeric|min:0.01|max:{$remaining}",
            'payment_date' => 'required|date|before_or_equal:today',
            'payment_method' => 'required|string|in:cash,card,bank_transfer,check,other',
            'reference_number' => 'nullable|string|max:100',
        ]);

        // Create the payment record
        $payment = FeePayment::create([
            'fee_invoice_id' => $invoice->id,
            'amount' => $validated['amount'],
            'payment_date' => $validated['payment_date'],
            'payment_method' => $validated['payment_method'],
            'reference_number' => $validated['reference_number'],
        ]);

        // Update the invoice status and paid_amount
        $newPaidAmount = $invoice->paid_amount + $validated['amount'];
        $newStatus = $newPaidAmount >= $invoice->amount ? 'paid' : 'partially_paid';

        $invoice->update([
            'paid_amount' => $newPaidAmount,
            'status' => $newStatus,
        ]);

        return redirect()->route('students.show', $invoice->student_id)
            ->with('success', "Payment of {$validated['amount']} recorded successfully. Invoice status: " . strtoupper($newStatus));
    }

    public function destroyPayment(FeePayment $payment)
    {
        if (Gate::denies('delete-record')) {
            abort(403, 'Unauthorized action.');
        }

        $invoice = $payment->invoice;

        // Revert invoice paid amount
        $newPaidAmount = max(0, $invoice->paid_amount - $payment->amount);
        $newStatus = 'unpaid';
        if ($newPaidAmount > 0) {
            $newStatus = 'partially_paid';
        }

        $invoice->update([
            'paid_amount' => $newPaidAmount,
            'status' => $newStatus
        ]);

        $payment->delete();

        return back()->with('success', 'Payment entry deleted and fee ledger updated.');
    }

    public function generateDue()
    {
        \Illuminate\Support\Facades\Artisan::call('fees:generate-due');
        \Illuminate\Support\Facades\Artisan::call('fees:audit');

        return back()->with('success', 'Fee generator executed successfully. All active students checked and new dues generated.');
    }

    public function cancel(FeeInvoice $invoice)
    {
        if (Gate::denies('delete-record')) {
            abort(403, 'Unauthorized action. Only administrators can cancel invoices.');
        }

        if ($invoice->status === 'paid') {
            return back()->with('error', 'Cannot cancel an invoice that has already been paid.');
        }

        $invoice->update([
            'status' => 'cancelled',
            'cancelled_at' => now(),
        ]);

        // Re-run the audit immediately so the warning clears
        \Illuminate\Support\Facades\Artisan::call('fees:audit');

        return back()->with('success', "Invoice #{$invoice->id} has been successfully cancelled.");
    }
}
