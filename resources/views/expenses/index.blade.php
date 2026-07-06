<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Expense Management') }}
            </h2>
            <a href="{{ route('expenses.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 text-sm font-semibold">
                + Record Expense
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            @if(session('success'))
                <div class="p-4 bg-green-100 text-green-700 rounded-lg">
                    {{ session('success') }}
                </div>
            @endif

            <!-- Filters & Search -->
            <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200">
                <form method="GET" action="{{ route('expenses.index') }}" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 uppercase mb-1">Search Expenses</label>
                        <input type="text" name="search" value="{{ $search }}" placeholder="Search title, category, desc..." class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 uppercase mb-1">Select Month</label>
                        <select name="month" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm">
                            @foreach($months as $num => $name)
                                <option value="{{ $num }}" {{ $selectedMonth === $num ? 'selected' : '' }}>{{ $name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 uppercase mb-1">Select Year</label>
                        <select name="year" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm">
                            @foreach($years as $yr)
                                <option value="{{ $yr }}" {{ $selectedYear === $yr ? 'selected' : '' }}>{{ $yr }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="flex items-end space-x-2">
                        <button type="submit" class="w-full px-4 py-2 bg-gray-800 text-white rounded-md hover:bg-gray-700 text-sm font-semibold">
                            Filter
                        </button>
                        <a href="{{ route('expenses.index') }}" class="w-full px-4 py-2 bg-gray-200 text-gray-700 text-center rounded-md hover:bg-gray-300 text-sm font-semibold">
                            Reset
                        </a>
                    </div>
                </form>
            </div>

            <!-- Summaries Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Category-wise summary -->
                <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200">
                    <h3 class="text-sm font-semibold text-gray-500 uppercase tracking-wider mb-4">Category-Wise Expenses ({{ $months[$selectedMonth] }} {{ $selectedYear }})</h3>
                    
                    <div class="space-y-3">
                        @forelse($categorySummary as $cat)
                            <div class="flex justify-between items-center text-sm border-b pb-2">
                                <span class="capitalize font-medium text-gray-700">{{ $cat->category }}</span>
                                <span class="font-bold text-gray-900">₹{{ number_format($cat->total, 2) }}</span>
                            </div>
                        @empty
                            <p class="text-sm text-gray-500 italic">No expenses recorded for this month.</p>
                        @endforelse
                    </div>
                </div>

                <!-- Monthly summary -->
                <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200">
                    <h3 class="text-sm font-semibold text-gray-500 uppercase tracking-wider mb-4">Monthly Expenses Breakdown ({{ $selectedYear }})</h3>
                    
                    <div class="space-y-3">
                        @forelse($monthlySummary as $month)
                            <div class="flex justify-between items-center text-sm border-b pb-2">
                                <span class="font-medium text-gray-700">{{ $month['month_name'] }}</span>
                                <span class="font-bold text-gray-900">₹{{ number_format($month['total'], 2) }}</span>
                            </div>
                        @empty
                            <p class="text-sm text-gray-500 italic">No expenses recorded for this year.</p>
                        @endforelse
                    </div>
                </div>
            </div>

            <!-- Expense List Table -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border border-gray-200">
                <div class="p-6 bg-gray-50 border-b border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-800">Expense Ledger ({{ $months[$selectedMonth] }} {{ $selectedYear }})</h3>
                    <p class="text-xs text-gray-500 mt-1">Showing recorded operational expenses for the selected criteria.</p>
                </div>
                
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-gray-100 border-b border-gray-200 text-xs font-semibold text-gray-600 uppercase">
                                <th class="p-4">Expense Date</th>
                                <th class="p-4">Title / Category</th>
                                <th class="p-4">Amount</th>
                                <th class="p-4">Description</th>
                                <th class="p-4">Receipt</th>
                                <th class="p-4 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 text-sm text-gray-700">
                            @forelse($expenses as $exp)
                                <tr class="hover:bg-gray-50">
                                    <td class="p-4">{{ $exp->expense_date->format('M d, Y') }}</td>
                                    <td class="p-4">
                                        <div class="font-semibold text-gray-900">{{ $exp->title }}</div>
                                        <div class="text-xs text-gray-500 capitalize">{{ $exp->category }}</div>
                                    </td>
                                    <td class="p-4 font-bold text-red-600">₹{{ number_format($exp->amount, 2) }}</td>
                                    <td class="p-4 text-gray-500 text-xs max-w-xs truncate" title="{{ $exp->description }}">
                                        {{ $exp->description ?? '-' }}
                                    </td>
                                    <td class="p-4">
                                        @if($exp->receipt_path)
                                            <a href="{{ route('expenses.receipt', $exp->id) }}" class="inline-flex items-center text-xs font-semibold text-blue-600 hover:text-blue-900 bg-blue-50 px-2 py-1 rounded border border-blue-200 space-x-1">
                                                <svg class="h-3.5 w-3.5 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                                                </svg>
                                                <span>Download Receipt</span>
                                            </a>
                                        @else
                                            <span class="text-xs text-gray-400 italic">No receipt</span>
                                        @endif
                                    </td>
                                    <td class="p-4 text-right space-x-2">
                                        <a href="{{ route('expenses.edit', $exp->id) }}" class="text-gray-600 hover:text-gray-900 font-semibold">
                                            Edit
                                        </a>
                                        @can('delete-record')
                                            <form method="POST" action="{{ route('expenses.destroy', $exp->id) }}" class="inline-block" onsubmit="return confirm('Are you sure you want to permanently delete this expense record?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-red-600 hover:text-red-900 font-semibold">
                                                    Delete
                                                </button>
                                            </form>
                                        @endcan
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="p-8 text-center text-gray-500">
                                        No expenses found matching the selected criteria.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                @if($expenses->hasPages())
                    <div class="p-4 border-t border-gray-200">
                        {{ $expenses->links() }}
                    </div>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>
