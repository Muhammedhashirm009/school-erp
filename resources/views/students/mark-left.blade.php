<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Mark Student as Left: {{ $student->name }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-8 border border-gray-200 space-y-6">
                
                <div class="bg-yellow-50 border-l-4 border-yellow-500 p-4 text-sm text-yellow-800 rounded">
                    <p class="font-semibold">Important Note:</p>
                    <p>Marking a student as 'LEFT' will change their active enrollment status. You can also select future-dated unpaid invoices to cancel them automatically.</p>
                </div>

                <form method="POST" action="{{ route('students.mark-left', $student->id) }}" class="space-y-6">
                    @csrf

                    <!-- Reason for leaving -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Reason for Leaving *</label>
                        <textarea name="left_reason" required placeholder="Provide reason (e.g. Relocating, Joined other school, completed course)" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-red-500 focus:ring-red-500 text-sm" rows="3">{{ old('left_reason') }}</textarea>
                        @error('left_reason') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                    </div>

                    <!-- Future Invoices Checklist -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 uppercase mb-2">Future-Dated Unpaid Invoices</label>
                        
                        @if(count($futureInvoices) > 0)
                            <p class="text-xs text-gray-500 mb-3">Select the unpaid invoices due in the future that you want to CANCEL:</p>
                            
                            <div class="border rounded-md divide-y divide-gray-200 bg-gray-50">
                                @foreach($futureInvoices as $inv)
                                    <div class="flex items-start p-4 space-x-3">
                                        <input type="checkbox" name="cancel_invoices[]" value="{{ $inv->id }}" id="inv_{{ $inv->id }}" checked class="mt-1 h-4 w-4 text-red-600 border-gray-300 rounded focus:ring-red-500">
                                        <div class="text-sm">
                                            <label for="inv_{{ $inv->id }}" class="font-semibold text-gray-900 block">
                                                Invoice #{{ $inv->id }} - {{ $inv->fee_type }}
                                            </label>
                                            <span class="text-xs text-gray-500 block">
                                                Due: {{ $inv->due_date->format('M d, Y') }} | Amount: ₹{{ number_format($inv->amount, 2) }} (Paid: ₹{{ number_format($inv->paid_amount, 2) }})
                                            </span>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="p-4 bg-gray-50 text-gray-500 text-center rounded border italic text-sm">
                                No future-dated unpaid invoices found for this student.
                            </div>
                        @endif
                    </div>

                    <!-- Actions -->
                    <div class="flex justify-end space-x-3 border-t pt-6">
                        <a href="{{ route('students.show', $student->id) }}" class="px-4 py-2 bg-gray-100 text-gray-700 rounded-md hover:bg-gray-200 text-sm font-semibold">
                            Cancel
                        </a>
                        <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded-md hover:bg-red-700 text-sm font-semibold">
                            Confirm Mark as Left
                        </button>
                    </div>

                </form>

            </div>
        </div>
    </div>
</x-app-layout>
