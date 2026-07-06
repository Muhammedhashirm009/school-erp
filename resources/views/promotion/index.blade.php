<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Student Promotion & Graduation') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            @if(session('success'))
                <div class="p-4 bg-green-100 text-green-700 rounded-lg">
                    {{ session('success') }}
                </div>
            @endif

            <!-- Promotion Flow Selector -->
            <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200">
                <form method="GET" action="{{ route('promotion.index') }}" class="flex items-center space-x-6">
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 uppercase mb-1">Select Promotion Flow</label>
                        <select name="flow" onchange="this.form.submit()" class="rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm">
                            <option value="lkg_to_ukg" {{ $flow === 'lkg_to_ukg' ? 'selected' : '' }}>LKG &rarr; UKG</option>
                            <option value="ukg_to_graduated" {{ $flow === 'ukg_to_graduated' ? 'selected' : '' }}>UKG &rarr; Graduated (Alumni)</option>
                        </select>
                    </div>
                    <div class="pt-5 text-sm text-gray-500">
                        Listing active students in class: <span class="font-semibold text-gray-900">{{ $class }}</span>
                    </div>
                </form>
            </div>

            <!-- Promotion Checklist Form -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border border-gray-200" x-data="{
                studentIds: @js($students->pluck('id')),
                selected: @js($students->pluck('id')),
                get allChecked() {
                    return this.selected.length === this.studentIds.length;
                },
                toggleAll() {
                    if (this.allChecked) {
                        this.selected = [];
                    } else {
                        this.selected = [...this.studentIds];
                    }
                }
            }">
                <div class="p-6 bg-gray-50 border-b border-gray-200 flex justify-between items-center">
                    <div>
                        <h3 class="text-lg font-semibold text-gray-800">
                            @if($flow === 'lkg_to_ukg') Promote LKG to UKG @else Graduate UKG Students @endif
                        </h3>
                        <p class="text-xs text-gray-500 mt-1">Uncheck students you wish to exclude from this promotion batch.</p>
                    </div>
                </div>

                <form method="POST" action="{{ route('promotion.promote') }}" class="p-6 space-y-6">
                    @csrf
                    <input type="hidden" name="flow" value="{{ $flow }}">

                    <!-- Next Academic Year input -->
                    <div class="max-w-xs">
                        <label class="block text-sm font-semibold text-gray-700">Target Academic Year *</label>
                        <input type="text" name="next_academic_year" value="{{ old('next_academic_year', '2027-2028') }}" required placeholder="e.g. 2027-2028" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm">
                        <p class="text-xs text-gray-400 mt-1">Specify the academic year for the promoted/graduated status.</p>
                        @error('next_academic_year') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                    </div>

                    <!-- Checklist Table -->
                    <div class="overflow-x-auto border rounded-lg">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-gray-100 border-b border-gray-200 text-xs font-semibold text-gray-600 uppercase">
                                    <th class="p-4 w-12 text-center">
                                        <input type="checkbox" @click="toggleAll" :checked="allChecked" class="h-4 w-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500 cursor-pointer">
                                    </th>
                                    <th class="p-4">Student Name</th>
                                    <th class="p-4">Admission No.</th>
                                    <th class="p-4">Current Class</th>
                                    <th class="p-4">Current Academic Year</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 text-sm text-gray-700">
                                @forelse($students as $student)
                                    <tr class="hover:bg-gray-50">
                                        <td class="p-4 text-center">
                                            <input type="checkbox" name="student_ids[]" value="{{ $student->id }}" x-model="selected" class="h-4 w-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500 cursor-pointer">
                                        </td>
                                        <td class="p-4 font-semibold text-gray-900">{{ $student->name }}</td>
                                        <td class="p-4">{{ $student->admission_number }}</td>
                                        <td class="p-4">{{ $student->class }}</td>
                                        <td class="p-4">{{ $student->academic_year }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="p-8 text-center text-gray-500">
                                            No active students in class {{ $class }} to promote.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Confirmation action -->
                    @if(count($students) > 0)
                        <div class="flex justify-end space-x-3 border-t pt-6">
                            <span class="text-sm text-gray-500 self-center" x-text="selected.length + ' student(s) selected'"></span>
                            <button type="submit" class="px-6 py-2 bg-blue-600 text-white font-semibold rounded-md hover:bg-blue-700 text-sm shadow-sm" onclick="return confirm('Are you sure you want to promote/graduate the selected students? This will change their class/status and log histories.');">
                                Promote Selected Students
                            </button>
                        </div>
                    @endif

                </form>
            </div>

        </div>
    </div>
</x-app-layout>
