<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Edit Fee Structure') }}
            </h2>
            <a href="{{ route('fee-structures.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-800 border border-transparent rounded-md font-semibold text-xs uppercase tracking-widest transition ease-in-out duration-150 shadow-sm">
                &larr; Cancel
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-8 rounded-lg shadow-sm border border-gray-200">
                <h3 class="text-lg font-bold text-gray-900 mb-6">Modify Fee Structure Details</h3>

                <form method="POST" action="{{ route('fee-structures.update', $feeStructure->id) }}" class="space-y-6">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="class" class="block text-xs font-semibold text-gray-600 uppercase mb-1">Class</label>
                            <select name="class" id="class" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm" required>
                                <option value="LKG" {{ old('class', $feeStructure->class) === 'LKG' ? 'selected' : '' }}>LKG</option>
                                <option value="UKG" {{ old('class', $feeStructure->class) === 'UKG' ? 'selected' : '' }}>UKG</option>
                            </select>
                            @error('class') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label for="academic_year" class="block text-xs font-semibold text-gray-600 uppercase mb-1">Academic Year</label>
                            <input type="text" name="academic_year" id="academic_year" value="{{ old('academic_year', $feeStructure->academic_year) }}" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm" required>
                            @error('academic_year') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="fee_type" class="block text-xs font-semibold text-gray-600 uppercase mb-1">Fee Type</label>
                            <input type="text" name="fee_type" id="fee_type" value="{{ old('fee_type', $feeStructure->fee_type) }}" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm" required>
                            @error('fee_type') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label for="frequency" class="block text-xs font-semibold text-gray-600 uppercase mb-1">Billing Frequency</label>
                            <select name="frequency" id="frequency" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm" required>
                                <option value="quarterly" {{ old('frequency', $feeStructure->frequency) === 'quarterly' ? 'selected' : '' }}>Quarterly (Every 3 Months)</option>
                                <option value="monthly" {{ old('frequency', $feeStructure->frequency) === 'monthly' ? 'selected' : '' }}>Monthly (Every Month)</option>
                                <option value="one_time" {{ old('frequency', $feeStructure->frequency) === 'one_time' ? 'selected' : '' }}>One-Time (On Admission)</option>
                            </select>
                            @error('frequency') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="amount" class="block text-xs font-semibold text-gray-600 uppercase mb-1">Amount (₹)</label>
                            <input type="number" name="amount" id="amount" step="0.01" value="{{ old('amount', $feeStructure->amount) }}" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm" required>
                            @error('amount') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label for="due_date" class="block text-xs font-semibold text-gray-600 uppercase mb-1">Base Due Date</label>
                            <input type="date" name="due_date" id="due_date" value="{{ old('due_date', $feeStructure->due_date ? $feeStructure->due_date->format('Y-m-d') : '') }}" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm" required>
                            @error('due_date') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="flex items-center justify-end space-x-3 pt-4 border-t border-gray-100">
                        <a href="{{ route('fee-structures.index') }}" class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 disabled:opacity-25 transition ease-in-out duration-150">
                            Cancel
                        </a>
                        <button type="submit" class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 active:bg-blue-900 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition ease-in-out duration-150 shadow-sm">
                            Save Changes
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
