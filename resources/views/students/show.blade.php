<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Student Profile: {{ $student->name }}
            </h2>
            <div class="space-x-2">
                <a href="{{ route('students.index') }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-md hover:bg-gray-300 text-sm font-semibold">
                    &larr; Back to Directory
                </a>
                <a href="{{ route('students.edit', $student->id) }}" class="px-4 py-2 bg-gray-800 text-white rounded-md hover:bg-gray-700 text-sm font-semibold">
                    Edit Student
                </a>
                @if($student->status === 'active')
                    <a href="{{ route('students.mark-left.form', $student->id) }}" class="inline-flex items-center px-4 py-2 bg-red-600 text-white rounded-md hover:bg-red-700 text-sm font-semibold space-x-1.5">
                        <svg class="h-4 w-4 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7a4 4 0 11-8 0 4 4 0 018 0zM9 21H5a2 2 0 01-2-2v-4a2 2 0 012-2h8m2-5h6" />
                        </svg>
                        <span>Mark as Left</span>
                    </a>
                @endif
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            @if(session('success'))
                <div class="p-4 bg-green-100 text-green-700 rounded-lg">
                    {{ session('success') }}
                </div>
            @endif
            @if(session('error'))
                <div class="p-4 bg-red-100 text-red-700 rounded-lg">
                    {{ session('error') }}
                </div>
            @endif

            <!-- Profile Summary Card -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border border-gray-200 p-6">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div>
                        <div class="text-xs font-semibold text-gray-500 uppercase">Admission Information</div>
                        <div class="mt-2 space-y-2">
                            <p class="text-sm"><span class="font-medium text-gray-500">Admission No:</span> <span class="font-semibold text-gray-900">{{ $student->admission_number }}</span></p>
                            <p class="text-sm"><span class="font-medium text-gray-500">Class:</span> <span class="font-semibold text-gray-900">{{ $student->class }}</span></p>
                            <p class="text-sm"><span class="font-medium text-gray-500">Academic Year:</span> <span class="font-semibold text-gray-900">{{ $student->academic_year }}</span></p>
                            <p class="text-sm"><span class="font-medium text-gray-500">Joining Date:</span> <span class="font-semibold text-gray-900">{{ $student->joining_date->format('M d, Y') }}</span></p>
                        </div>
                    </div>
                    <div>
                        <div class="text-xs font-semibold text-gray-500 uppercase">Parent Contact</div>
                        <div class="mt-2 space-y-2">
                            <p class="text-sm"><span class="font-medium text-gray-500">Parent Name:</span> <span class="font-semibold text-gray-900">{{ $student->parent_name ?? 'N/A' }}</span></p>
                            <p class="text-sm"><span class="font-medium text-gray-500">Phone Number:</span> <span class="font-semibold text-gray-900">{{ $student->parent_phone ?? 'N/A' }}</span></p>
                            <p class="text-sm"><span class="font-medium text-gray-500">Account Status:</span> 
                                <span class="px-2 py-0.5 rounded-full text-xs font-semibold 
                                    @if($student->status === 'active') bg-green-100 text-green-800
                                    @elseif($student->status === 'left') bg-red-100 text-red-800
                                    @else bg-blue-100 text-blue-800 @endif">
                                    {{ strtoupper($student->status) }}
                                </span>
                            </p>
                        </div>
                    </div>
                    @if($student->status === 'left')
                        <div class="bg-red-50 p-4 rounded-lg border border-red-200">
                            <div class="text-xs font-semibold text-red-800 uppercase">Leaving Records</div>
                            <div class="mt-2 space-y-1 text-sm text-red-900">
                                <p><span class="font-semibold">Left Date:</span> {{ $student->left_at ? $student->left_at->format('M d, Y') : 'N/A' }}</p>
                                <p><span class="font-semibold">Reason:</span> {{ $student->left_reason ?? 'N/A' }}</p>
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Fee Ledger Section -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border border-gray-200">
                <div class="p-6 bg-gray-50 border-b border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-800">Fee Ledger</h3>
                    <p class="text-xs text-gray-500 mt-1">Detailed list of fee invoices, amounts paid, and remaining balances.</p>
                </div>
                
                <!-- Invoices Table -->
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-gray-100 border-b border-gray-200 text-xs font-semibold text-gray-600 uppercase">
                                <th class="p-4">Invoice ID</th>
                                <th class="p-4">Fee Type</th>
                                <th class="p-4">Class / Year</th>
                                <th class="p-4">Invoice Amount</th>
                                <th class="p-4">Paid Amount</th>
                                <th class="p-4">Balance</th>
                                <th class="p-4">Due Date</th>
                                <th class="p-4">Status</th>
                                <th class="p-4 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 text-sm text-gray-700">
                            @php 
                                $totalInvoiced = 0;
                                $totalPaid = 0;
                                $totalBalance = 0;
                            @endphp
                            @forelse($invoices as $inv)
                                @php
                                    $balance = $inv->status === 'cancelled' ? 0 : ($inv->amount - $inv->paid_amount);
                                    if($inv->status !== 'cancelled') {
                                        $totalInvoiced += $inv->amount;
                                        $totalPaid += $inv->paid_amount;
                                        $totalBalance += $balance;
                                    }
                                @endphp
                                <tr class="hover:bg-gray-50 @if($inv->status === 'cancelled') bg-gray-50 text-gray-400 @endif">
                                    <td class="p-4 font-mono font-semibold">#{{ $inv->id }}</td>
                                    <td class="p-4 font-semibold">{{ $inv->fee_type }}</td>
                                    <td class="p-4">{{ $inv->class }} ({{ $inv->academic_year }})</td>
                                    <td class="p-4">₹{{ number_format($inv->amount, 2) }}</td>
                                    <td class="p-4 text-green-600 font-medium">₹{{ number_format($inv->paid_amount, 2) }}</td>
                                    <td class="p-4 font-semibold text-red-600">
                                        @if($inv->status === 'cancelled')
                                            -
                                        @else
                                            ₹{{ number_format($balance, 2) }}
                                        @endif
                                    </td>
                                    <td class="p-4">{{ $inv->due_date->format('M d, Y') }}</td>
                                    <td class="p-4">
                                        <span class="px-2 py-0.5 rounded-full text-xs font-semibold 
                                            @if($inv->status === 'paid') bg-green-100 text-green-800
                                            @elseif($inv->status === 'partially_paid') bg-yellow-100 text-yellow-800
                                            @elseif($inv->status === 'unpaid') bg-red-100 text-red-800
                                            @else bg-gray-100 text-gray-500 @endif">
                                            {{ strtoupper($inv->status) }}
                                        </span>
                                    </td>
                                    <td class="p-4 text-right flex justify-end items-center space-x-2">
                                        @if(in_array($inv->status, ['unpaid', 'partially_paid']))
                                            <a href="{{ route('fees.collect', $inv->id) }}" class="inline-block px-3 py-1 bg-emerald-600 text-white rounded text-xs font-semibold hover:bg-emerald-700">
                                                Collect Payment
                                            </a>
                                            @if(auth()->user()->role === 'admin')
                                                <form method="POST" action="{{ route('fees.cancel', $inv->id) }}" class="inline-block" onsubmit="return confirm('Are you sure you want to cancel this invoice?')">
                                                    @csrf
                                                    <button type="submit" class="inline-block px-3 py-1 bg-red-600 hover:bg-red-700 text-white rounded text-xs font-semibold">
                                                        Cancel
                                                    </button>
                                                </form>
                                            @endif
                                        @elseif($inv->status === 'cancelled')
                                            <span class="text-xs italic text-gray-400">Cancelled</span>
                                        @else
                                            <span class="text-xs text-green-600 font-semibold">&check; Settled</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9" class="p-8 text-center text-gray-500">
                                        No invoices generated for this student.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                        @if(count($invoices) > 0)
                            <tfoot>
                                <tr class="bg-gray-50 font-bold border-t-2 border-gray-200">
                                    <td colspan="3" class="p-4 text-right">Summary Totals (excluding Cancelled):</td>
                                    <td class="p-4">₹{{ number_format($totalInvoiced, 2) }}</td>
                                    <td class="p-4 text-green-600">₹{{ number_format($totalPaid, 2) }}</td>
                                    <td class="p-4 text-red-600" colspan="3">₹{{ number_format($totalBalance, 2) }}</td>
                                </tr>
                            </tfoot>
                        @endif
                    </table>
                </div>
            </div>

            <!-- Payments List Section -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border border-gray-200">
                <div class="p-6 bg-gray-50 border-b border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-800">Transaction History</h3>
                    <p class="text-xs text-gray-500 mt-1">Receipt entries recorded for this student's invoices.</p>
                </div>
                
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-gray-100 border-b border-gray-200 text-xs font-semibold text-gray-600 uppercase">
                                <th class="p-4">Payment Date</th>
                                <th class="p-4">Invoice Ref</th>
                                <th class="p-4">Fee Type</th>
                                <th class="p-4">Amount Paid</th>
                                <th class="p-4">Method</th>
                                <th class="p-4">Reference No.</th>
                                <th class="p-4 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 text-sm text-gray-700">
                            @php $hasPayments = false; @endphp
                            @foreach($invoices as $inv)
                                @foreach($inv->payments as $payment)
                                    @php $hasPayments = true; @endphp
                                    <tr class="hover:bg-gray-50">
                                        <td class="p-4">{{ $payment->payment_date->format('M d, Y') }}</td>
                                        <td class="p-4 font-mono">#{{ $inv->id }}</td>
                                        <td class="p-4">{{ $inv->fee_type }}</td>
                                        <td class="p-4 text-green-600 font-semibold">₹{{ number_format($payment->amount, 2) }}</td>
                                        <td class="p-4">{{ strtoupper($payment->payment_method) }}</td>
                                        <td class="p-4">{{ $payment->reference_number ?? '-' }}</td>
                                        <td class="p-4 text-right">
                                            @can('delete-record')
                                                <form method="POST" action="{{ route('fees.payment.destroy', $payment->id) }}" class="inline-block" onsubmit="return confirm('Are you sure you want to delete this payment transaction? This will increase the invoice balance.');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="text-xs text-red-600 hover:text-red-900 font-bold uppercase tracking-wider">
                                                        Revert / Delete
                                                    </button>
                                                </form>
                                            @else
                                                <span class="text-xs italic text-gray-400">-</span>
                                            @endcan
                                        </td>
                                    </tr>
                                @endforeach
                            @endforeach
                            @if(!$hasPayments)
                                <tr>
                                    <td colspan="7" class="p-8 text-center text-gray-500">
                                        No payments recorded yet.
                                    </td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
