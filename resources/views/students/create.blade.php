<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('New Student Admission') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-8 border border-gray-200">
                <form method="POST" action="{{ route('students.store') }}" class="space-y-6">
                    @csrf

                    <!-- Name & Admission Number -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Full Name *</label>
                            <input type="text" name="name" value="{{ old('name') }}" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm">
                            @error('name') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Admission Number *</label>
                            <input type="text" name="admission_number" value="{{ old('admission_number', $nextAdmissionNumber) }}" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm">
                            @error('admission_number') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <!-- Class & Academic Year -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Class *</label>
                            <select name="class" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm">
                                <option value="">Select Class</option>
                                <option value="LKG" {{ old('class') === 'LKG' ? 'selected' : '' }}>LKG</option>
                                <option value="UKG" {{ old('class') === 'UKG' ? 'selected' : '' }}>UKG</option>
                                <option value="1" {{ old('class') === '1' ? 'selected' : '' }}>1</option>
                                <option value="2" {{ old('class') === '2' ? 'selected' : '' }}>2</option>
                            </select>
                            @error('class') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Academic Year *</label>
                            <input type="text" name="academic_year" value="{{ old('academic_year', '2026-2027') }}" required placeholder="e.g. 2026-2027" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm">
                            @error('academic_year') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <!-- Joining Date -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Joining Date *</label>
                        <input type="date" name="joining_date" value="{{ old('joining_date', date('Y-m-d')) }}" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm">
                        @error('joining_date') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                    </div>

                    <!-- Parent details -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 border-t pt-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Parent / Guardian Name</label>
                            <input type="text" name="parent_name" value="{{ old('parent_name') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm">
                            @error('parent_name') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Parent Phone</label>
                            <input type="text" name="parent_phone" value="{{ old('parent_phone') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm">
                            @error('parent_phone') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <!-- Auto generate invoices checkbox -->
                    <div class="bg-blue-50 p-4 rounded-lg flex items-start space-x-3">
                        <input type="checkbox" name="auto_generate_invoices" id="auto_generate_invoices" value="1" checked class="mt-1 h-4 w-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500">
                        <div>
                            <label for="auto_generate_invoices" class="font-semibold text-sm text-blue-900 block">Auto-generate Fee Invoices</label>
                            <span class="text-xs text-blue-700">If checked, the system will automatically create unpaid invoices for this student based on the defined fee structures for their class and academic year.</span>
                        </div>
                    </div>

                    <!-- Form Actions -->
                    <div class="flex justify-end space-x-3 border-t pt-6">
                        <a href="{{ route('students.index') }}" class="px-4 py-2 bg-gray-100 text-gray-700 rounded-md hover:bg-gray-200 text-sm font-semibold">
                            Cancel
                        </a>
                        <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 text-sm font-semibold">
                            Admit Student
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
