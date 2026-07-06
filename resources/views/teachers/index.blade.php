<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Teachers Directory') }}
            </h2>
            <a href="{{ route('teachers.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 text-sm font-semibold">
                + Add Teacher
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

            <!-- Teachers List -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border border-gray-200">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-gray-50 border-b border-gray-200 text-xs font-semibold text-gray-600 uppercase">
                                <th class="p-4">Name</th>
                                <th class="p-4">Designation</th>
                                <th class="p-4">Email</th>
                                <th class="p-4">Phone</th>
                                <th class="p-4">Joining Date</th>
                                <th class="p-4">Salary</th>
                                <th class="p-4">Status</th>
                                <th class="p-4 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 text-sm text-gray-700">
                            @forelse($teachers as $teacher)
                                <tr class="hover:bg-gray-50">
                                    <td class="p-4 font-semibold text-gray-900">{{ $teacher->name }}</td>
                                    <td class="p-4">{{ $teacher->designation }}</td>
                                    <td class="p-4">{{ $teacher->email }}</td>
                                    <td class="p-4">{{ $teacher->phone ?? 'N/A' }}</td>
                                    <td class="p-4">{{ $teacher->joining_date->format('M d, Y') }}</td>
                                    <td class="p-4">₹{{ number_format($teacher->salary, 2) }}</td>
                                    <td class="p-4">
                                        <span class="px-2 py-1 rounded-full text-xs font-semibold 
                                            @if($teacher->status === 'active') bg-green-100 text-green-800
                                            @else bg-gray-100 text-gray-800 @endif">
                                            {{ strtoupper($teacher->status) }}
                                        </span>
                                    </td>
                                    <td class="p-4 text-right space-x-2">
                                        <a href="{{ route('teachers.edit', $teacher->id) }}" class="text-gray-600 hover:text-gray-900 font-semibold">
                                            Edit
                                        </a>
                                        @can('delete-record')
                                            <form method="POST" action="{{ route('teachers.destroy', $teacher->id) }}" class="inline-block" onsubmit="return confirm('Are you sure you want to permanently delete this teacher record?');">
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
                                    <td colspan="8" class="p-8 text-center text-gray-500">
                                        No teachers registered yet.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                @if($teachers->hasPages())
                    <div class="p-4 border-t border-gray-200">
                        {{ $teachers->links() }}
                    </div>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>
