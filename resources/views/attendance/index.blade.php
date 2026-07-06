<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Teacher Attendance') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            @if(session('success'))
                <div class="p-4 bg-green-100 text-green-700 rounded-lg">
                    {{ session('success') }}
                </div>
            @endif

            <!-- Date Selector -->
            <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200">
                <form method="GET" action="{{ route('attendance.index') }}" class="flex items-center space-x-4">
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 uppercase mb-1">Select Date</label>
                        <input type="date" name="date" value="{{ $dateStr }}" max="{{ date('Y-m-d') }}" onchange="this.form.submit()" class="rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm">
                    </div>
                    <div class="pt-5 text-sm text-gray-500">
                        Showing attendance sheet for: <span class="font-semibold text-gray-900">{{ Carbon\Carbon::parse($dateStr)->format('F d, Y (l)') }}</span>
                    </div>
                </form>
            </div>

            <!-- Attendance Sheet Form -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border border-gray-200">
                <form method="POST" action="{{ route('attendance.store') }}">
                    @csrf
                    <input type="hidden" name="date" value="{{ $dateStr }}">

                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-gray-50 border-b border-gray-200 text-xs font-semibold text-gray-600 uppercase">
                                    <th class="p-4 w-1/4">Teacher Name</th>
                                    <th class="p-4 w-1/3 text-center">Attendance Status</th>
                                    <th class="p-4">Remarks</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 text-sm text-gray-700">
                                @forelse($activeTeachers as $teacher)
                                    @php
                                        // Retrieve status if already saved for this teacher and date
                                        $savedAtt = $attendances->get($teacher->id);
                                        $currentStatus = $savedAtt ? $savedAtt->status : 'present';
                                        $currentRemarks = $savedAtt ? $savedAtt->remarks : '';
                                    @endphp
                                    <tr class="hover:bg-gray-50">
                                        <td class="p-4">
                                            <div class="font-semibold text-gray-900">{{ $teacher->name }}</div>
                                            <div class="text-xs text-gray-500">{{ $teacher->designation }}</div>
                                        </td>
                                        <td class="p-4 text-center">
                                            <div class="flex items-center justify-center space-x-3">
                                                <!-- Present -->
                                                <label class="flex items-center space-x-1 cursor-pointer">
                                                    <input type="radio" name="attendance[{{ $teacher->id }}][status]" value="present" {{ $currentStatus === 'present' ? 'checked' : '' }} class="text-green-600 focus:ring-green-500">
                                                    <span class="text-xs font-medium text-green-800 bg-green-50 px-2 py-0.5 rounded border border-green-200">Present</span>
                                                </label>
                                                
                                                <!-- Half Day -->
                                                <label class="flex items-center space-x-1 cursor-pointer">
                                                    <input type="radio" name="attendance[{{ $teacher->id }}][status]" value="half_day" {{ $currentStatus === 'half_day' ? 'checked' : '' }} class="text-yellow-600 focus:ring-yellow-500">
                                                    <span class="text-xs font-medium text-yellow-800 bg-yellow-50 px-2 py-0.5 rounded border border-yellow-200 font-semibold">Half Day</span>
                                                </label>

                                                <!-- Absent -->
                                                <label class="flex items-center space-x-1 cursor-pointer">
                                                    <input type="radio" name="attendance[{{ $teacher->id }}][status]" value="absent" {{ $currentStatus === 'absent' ? 'checked' : '' }} class="text-red-600 focus:ring-red-500">
                                                    <span class="text-xs font-medium text-red-800 bg-red-50 px-2 py-0.5 rounded border border-red-200">Absent</span>
                                                </label>

                                                <!-- Paid Leave -->
                                                <label class="flex items-center space-x-1 cursor-pointer">
                                                    <input type="radio" name="attendance[{{ $teacher->id }}][status]" value="paid_leave" {{ $currentStatus === 'paid_leave' ? 'checked' : '' }} class="text-blue-600 focus:ring-blue-500">
                                                    <span class="text-xs font-medium text-blue-800 bg-blue-50 px-2 py-0.5 rounded border border-blue-200">Paid Leave</span>
                                                </label>

                                                <!-- Unpaid Leave -->
                                                <label class="flex items-center space-x-1 cursor-pointer">
                                                    <input type="radio" name="attendance[{{ $teacher->id }}][status]" value="unpaid_leave" {{ $currentStatus === 'unpaid_leave' ? 'checked' : '' }} class="text-purple-600 focus:ring-purple-500">
                                                    <span class="text-xs font-medium text-purple-800 bg-purple-50 px-2 py-0.5 rounded border border-purple-200">Unpaid Leave</span>
                                                </label>
                                            </div>
                                        </td>
                                        <td class="p-4">
                                            <input type="text" name="attendance[{{ $teacher->id }}][remarks]" value="{{ old("attendance.{$teacher->id}.remarks", $currentRemarks) }}" placeholder="e.g. Late, Sick leave, Personal work" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-xs py-1">
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="p-8 text-center text-gray-500">
                                            No active teachers found to record attendance.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Submit Section -->
                    @if(count($activeTeachers) > 0)
                        <div class="p-6 bg-gray-50 border-t border-gray-200 flex justify-end">
                            <button type="submit" class="px-6 py-2.5 bg-blue-600 text-white font-semibold rounded-md hover:bg-blue-700 text-sm shadow-sm">
                                Save Attendance Sheet
                            </button>
                        </div>
                    @endif

                </form>
            </div>

        </div>
    </div>
</x-app-layout>
