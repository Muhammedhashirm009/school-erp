<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Students Directory') }}
            </h2>
            <a href="{{ route('students.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 text-sm font-semibold">
                + Add Student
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

            <!-- Search & Filters -->
            <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200">
                <form method="GET" action="{{ route('students.index') }}" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 uppercase mb-1">Search</label>
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Name or Admission No." class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 uppercase mb-1">Class</label>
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
                        <label class="block text-xs font-semibold text-gray-600 uppercase mb-1">Status</label>
                        <select name="status" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm">
                            <option value="active" {{ request('status', 'active') === 'active' ? 'selected' : '' }}>Active</option>
                            <option value="left" {{ request('status') === 'left' ? 'selected' : '' }}>Left</option>
                            <option value="graduated" {{ request('status') === 'graduated' ? 'selected' : '' }}>Graduated</option>
                        </select>
                    </div>
                    <div class="flex items-end space-x-2">
                        <button type="submit" class="w-full px-4 py-2 bg-gray-800 text-white rounded-md hover:bg-gray-700 text-sm font-semibold">
                            Apply Filters
                        </button>
                        <a href="{{ route('students.index') }}" class="w-full px-4 py-2 bg-gray-200 text-gray-700 text-center rounded-md hover:bg-gray-300 text-sm font-semibold">
                            Reset
                        </a>
                    </div>
                </form>
            </div>

            <!-- Students List -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border border-gray-200">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-gray-50 border-b border-gray-200 text-xs font-semibold text-gray-600 uppercase">
                                <th class="p-4">Name</th>
                                <th class="p-4">Admission No.</th>
                                <th class="p-4">Class</th>
                                <th class="p-4">Academic Year</th>
                                <th class="p-4">Parent Name</th>
                                <th class="p-4">Status</th>
                                <th class="p-4 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 text-sm text-gray-700">
                            @forelse($students as $student)
                                <tr class="hover:bg-gray-50">
                                    <td class="p-4 font-semibold text-gray-900">{{ $student->name }}</td>
                                    <td class="p-4">{{ $student->admission_number }}</td>
                                    <td class="p-4">{{ $student->class }}</td>
                                    <td class="p-4">{{ $student->academic_year }}</td>
                                    <td class="p-4">{{ $student->parent_name ?? 'N/A' }}</td>
                                    <td class="p-4">
                                        <span class="px-2 py-1 rounded-full text-xs font-semibold 
                                            @if($student->status === 'active') bg-green-100 text-green-800
                                            @elseif($student->status === 'left') bg-red-100 text-red-800
                                            @else bg-blue-100 text-blue-800 @endif">
                                            {{ strtoupper($student->status) }}
                                        </span>
                                    </td>
                                    <td class="p-4 text-right space-x-2">
                                        <a href="{{ route('students.show', $student->id) }}" class="text-blue-600 hover:text-blue-900 font-semibold">
                                            Ledger & Profile
                                        </a>
                                        <a href="{{ route('students.edit', $student->id) }}" class="text-gray-600 hover:text-gray-900 font-semibold">
                                            Edit
                                        </a>
                                        @can('delete-record')
                                            <form method="POST" action="{{ route('students.destroy', $student->id) }}" class="inline-block" onsubmit="return confirm('Are you sure you want to permanently delete this student record?');">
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
                                    <td colspan="7" class="p-8 text-center text-gray-500">
                                        No students found matching current filters.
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
