<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Adjust Payroll: {{ $payrollRun->teacher->name }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-8 border border-gray-200 space-y-6">
                
                <div class="p-4 bg-gray-50 rounded-lg flex justify-between items-center text-sm border">
                    <div>
                        <span class="text-gray-500 font-medium">Month/Year:</span>
                        <span class="font-semibold text-gray-900 ml-1">
                            {{ Carbon\Carbon::create()->month($payrollRun->month)->format('F') }} {{ $payrollRun->year }}
                        </span>
                    </div>
                    <div>
                        <span class="text-gray-500 font-medium">Status:</span>
                        <span class="px-2 py-0.5 rounded-full text-xs font-semibold bg-gray-100 text-gray-800 uppercase ml-1">
                            {{ $payrollRun->status }}
                        </span>
                    </div>
                </div>

                <form method="POST" action="{{ route('payroll.update', $payrollRun->id) }}" class="space-y-6" x-data="{
                    base: {{ $payrollRun->base_salary }},
                    allowances: {{ $payrollRun->allowances }},
                    deductions: {{ $payrollRun->deductions }},
                    get net() {
                        return parseFloat(this.base || 0) + parseFloat(this.allowances || 0) - parseFloat(this.deductions || 0);
                    }
                }">
                    @csrf
                    @method('PUT')

                    <!-- Base Salary -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700">Base Salary *</label>
                        <div class="mt-1 relative rounded-md shadow-sm">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <span class="text-gray-500 sm:text-sm">₹</span>
                            </div>
                            <input type="number" step="0.01" min="0" name="base_salary" x-model.number="base" required class="pl-7 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm">
                        </div>
                        @error('base_salary') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                    </div>

                    <!-- Allowances & Deductions -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700">Allowances *</label>
                            <div class="mt-1 relative rounded-md shadow-sm">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <span class="text-gray-500 sm:text-sm">₹</span>
                                </div>
                                <input type="number" step="0.01" min="0" name="allowances" x-model.number="allowances" required class="pl-7 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm">
                            </div>
                            @error('allowances') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700">Deductions *</label>
                            <div class="mt-1 relative rounded-md shadow-sm">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <span class="text-gray-500 sm:text-sm">₹</span>
                                </div>
                                <input type="number" step="0.01" min="0" name="deductions" x-model.number="deductions" required class="pl-7 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm">
                            </div>
                            @error('deductions') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <!-- Live Net Salary Recalculation -->
                    <div class="p-4 bg-blue-50 rounded-lg flex justify-between items-center border border-blue-100">
                        <span class="text-sm font-semibold text-blue-900">Estimated Net Salary:</span>
                        <span class="text-xl font-bold text-blue-900" x-text="'$' + net.toFixed(2)"></span>
                    </div>

                    <!-- Actions -->
                    <div class="flex justify-end space-x-3 border-t pt-6">
                        <a href="{{ route('payroll.index', ['month' => $payrollRun->month, 'year' => $payrollRun->year]) }}" class="px-4 py-2 bg-gray-100 text-gray-700 rounded-md hover:bg-gray-200 text-sm font-semibold">
                            Cancel
                        </a>
                        <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 text-sm font-semibold">
                            Update Payroll
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>
</x-app-layout>
