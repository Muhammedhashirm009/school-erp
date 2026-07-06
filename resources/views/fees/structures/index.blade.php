<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Manage Fee Structures') }}
            </h2>
            <a href="{{ route('fees.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-800 border border-transparent rounded-md font-semibold text-xs uppercase tracking-widest transition ease-in-out duration-150 shadow-sm">
                &larr; Back to Fees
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
            @if(session('error'))
                <div class="p-4 bg-red-100 text-red-700 rounded-lg">
                    {{ session('error') }}
                </div>
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Add Fee Structure Form -->
                <div class="lg:col-span-1">
                    <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200 sticky top-6">
                        <h3 class="text-lg font-bold text-gray-900 mb-4">Add Fee Structure</h3>
                        <p class="text-xs text-gray-500 mb-4">Define a new fee component for LKG or UKG. Once defined, the fee generator can automatically bill active students.</p>

                        <form method="POST" action="{{ route('fee-structures.store') }}" class="space-y-4">
                            @csrf

                            <div>
                                <label for="class" class="block text-xs font-semibold text-gray-600 uppercase mb-1">Class</label>
                                <select name="class" id="class" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm" required>
                                    <option value="LKG" {{ old('class') === 'LKG' ? 'selected' : '' }}>LKG</option>
                                    <option value="UKG" {{ old('class') === 'UKG' ? 'selected' : '' }}>UKG</option>
                                </select>
                                @error('class') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                            </div>

                            <div>
                                <label for="academic_year" class="block text-xs font-semibold text-gray-600 uppercase mb-1">Academic Year</label>
                                <input type="text" name="academic_year" id="academic_year" value="{{ old('academic_year', '2026-2027') }}" placeholder="e.g. 2026-2027" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm" required>
                                @error('academic_year') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                            </div>

                            <div>
                                <label for="fee_type" class="block text-xs font-semibold text-gray-600 uppercase mb-1">Fee Type</label>
                                <input type="text" name="fee_type" id="fee_type" value="{{ old('fee_type') }}" placeholder="e.g. Tuition, Transport, Admission" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm" required>
                                @error('fee_type') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                            </div>

                            <div>
                                <label for="frequency" class="block text-xs font-semibold text-gray-600 uppercase mb-1">Billing Frequency</label>
                                <select name="frequency" id="frequency" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm" required>
                                    <option value="quarterly" {{ old('frequency') === 'quarterly' ? 'selected' : '' }}>Quarterly (Every 3 Months)</option>
                                    <option value="monthly" {{ old('frequency') === 'monthly' ? 'selected' : '' }}>Monthly (Every Month)</option>
                                    <option value="one_time" {{ old('frequency') === 'one_time' ? 'selected' : '' }}>One-Time (On Admission)</option>
                                </select>
                                @error('frequency') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                            </div>

                            <div>
                                <label for="amount" class="block text-xs font-semibold text-gray-600 uppercase mb-1">Amount (₹)</label>
                                <input type="number" name="amount" id="amount" step="0.01" value="{{ old('amount') }}" placeholder="e.g. 1500" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm" required>
                                @error('amount') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                            </div>

                            <div>
                                <label for="due_date" class="block text-xs font-semibold text-gray-600 uppercase mb-1">Base Due Date</label>
                                <input type="date" name="due_date" id="due_date" value="{{ old('due_date') }}" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm" required>
                                <p class="text-[10px] text-gray-400 mt-1">This sets the initial due date. Subsequent cycles will automatically shift forward based on the selected frequency.</p>
                                @error('due_date') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                            </div>

                            <button type="submit" class="w-full inline-flex justify-center items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 active:bg-blue-900 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition ease-in-out duration-150 shadow-sm">
                                Create Structure
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Existing Fee Structures Grouped -->
                <div class="lg:col-span-2 space-y-6">
                    @forelse(['LKG', 'UKG'] as $classGroup)
                        <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
                            <div class="bg-gray-50 px-6 py-4 border-b border-gray-200">
                                <h4 class="font-bold text-lg text-gray-800">{{ $classGroup }} Fee Structures</h4>
                            </div>
                            
                            <div class="p-6">
                                @if(isset($groupedStructures[$classGroup]) && count($groupedStructures[$classGroup]) > 0)
                                    <div class="overflow-x-auto">
                                        <table class="w-full text-left text-sm border-collapse">
                                            <thead>
                                                <tr class="border-b border-gray-200 text-gray-500 font-semibold uppercase text-xs">
                                                    <th class="pb-3">Academic Year</th>
                                                    <th class="pb-3">Fee Type</th>
                                                    <th class="pb-3">Frequency</th>
                                                    <th class="pb-3">Amount</th>
                                                    <th class="pb-3">Due Date</th>
                                                    <th class="pb-3 text-right">Actions</th>
                                                </tr>
                                            </thead>
                                            <tbody class="divide-y divide-gray-100">
                                                @foreach($groupedStructures[$classGroup] as $structure)
                                                    <tr>
                                                        <td class="py-3 font-semibold text-gray-700">{{ $structure->academic_year }}</td>
                                                        <td class="py-3">{{ $structure->fee_type }}</td>
                                                        <td class="py-3">
                                                            <span class="px-2 py-0.5 rounded-full text-xs font-semibold 
                                                                @if($structure->frequency === 'one_time') bg-blue-100 text-blue-800
                                                                @elseif($structure->frequency === 'monthly') bg-purple-100 text-purple-800
                                                                @else bg-gray-100 text-gray-800 @endif">
                                                                {{ $structure->frequency === 'one_time' ? 'One-Time' : ($structure->frequency === 'monthly' ? 'Monthly' : 'Quarterly') }}
                                                            </span>
                                                        </td>
                                                        <td class="py-3 font-semibold text-blue-700">₹{{ number_format($structure->amount, 2) }}</td>
                                                        <td class="py-3 text-gray-500">{{ $structure->due_date->format('M d, Y') }}</td>
                                                        <td class="py-3 text-right space-x-2">
                                                            <a href="{{ route('fee-structures.edit', $structure->id) }}" class="text-xs bg-gray-100 text-gray-700 px-2 py-1 rounded hover:bg-gray-200 font-medium inline-block">
                                                                Edit
                                                            </a>
                                                            <form method="POST" action="{{ route('fee-structures.destroy', $structure->id) }}" class="inline-block" onsubmit="return confirm('Are you sure you want to delete this structure?')">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="submit" class="text-xs bg-red-50 text-red-600 px-2 py-1 rounded hover:bg-red-100 font-medium">
                                                                    Delete
                                                                </button>
                                                            </form>
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                @else
                                    <p class="text-gray-500 text-sm italic">No fee structures defined for {{ $classGroup }} yet.</p>
                                @endif
                            </div>
                        </div>
                    @empty
                    @endforelse
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
