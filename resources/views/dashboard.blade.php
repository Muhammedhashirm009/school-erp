<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            
            <!-- Session Messages -->
            @if(session('success'))
                <div class="p-4 bg-green-100 text-green-700 rounded-lg">
                    {{ session('success') }}
                </div>
            @endif

            <!-- Billing Audit Warnings Banner -->
            @if(count($anomalies) > 0)
                <div class="bg-red-50 border-l-4 border-red-500 p-4 rounded-md shadow-sm">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <svg class="h-5 w-5 text-red-500" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                            </svg>
                        </div>
                        <div class="ml-3">
                            <h3 class="text-sm font-semibold text-red-800">
                                Billing Audit Warnings Detected ({{ count($anomalies) }} anomalies)
                            </h3>
                            <div class="mt-2 text-sm text-red-700 space-y-1">
                                <ul class="list-disc pl-5 space-y-1">
                                    @foreach($anomalies as $anomaly)
                                        <li>
                                            <a href="{{ $anomaly['url'] }}" class="underline hover:text-red-950 font-medium transition duration-150">
                                                {{ $anomaly['message'] }}
                                            </a>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Summary Cards Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <!-- Monthly Collection -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border-l-4 border-emerald-500">
                    <div class="text-xs font-semibold text-emerald-600 uppercase tracking-wider">
                        Monthly Collection
                    </div>
                    <div class="mt-2 flex items-baseline">
                        <span class="text-3xl font-extrabold text-gray-900">
                            ₹{{ number_format($collectionTotal, 2) }}
                        </span>
                        <span class="ml-2 text-xs text-gray-500">this month</span>
                    </div>
                    <div class="mt-4">
                        <a href="{{ route('reports.index') }}" class="text-emerald-600 hover:text-emerald-500 text-sm font-medium">
                            View collection details &rarr;
                        </a>
                    </div>
                </div>

                <!-- Pending Dues -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border-l-4 border-amber-500">
                    <div class="text-xs font-semibold text-amber-600 uppercase tracking-wider">
                        Pending Dues Invoices
                    </div>
                    <div class="mt-2 flex items-baseline">
                        <span class="text-3xl font-extrabold text-gray-900">
                            {{ $pendingDuesCount }}
                        </span>
                        <span class="ml-2 text-xs text-gray-500">invoices</span>
                    </div>
                    <div class="mt-4">
                        <a href="{{ route('fees.index') }}" class="text-amber-600 hover:text-amber-500 text-sm font-medium">
                            Collect payments &rarr;
                        </a>
                    </div>
                </div>

                <!-- Monthly Expenses -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border-l-4 border-red-500">
                    <div class="text-xs font-semibold text-red-600 uppercase tracking-wider">
                        Monthly Expenses
                    </div>
                    <div class="mt-2 flex items-baseline">
                        <span class="text-3xl font-extrabold text-gray-900">
                            ₹{{ number_format($monthlyExpenses, 2) }}
                        </span>
                        <span class="ml-2 text-xs text-gray-500">this month</span>
                    </div>
                    <div class="mt-4">
                        <a href="{{ route('expenses.index') }}" class="text-red-600 hover:text-red-500 text-sm font-medium">
                            Track expenses &rarr;
                        </a>
                    </div>
                </div>

                <!-- Teacher Attendance Summary -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border-l-4 border-blue-500">
                    <div class="text-xs font-semibold text-blue-600 uppercase tracking-wider">
                        Teacher Attendance
                    </div>
                    <div class="mt-2 flex items-baseline">
                        <span class="text-3xl font-extrabold text-gray-900">
                            {{ $attendanceSummary['present'] }} / {{ $totalActiveTeachers }}
                        </span>
                        <span class="ml-2 text-xs text-gray-500">present today</span>
                    </div>
                    <div class="mt-4">
                        <a href="{{ route('attendance.index') }}" class="text-blue-600 hover:text-blue-500 text-sm font-medium">
                            Manage attendance &rarr;
                        </a>
                    </div>
                </div>
            </div>

            <!-- Attendance Detail breakdown -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-medium text-gray-900 border-b pb-3">
                    Teacher Attendance Summary (Today)
                </h3>
                <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4 mt-4 text-center">
                    <div class="p-3 bg-emerald-50 rounded-lg">
                        <div class="text-2xl font-bold text-emerald-700">{{ $attendanceSummary['present'] }}</div>
                        <div class="text-xs text-emerald-600 font-medium">Present</div>
                    </div>
                    <div class="p-3 bg-amber-50 rounded-lg">
                        <div class="text-2xl font-bold text-amber-700">{{ $attendanceSummary['half_day'] }}</div>
                        <div class="text-xs text-amber-600 font-medium">Half Day</div>
                    </div>
                    <div class="p-3 bg-red-50 rounded-lg">
                        <div class="text-2xl font-bold text-red-700">{{ $attendanceSummary['absent'] }}</div>
                        <div class="text-xs text-red-600 font-medium">Absent</div>
                    </div>
                    <div class="p-3 bg-blue-50 rounded-lg">
                        <div class="text-2xl font-bold text-blue-700">{{ $attendanceSummary['paid_leave'] }}</div>
                        <div class="text-xs text-blue-600 font-medium">Paid Leave</div>
                    </div>
                    <div class="p-3 bg-purple-50 rounded-lg">
                        <div class="text-2xl font-bold text-purple-700">{{ $attendanceSummary['unpaid_leave'] }}</div>
                        <div class="text-xs text-purple-600 font-medium">Unpaid Leave</div>
                    </div>
                    <div class="p-3 bg-gray-100 rounded-lg">
                        <div class="text-2xl font-bold text-gray-700">{{ $attendanceSummary['unmarked'] }}</div>
                        <div class="text-xs text-gray-600 font-medium">Unmarked</div>
                    </div>
                </div>
            </div>

            <!-- Quick Action Links -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-medium text-gray-900 border-b pb-3 mb-4">
                    Quick Actions
                </h3>
                <div class="grid grid-cols-2 md:grid-cols-5 gap-4">
                    <a href="{{ route('students.create') }}" class="flex flex-col items-center justify-center p-4 bg-gray-50 rounded-lg hover:bg-blue-50 hover:text-blue-700 text-center font-semibold text-gray-700 transition duration-150 group">
                        <svg class="h-6 w-6 text-gray-500 group-hover:text-blue-600 mb-2 transition duration-150" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
                        </svg>
                        <span>Admit Student</span>
                    </a>
                    <a href="{{ route('fees.index') }}" class="flex flex-col items-center justify-center p-4 bg-gray-50 rounded-lg hover:bg-emerald-50 hover:text-emerald-700 text-center font-semibold text-gray-700 transition duration-150 group">
                        <svg class="h-6 w-6 text-gray-500 group-hover:text-emerald-600 mb-2 transition duration-150" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
                        </svg>
                        <span>Collect Fees</span>
                    </a>
                    <a href="{{ route('teachers.create') }}" class="flex flex-col items-center justify-center p-4 bg-gray-50 rounded-lg hover:bg-indigo-50 hover:text-indigo-700 text-center font-semibold text-gray-700 transition duration-150 group">
                        <svg class="h-6 w-6 text-gray-500 group-hover:text-indigo-600 mb-2 transition duration-150" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                        </svg>
                        <span>Add Teacher</span>
                    </a>
                    <a href="{{ route('promotion.index') }}" class="flex flex-col items-center justify-center p-4 bg-gray-50 rounded-lg hover:bg-violet-50 hover:text-violet-700 text-center font-semibold text-gray-700 transition duration-150 group">
                        <svg class="h-6 w-6 text-gray-500 group-hover:text-violet-600 mb-2 transition duration-150" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14zm-4 6v-7.5l4-2.222" />
                        </svg>
                        <span>Student Promotion</span>
                    </a>
                    <a href="{{ route('reports.index') }}" class="flex flex-col items-center justify-center p-4 bg-gray-50 rounded-lg hover:bg-amber-50 hover:text-amber-700 text-center font-semibold text-gray-700 transition duration-150 group">
                        <svg class="h-6 w-6 text-gray-500 group-hover:text-amber-600 mb-2 transition duration-150" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                        </svg>
                        <span>Financial Reports</span>
                    </a>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
