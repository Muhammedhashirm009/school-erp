<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Payroll Management') }}
        </h2>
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

            <!-- Month/Year Selector & Generator -->
            <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200 grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- Select Month/Year -->
                <form method="GET" action="{{ route('payroll.index') }}" class="flex items-end space-x-4">
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 uppercase mb-1">Month</label>
                        <select name="month" onchange="this.form.submit()" class="rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm">
                            @for($m = 1; $m <= 12; $m++)
                                <option value="{{ $m }}" {{ $month === $m ? 'selected' : '' }}>
                                    {{ Carbon\Carbon::create()->month($m)->format('F') }}
                                </option>
                            @endfor
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 uppercase mb-1">Year</label>
                        <select name="year" onchange="this.form.submit()" class="rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm">
                            @for($y = date('Y') - 2; $y <= date('Y') + 2; $y++)
                                <option value="{{ $y }}" {{ $year === $y ? 'selected' : '' }}>{{ $y }}</option>
                            @endfor
                        </select>
                    </div>
                    <div class="pt-5 text-sm text-gray-500">
                        Viewing: <span class="font-semibold text-gray-900">{{ Carbon\Carbon::create()->month($month)->format('F') }} {{ $year }}</span>
                    </div>
                </form>

                <!-- Generate Run -->
                <form method="POST" action="{{ route('payroll.generate') }}" class="flex items-end justify-end space-x-4">
                    @csrf
                    <input type="hidden" name="month" value="{{ $month }}">
                    <input type="hidden" name="year" value="{{ $year }}">
                    
                    <div class="text-right text-xs text-gray-500 max-w-xs">
                        Will generate draft salary runs for all active teachers for the selected month who don't have records yet.
                    </div>
                    <button type="submit" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 text-sm font-semibold whitespace-nowrap space-x-1.5">
                        <svg class="h-4 w-4 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                        </svg>
                        <span>Generate Draft Runs</span>
                    </button>
                </form>
            </div>

            <!-- Payroll Review Table -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border border-gray-200">
                <div class="p-6 bg-gray-50 border-b border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-800">Payroll Runs list</h3>
                    <p class="text-xs text-gray-500 mt-1">Review, modify, finalize, and pay teachers.</p>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-gray-100 border-b border-gray-200 text-xs font-semibold text-gray-600 uppercase">
                                <th class="p-4">Teacher Name</th>
                                <th class="p-4">Base Salary</th>
                                <th class="p-4">Allowances</th>
                                <th class="p-4">Deductions</th>
                                <th class="p-4">Net Salary</th>
                                <th class="p-4">Status</th>
                                <th class="p-4">Paid At</th>
                                <th class="p-4 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 text-sm text-gray-700">
                            @forelse($payrollRuns as $run)
                                <tr class="hover:bg-gray-50">
                                    <td class="p-4">
                                        <div class="font-semibold text-gray-900">{{ $run->teacher->name }}</div>
                                        <div class="text-xs text-gray-500">{{ $run->teacher->designation }}</div>
                                    </td>
                                    <td class="p-4">₹{{ number_format($run->base_salary, 2) }}</td>
                                    <td class="p-4 text-green-600">+₹{{ number_format($run->allowances, 2) }}</td>
                                    <td class="p-4 text-red-600">-₹{{ number_format($run->deductions, 2) }}</td>
                                    <td class="p-4 font-bold text-gray-900">₹{{ number_format($run->net_salary, 2) }}</td>
                                    <td class="p-4">
                                        <span class="px-2 py-0.5 rounded-full text-xs font-semibold 
                                            @if($run->status === 'paid') bg-green-100 text-green-800
                                            @elseif($run->status === 'finalized') bg-blue-100 text-blue-800
                                            @else bg-gray-100 text-gray-600 @endif">
                                            {{ strtoupper($run->status) }}
                                        </span>
                                    </td>
                                    <td class="p-4 text-gray-500 text-xs">
                                        {{ $run->paid_at ? $run->paid_at->format('M d, Y H:i') : '-' }}
                                    </td>
                                    <td class="p-4 text-right space-x-2">
                                        <!-- Edit Action (Staff can edit draft, admin can edit all) -->
                                        @if(Gate::allows('modify-payroll', $run))
                                            <a href="{{ route('payroll.edit', $run->id) }}" class="inline-block text-xs font-semibold text-blue-600 hover:text-blue-900">
                                                Edit
                                            </a>
                                        @endif

                                        <!-- Finalize Action (only for draft status) -->
                                        @if($run->status === 'draft')
                                            <form method="POST" action="{{ route('payroll.finalize', $run->id) }}" class="inline-block">
                                                @csrf
                                                <button type="submit" class="text-xs font-semibold text-amber-600 hover:text-amber-900">
                                                    Finalize
                                                </button>
                                            </form>
                                        @endif

                                        <!-- Pay Action (only for finalized status, Admin only) -->
                                        @if($run->status === 'finalized')
                                            @if(Gate::allows('modify-payroll', $run))
                                                <form method="POST" action="{{ route('payroll.pay', $run->id) }}" class="inline-block">
                                                    @csrf
                                                    <button type="submit" class="inline-block px-3 py-1 bg-green-600 text-white text-xs font-semibold rounded hover:bg-green-700 shadow-sm">
                                                        Pay Salary
                                                    </button>
                                                </form>
                                            @else
                                                <span class="text-xs text-gray-400 italic">Admin Approval Pending</span>
                                            @endif
                                        @endif

                                        @if($run->status === 'paid')
                                            <span class="text-xs font-medium text-emerald-600 font-bold">&check; Settled</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="p-8 text-center text-gray-500">
                                        No payroll records found for this month. Click "Generate Draft Runs" above to create them.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
