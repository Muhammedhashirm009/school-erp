<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Pending Dues & Collections') }}
            </h2>
            <div class="flex items-center space-x-3">
                @if(auth()->user()->role === 'admin')
                    <a href="{{ route('fee-structures.index') }}" class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition ease-in-out duration-150 shadow-sm">
                        Manage Fee Structures
                    </a>
                @endif
                <form method="POST" action="{{ route('fees.generate-due') }}">
                    @csrf
                    <button type="submit" class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 active:bg-blue-900 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition ease-in-out duration-150 shadow-sm">
                        Run Fee Generator
                    </button>
                </form>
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

            <!-- Filters -->
            <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200">
                <form method="GET" action="{{ route('fees.index') }}" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 uppercase mb-1">Search Student</label>
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Enter name or adm no..." class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 uppercase mb-1">Filter by Class</label>
                        <select name="class" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm">
                            <option value="">All Classes</option>
                            @foreach($classes as $cls)
                                <option value="{{ $cls }}" {{ request('class') === $cls ? 'selected' : '' }}>{{ $cls }}</option>
                            @endforeach
                            <option value="LKG" {{ request('class') === 'LKG' ? 'selected' : '' }}>LKG</option>
                            <option value="UKG" {{ request('class') === 'UKG' ? 'selected' : '' }}>UKG</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 uppercase mb-1">Filter by Student</label>
                        <select name="student_id" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm">
                            <option value="">All Students</option>
                            @foreach($students as $stud)
                                <option value="{{ $stud->id }}" {{ (int)request('student_id') === $stud->id ? 'selected' : '' }}>
                                    {{ $stud->name }} ({{ $stud->admission_number }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="flex items-end space-x-2">
                        <button type="submit" class="w-full px-4 py-2 bg-gray-800 text-white rounded-md hover:bg-gray-700 text-sm font-semibold">
                            Filter
                        </button>
                        <a href="{{ route('fees.index') }}" class="w-full px-4 py-2 bg-gray-200 text-gray-700 text-center rounded-md hover:bg-gray-300 text-sm font-semibold">
                            Reset
                        </a>
                    </div>
                </form>
            </div>

            <!-- Invoices Table -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border border-gray-200">
                <div class="p-6 bg-gray-50 border-b border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-800">Outstanding Invoices</h3>
                    <p class="text-xs text-gray-500 mt-1">Showing all unpaid and partially paid fee invoices.</p>
                </div>
                
                <div class="overflow-x-auto overflow-y-auto" style="max-height: 535px; scrollbar-width: thin;">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-gray-100 border-b border-gray-200 text-xs font-semibold text-gray-600 uppercase" style="position: sticky; top: 0; z-index: 10; background-color: #f3f4f6;">
                                <th class="p-4">Student</th>
                                <th class="p-4">Class</th>
                                <th class="p-4">Fee Type</th>
                                <th class="p-4">Total Amount</th>
                                <th class="p-4">Paid Amount</th>
                                <th class="p-4">Remaining Balance</th>
                                <th class="p-4">Due Date</th>
                                <th class="p-4">Status</th>
                                <th class="p-4 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 text-sm text-gray-700">
                            @php $totalBalance = 0; @endphp
                            @forelse($pendingInvoices as $inv)
                                @php 
                                    $balance = $inv->amount - $inv->paid_amount;
                                    $totalBalance += $balance;
                                @endphp
                                <tr class="hover:bg-gray-50">
                                    <td class="p-4 font-semibold text-gray-900">
                                        <a href="{{ route('students.show', $inv->student_id) }}" class="text-blue-600 hover:text-blue-900">
                                            {{ $inv->student->name }}
                                        </a>
                                        <span class="text-xs text-gray-500 block">Adm No: {{ $inv->student->admission_number }}</span>
                                    </td>
                                    <td class="p-4">{{ $inv->class }} ({{ $inv->academic_year }})</td>
                                    <td class="p-4">{{ $inv->fee_type }}</td>
                                    <td class="p-4">₹{{ number_format($inv->amount, 2) }}</td>
                                    <td class="p-4 text-green-600">₹{{ number_format($inv->paid_amount, 2) }}</td>
                                    <td class="p-4 text-red-600 font-semibold">₹{{ number_format($balance, 2) }}</td>
                                    <td class="p-4">{{ $inv->due_date->format('M d, Y') }}</td>
                                    <td class="p-4">
                                        <span class="px-2 py-0.5 rounded-full text-xs font-semibold 
                                            @if($inv->status === 'partially_paid') bg-yellow-100 text-yellow-800
                                            @else bg-red-100 text-red-800 @endif">
                                            {{ strtoupper($inv->status) }}
                                        </span>
                                    </td>
                                    <td class="p-4 text-right">
                                        <a href="{{ route('fees.collect', $inv->id) }}" class="inline-block px-3 py-1 bg-emerald-600 text-white rounded text-xs font-semibold hover:bg-emerald-700">
                                            Record Payment
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9" class="p-8 text-center text-gray-500">
                                        No outstanding fee invoices found. All clear!
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                        @if(count($pendingInvoices) > 0)
                            <tfoot>
                                <tr class="font-bold border-t-2 border-gray-200 text-sm" style="position: sticky; bottom: 0; z-index: 10; background-color: #f9fafb; box-shadow: 0 -4px 6px -1px rgba(0, 0, 0, 0.05);">
                                    <td colspan="5" class="p-4 text-right">Total Outstanding Balance (this page):</td>
                                    <td class="p-4 text-red-600" colspan="4">₹{{ number_format($totalBalance, 2) }}</td>
                                </tr>
                            </tfoot>
                        @endif
                    </table>
                </div>

                <!-- Pagination -->
                @if($pendingInvoices->hasPages())
                    <div class="p-4 border-t border-gray-200">
                        {{ $pendingInvoices->links() }}
                    </div>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>
