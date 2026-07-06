<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Record Fee Payment: Invoice #{{ $invoice->id }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            
            @if($errors->any())
                <div class="p-4 mb-4 bg-red-100 text-red-700 rounded-lg">
                    <ul class="list-disc pl-5">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border border-gray-200">
                <div class="p-6 bg-gray-50 border-b border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-800">Invoice Information</h3>
                    
                    <div class="grid grid-cols-2 gap-4 mt-4 text-sm text-gray-700">
                        <p><span class="font-medium text-gray-500">Student:</span> <span class="font-semibold text-gray-900">{{ $invoice->student->name }}</span></p>
                        <p><span class="font-medium text-gray-500">Admission No:</span> <span class="font-semibold text-gray-900">{{ $invoice->student->admission_number }}</span></p>
                        <p><span class="font-medium text-gray-500">Class:</span> <span class="font-semibold text-gray-900">{{ $invoice->class }} ({{ $invoice->academic_year }})</span></p>
                        <p><span class="font-medium text-gray-500">Fee Type:</span> <span class="font-semibold text-gray-900">{{ $invoice->fee_type }}</span></p>
                        <p><span class="font-medium text-gray-500">Total Invoice Amount:</span> <span class="font-semibold text-gray-900">₹{{ number_format($invoice->amount, 2) }}</span></p>
                        <p><span class="font-medium text-gray-500">Total Paid So Far:</span> <span class="font-semibold text-emerald-600">₹{{ number_format($invoice->paid_amount, 2) }}</span></p>
                        <p class="col-span-2 pt-2 border-t text-base"><span class="font-semibold text-gray-700">Remaining Balance:</span> <span class="font-bold text-red-600">₹{{ number_format($remaining, 2) }}</span></p>
                    </div>
                </div>

                <form method="POST" action="{{ route('fees.payment.store', $invoice->id) }}" class="p-6 space-y-6">
                    @csrf

                    <!-- Amount to collect -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700">Amount to Collect *</label>
                        <div class="mt-1 relative rounded-md shadow-sm">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <span class="text-gray-500 sm:text-sm">₹</span>
                            </div>
                            <input type="number" step="0.01" min="0.01" max="{{ $remaining }}" name="amount" value="{{ old('amount', $remaining) }}" required class="pl-7 block w-full rounded-md border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 text-sm">
                        </div>
                        <p class="mt-1 text-xs text-gray-500">Must be between ₹0.01 and ₹{{ number_format($remaining, 2) }} (full amount).</p>
                    </div>

                    <!-- Payment Date -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700">Payment Date *</label>
                        <input type="date" name="payment_date" value="{{ old('payment_date', date('Y-m-d')) }}" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 text-sm">
                    </div>

                    <!-- Payment Method & Reference -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700">Payment Method *</label>
                            <select name="payment_method" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 text-sm">
                                <option value="cash" {{ old('payment_method') === 'cash' ? 'selected' : '' }}>Cash</option>
                                <option value="card" {{ old('payment_method') === 'card' ? 'selected' : '' }}>Credit / Debit Card</option>
                                <option value="bank_transfer" {{ old('payment_method') === 'bank_transfer' ? 'selected' : '' }}>Bank Transfer / UPI</option>
                                <option value="check" {{ old('payment_method') === 'check' ? 'selected' : '' }}>Check</option>
                                <option value="other" {{ old('payment_method') === 'other' ? 'selected' : '' }}>Other</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700">Reference Number (Optional)</label>
                            <input type="text" name="reference_number" value="{{ old('reference_number') }}" placeholder="e.g. Transaction ID, Check No." class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 text-sm">
                        </div>
                    </div>

                    <!-- Actions -->
                    <div class="flex justify-end space-x-3 border-t pt-6">
                        <a href="{{ route('students.show', $invoice->student_id) }}" class="px-4 py-2 bg-gray-100 text-gray-700 rounded-md hover:bg-gray-200 text-sm font-semibold">
                            Back to Ledger
                        </a>
                        <button type="submit" class="px-4 py-2 bg-emerald-600 text-white rounded-md hover:bg-emerald-700 text-sm font-semibold">
                            Record Payment
                        </button>
                    </div>

                </form>
            </div>

        </div>
    </div>
</x-app-layout>
