<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Financial Reports') }}
            </h2>
            <!-- PDF Export Button -->
            <a href="{{ route('reports.export', ['start_date' => $startDateStr, 'end_date' => $endDateStr]) }}" class="px-4 py-2 bg-emerald-600 text-white rounded-md hover:bg-emerald-700 text-sm font-semibold flex items-center shadow-sm">
                <svg class="h-4 w-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
                Export PDF Report
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <!-- Date Range Selector -->
            <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200">
                <form method="GET" action="{{ route('reports.index') }}" class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 uppercase mb-1">Start Date</label>
                        <input type="date" name="start_date" value="{{ $startDateStr }}" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 uppercase mb-1">End Date</label>
                        <input type="date" name="end_date" value="{{ $endDateStr }}" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm">
                    </div>
                    <div class="flex items-end space-x-2">
                        <button type="submit" class="w-full px-4 py-2 bg-gray-800 text-white rounded-md hover:bg-gray-700 text-sm font-semibold">
                            Generate Report
                        </button>
                        <a href="{{ route('reports.index') }}" class="w-full px-4 py-2 bg-gray-200 text-gray-700 text-center rounded-md hover:bg-gray-300 text-sm font-semibold">
                            Reset Month
                        </a>
                    </div>
                </form>
            </div>

            <!-- Financial Summary Cards -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Collections -->
                <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200 border-t-4 border-emerald-500">
                    <div class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Total Collection Fees</div>
                    <div class="mt-2 text-3xl font-extrabold text-emerald-600">₹{{ number_format($totalCollections, 2) }}</div>
                    <div class="text-xs text-gray-400 mt-1">Payments received in date range</div>
                </div>

                <!-- Expenses -->
                <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200 border-t-4 border-red-500">
                    <div class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Total Expenses</div>
                    <div class="mt-2 text-3xl font-extrabold text-red-600">₹{{ number_format($totalExpenses, 2) }}</div>
                    <div class="text-xs text-gray-400 mt-1">All expense entries in date range</div>
                </div>

                <!-- Net Cash flow -->
                <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200 border-t-4 @if($netSummary >= 0) border-blue-500 @else border-orange-500 @endif">
                    <div class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Net Cash Flow</div>
                    <div class="mt-2 text-3xl font-extrabold @if($netSummary >= 0) text-blue-600 @else text-orange-600 @endif">
                        @if($netSummary < 0)-@endif₹{{ number_format(abs($netSummary), 2) }}
                    </div>
                    <div class="text-xs text-gray-400 mt-1">Collections minus expenses</div>
                </div>
            </div>

            <!-- Detailed Breakdowns -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- Fee Collections List -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border border-gray-200">
                    <div class="p-6 bg-gray-50 border-b border-gray-200">
                        <h3 class="text-md font-semibold text-gray-800">Fee Collections</h3>
                    </div>
                    <div class="overflow-x-auto overflow-y-auto" style="max-height: 480px; scrollbar-width: thin;">
                        <table class="w-full text-left border-collapse text-xs">
                            <thead>
                                <tr class="bg-gray-100 border-b border-gray-200 font-semibold text-gray-600 uppercase" style="position: sticky; top: 0; z-index: 10; background-color: #f3f4f6;">
                                    <th class="p-3">Date</th>
                                    <th class="p-3">Student (Class)</th>
                                    <th class="p-3">Fee Type</th>
                                    <th class="p-3">Method</th>
                                    <th class="p-3 text-right">Amount</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 text-gray-700">
                                @forelse($payments as $pay)
                                    <tr class="hover:bg-gray-50">
                                        <td class="p-3">{{ $pay->payment_date->format('M d, Y') }}</td>
                                        <td class="p-3">
                                            <div class="font-semibold text-gray-900">{{ $pay->invoice->student->name }}</div>
                                            <div class="text-gray-500 font-mono text-[10px]">Adm: {{ $pay->invoice->student->admission_number }} (Class: {{ $pay->invoice->class }})</div>
                                        </td>
                                        <td class="p-3">{{ $pay->invoice->fee_type }}</td>
                                        <td class="p-3 uppercase">{{ $pay->payment_method }}</td>
                                        <td class="p-3 text-right font-semibold text-green-600">₹{{ number_format($pay->amount, 2) }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="p-8 text-center text-gray-500 italic">
                                            No fee payments recorded in this range.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Expenses List -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border border-gray-200">
                    <div class="p-6 bg-gray-50 border-b border-gray-200">
                        <h3 class="text-md font-semibold text-gray-800">Expenses</h3>
                    </div>
                    <div class="overflow-x-auto overflow-y-auto" style="max-height: 480px; scrollbar-width: thin;">
                        <table class="w-full text-left border-collapse text-xs">
                            <thead>
                                <tr class="bg-gray-100 border-b border-gray-200 font-semibold text-gray-600 uppercase" style="position: sticky; top: 0; z-index: 10; background-color: #f3f4f6;">
                                    <th class="p-3">Date</th>
                                    <th class="p-3">Title / Category</th>
                                    <th class="p-3">Description</th>
                                    <th class="p-3 text-right">Amount</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 text-gray-700">
                                @forelse($expenses as $exp)
                                    <tr class="hover:bg-gray-50">
                                        <td class="p-3">{{ $exp->expense_date->format('M d, Y') }}</td>
                                        <td class="p-3">
                                            <div class="font-semibold text-gray-900">{{ $exp->title }}</div>
                                            <div class="text-gray-500 capitalize text-[10px]">{{ $exp->category }}</div>
                                        </td>
                                        <td class="p-3 text-gray-500 truncate max-w-[150px]" title="{{ $exp->description }}">
                                            {{ $exp->description ?? '-' }}
                                        </td>
                                        <td class="p-3 text-right font-semibold text-red-600">₹{{ number_format($exp->amount, 2) }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="p-8 text-center text-gray-500 italic">
                                            No expenses recorded in this range.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
