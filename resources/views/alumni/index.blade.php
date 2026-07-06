<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Alumni & Former Students Directory') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <!-- Search & Filters -->
            <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200">
                <form method="GET" action="{{ route('alumni.index') }}" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 uppercase mb-1">Search</label>
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Name or Admission No." class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 uppercase mb-1">Status</label>
                        <select name="status" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm">
                            <option value="">All Left/Graduated</option>
                            <option value="left" {{ request('status') === 'left' ? 'selected' : '' }}>Left</option>
                            <option value="graduated" {{ request('status') === 'graduated' ? 'selected' : '' }}>Graduated</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 uppercase mb-1">Academic Year</label>
                        <select name="academic_year" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm">
                            <option value="">All Academic Years</option>
                            @foreach($academicYears as $year)
                                <option value="{{ $year }}" {{ request('academic_year') === $year ? 'selected' : '' }}>{{ $year }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="flex items-end space-x-2">
                        <button type="submit" class="w-full px-4 py-2 bg-gray-800 text-white rounded-md hover:bg-gray-700 text-sm font-semibold">
                            Filter
                        </button>
                        <a href="{{ route('alumni.index') }}" class="w-full px-4 py-2 bg-gray-200 text-gray-700 text-center rounded-md hover:bg-gray-300 text-sm font-semibold">
                            Reset
                        </a>
                    </div>
                </form>
            </div>

            <!-- Alumni Directory Table -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border border-gray-200">
                <div class="p-6 bg-gray-50 border-b border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-800">Inactive Students Directory</h3>
                    <p class="text-xs text-gray-500 mt-1">Read-only historical logs of former pupils.</p>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-gray-100 border-b border-gray-200 text-xs font-semibold text-gray-600 uppercase">
                                <th class="p-4">Name</th>
                                <th class="p-4">Admission No.</th>
                                <th class="p-4">Last Class</th>
                                <th class="p-4">Academic Year</th>
                                <th class="p-4">Status</th>
                                <th class="p-4">Leaving Date</th>
                                <th class="p-4">Leaving Reason</th>
                                <th class="p-4 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 text-sm text-gray-700">
                            @forelse($students as $student)
                                <tr class="hover:bg-gray-50 bg-gray-50/50">
                                    <td class="p-4 font-semibold text-gray-900">{{ $student->name }}</td>
                                    <td class="p-4 font-mono">{{ $student->admission_number }}</td>
                                    <td class="p-4">{{ $student->class }}</td>
                                    <td class="p-4">{{ $student->academic_year }}</td>
                                    <td class="p-4">
                                        <span class="px-2 py-0.5 rounded-full text-xs font-semibold 
                                            @if($student->status === 'graduated') bg-blue-100 text-blue-800
                                            @else bg-red-100 text-red-800 @endif">
                                            {{ strtoupper($student->status) }}
                                        </span>
                                    </td>
                                    <td class="p-4">
                                        {{ $student->left_at ? $student->left_at->format('M d, Y') : '-' }}
                                    </td>
                                    <td class="p-4 text-xs text-gray-500 max-w-xs truncate" title="{{ $student->left_reason }}">
                                        {{ $student->left_reason ?? 'Graduated / Course Completion' }}
                                    </td>
                                    <td class="p-4 text-right">
                                        <a href="{{ route('students.show', $student->id) }}" class="text-blue-600 hover:text-blue-900 font-semibold text-xs uppercase tracking-wider">
                                            View Ledger
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="p-8 text-center text-gray-500">
                                        No alumni/former student records found.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                @if($students->hasPages())
                    <div class="p-4 border-t border-gray-200">
                        {{ $students->links() }}
                    </div>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>
