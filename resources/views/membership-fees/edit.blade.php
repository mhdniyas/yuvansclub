<x-app-layout>
    @section('page-title', 'Edit Payment Record')

    @section('content')
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <nav class="flex" aria-label="Breadcrumb">
                        <ol role="list" class="flex items-center space-x-2">
                            <li>
                                <div>
                                    <a href="{{ route('membership-fees.index') }}" class="text-sm font-medium text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-300">
                                        Membership Fees
                                    </a>
                                </div>
                            </li>
                            <li>
                                <div class="flex items-center">
                                    <svg class="h-5 w-5 text-gray-400" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd" />
                                    </svg>
                                    <a href="{{ route('membership-fees.show', $fee) }}" class="ml-2 text-sm font-medium text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-300">
                                        Payment Details
                                    </a>
                                </div>
                            </li>
                            <li>
                                <div class="flex items-center">
                                    <svg class="h-5 w-5 text-gray-400" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd" />
                                    </svg>
                                    <span class="ml-2 text-sm font-medium text-gray-500 dark:text-gray-400">
                                        Edit
                                    </span>
                                </div>
                            </li>
                        </ol>
                    </nav>
                    <h2 class="mt-2 text-2xl font-bold text-gray-900 dark:text-gray-100">
                        Edit Payment Record
                    </h2>
                </div>
                <div class="mt-4 sm:mt-0">
                    <a href="{{ route('membership-fees.show', $fee) }}" class="inline-flex items-center px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm text-sm font-medium text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-800 hover:bg-gray-50 dark:hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                        <svg class="-ml-1 mr-2 h-5 w-5 text-gray-500 dark:text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                        </svg>
                        Back to Details
                    </a>
                </div>
            </div>

            <div class="bg-white dark:bg-gray-800 shadow-sm rounded-lg overflow-hidden">
                <form action="{{ route('membership-fees.update', $fee) }}" method="POST" class="divide-y divide-gray-200 dark:divide-gray-700">
                    @csrf
                    @method('PATCH')
                    
                    <!-- Payment Information -->
                    <div class="p-6 space-y-6">
                        <div>
                            <h3 class="text-lg font-medium leading-6 text-gray-900 dark:text-gray-100">Payment Information</h3>
                            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Update the payment record details.</p>
                        </div>

                        <div class="grid grid-cols-1 gap-y-6 sm:grid-cols-6 sm:gap-x-6">
                            @if(auth()->user()->isAdmin())
                                <div class="sm:col-span-6">
                                    <label for="member_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                        Member<span class="text-red-500">*</span>
                                    </label>
                                    <div class="mt-1">
                                        <select id="member_id" name="member_id" class="shadow-sm focus:ring-blue-500 focus:border-blue-500 block w-full sm:text-sm border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 rounded-md" required>
                                            <option value="">Select a member</option>
                                            @foreach(App\Models\Member::orderBy('name')->get() as $member)
                                                <option value="{{ $member->id }}" {{ old('member_id', $fee->member_id) == $member->id ? 'selected' : '' }}>
                                                    {{ $member->name }} ({{ $member->mobile }})
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    @error('member_id')
                                        <p class="mt-2 text-sm text-red-600 dark:text-red-500">{{ $message }}</p>
                                    @enderror
                                </div>
                            @else
                                <input type="hidden" name="member_id" value="{{ $fee->member_id }}">
                            @endif
                            
                            <div class="sm:col-span-3">
                                <label for="month" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                    Month<span class="text-red-500">*</span>
                                </label>
                                <div class="mt-1">
                                    <select id="month" name="month" class="shadow-sm focus:ring-blue-500 focus:border-blue-500 block w-full sm:text-sm border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 rounded-md" required>
                                        @foreach (['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'] as $index => $month)
                                            <option value="{{ $index + 1 }}" {{ old('month', $fee->month) == $index + 1 ? 'selected' : '' }}>
                                                {{ $month }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                @error('month')
                                    <p class="mt-2 text-sm text-red-600 dark:text-red-500">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="sm:col-span-3">
                                <label for="year" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                    Year<span class="text-red-500">*</span>
                                </label>
                                <div class="mt-1">
                                    <select id="year" name="year" class="shadow-sm focus:ring-blue-500 focus:border-blue-500 block w-full sm:text-sm border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 rounded-md" required>
                                        @for ($i = date('Y'); $i >= date('Y') - 5; $i--)
                                            <option value="{{ $i }}" {{ old('year', $fee->year) == $i ? 'selected' : '' }}>{{ $i }}</option>
                                        @endfor
                                    </select>
                                </div>
                                @error('year')
                                    <p class="mt-2 text-sm text-red-600 dark:text-red-500">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="sm:col-span-3">
                                <label for="amount" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                    Amount (₹)<span class="text-red-500">*</span>
                                </label>
                                <div class="mt-1 relative rounded-md shadow-sm">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <span class="text-gray-500 dark:text-gray-400 sm:text-sm">₹</span>
                                    </div>
                                    <input type="number" name="amount" id="amount" value="{{ old('amount', $fee->amount) }}" min="0" step="1" class="pl-7 focus:ring-blue-500 focus:border-blue-500 block w-full sm:text-sm border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 rounded-md" required>
                                </div>
                                @error('amount')
                                    <p class="mt-2 text-sm text-red-600 dark:text-red-500">{{ $message }}</p>
                                @enderror
                            </div>

                            <div x-data="{ isPaid: '{{ old('status', $fee->status) }}' === 'paid' }" class="sm:col-span-3">
                                <label for="status" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                    Status<span class="text-red-500">*</span>
                                </label>
                                <div class="mt-1">
                                    <select id="status" name="status" x-model="isPaid" class="shadow-sm focus:ring-blue-500 focus:border-blue-500 block w-full sm:text-sm border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 rounded-md" required>
                                        <option value="pending" {{ old('status', $fee->status) === 'pending' ? 'selected' : '' }}>Pending</option>
                                        <option value="paid" {{ old('status', $fee->status) === 'paid' ? 'selected' : '' }}>Paid</option>
                                        @if(auth()->user()->isAdmin())
                                        <option value="overdue" {{ old('status', $fee->status) === 'overdue' ? 'selected' : '' }}>Overdue</option>
                                        @endif
                                    </select>
                                </div>
                                @error('status')
                                    <p class="mt-2 text-sm text-red-600 dark:text-red-500">{{ $message }}</p>
                                @enderror
                            </div>

                            <div x-show="isPaid === 'paid'" class="sm:col-span-3">
                                <label for="payment_date" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                    Payment Date
                                </label>
                                <div class="mt-1">
                                    <input type="date" name="payment_date" id="payment_date" value="{{ old('payment_date', $fee->payment_date ? date('Y-m-d', strtotime($fee->payment_date)) : date('Y-m-d')) }}" class="shadow-sm focus:ring-blue-500 focus:border-blue-500 block w-full sm:text-sm border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 rounded-md">
                                </div>
                                @error('payment_date')
                                    <p class="mt-2 text-sm text-red-600 dark:text-red-500">{{ $message }}</p>
                                @enderror
                            </div>

                            <div x-show="isPaid === 'paid'" class="sm:col-span-3">
                                <label for="payment_method" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                    Payment Method
                                </label>
                                <div class="mt-1">
                                    <select id="payment_method" name="payment_method" class="shadow-sm focus:ring-blue-500 focus:border-blue-500 block w-full sm:text-sm border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 rounded-md">
                                        <option value="">Select a payment method</option>
                                        <option value="Cash" {{ old('payment_method', $fee->payment_method) === 'Cash' ? 'selected' : '' }}>Cash</option>
                                        <option value="UPI" {{ old('payment_method', $fee->payment_method) === 'UPI' ? 'selected' : '' }}>UPI</option>
                                        <option value="Bank Transfer" {{ old('payment_method', $fee->payment_method) === 'Bank Transfer' ? 'selected' : '' }}>Bank Transfer</option>
                                        <option value="Check" {{ old('payment_method', $fee->payment_method) === 'Check' ? 'selected' : '' }}>Check</option>
                                        <option value="Other" {{ old('payment_method', $fee->payment_method) === 'Other' ? 'selected' : '' }}>Other</option>
                                    </select>
                                </div>
                                @error('payment_method')
                                    <p class="mt-2 text-sm text-red-600 dark:text-red-500">{{ $message }}</p>
                                @enderror
                            </div>

                            <div x-show="isPaid === 'paid'" class="sm:col-span-3">
                                <label for="transaction_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                    Transaction ID/Reference
                                </label>
                                <div class="mt-1">
                                    <input type="text" name="transaction_id" id="transaction_id" value="{{ old('transaction_id', $fee->transaction_id) }}" class="shadow-sm focus:ring-blue-500 focus:border-blue-500 block w-full sm:text-sm border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 rounded-md">
                                </div>
                                @error('transaction_id')
                                    <p class="mt-2 text-sm text-red-600 dark:text-red-500">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="sm:col-span-6">
                                <label for="notes" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                    Notes
                                </label>
                                <div class="mt-1">
                                    <textarea id="notes" name="notes" rows="3" class="shadow-sm focus:ring-blue-500 focus:border-blue-500 block w-full sm:text-sm border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 rounded-md">{{ old('notes', $fee->notes) }}</textarea>
                                </div>
                                <p class="mt-2 text-xs text-gray-500 dark:text-gray-400">Any additional information about this payment</p>
                                @error('notes')
                                    <p class="mt-2 text-sm text-red-600 dark:text-red-500">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Form Actions -->
                    <div class="px-6 py-4 bg-gray-50 dark:bg-gray-700 flex flex-col-reverse sm:flex-row sm:justify-between sm:space-x-3">
                        <div class="mt-3 sm:mt-0">
                            @if(auth()->user()->isAdmin())
                                <form action="{{ route('membership-fees.destroy', $fee) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this payment record? This action cannot be undone.');" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="inline-flex justify-center items-center px-4 py-2 border border-red-300 dark:border-red-700 shadow-sm text-sm font-medium rounded-md text-red-700 dark:text-red-300 bg-white dark:bg-gray-800 hover:bg-red-50 dark:hover:bg-red-900/30 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500">
                                        <svg class="-ml-1 mr-2 h-5 w-5 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                        Delete Record
                                    </button>
                                </form>
                            @endif
                        </div>
                        
                        <div class="flex flex-col-reverse sm:flex-row sm:justify-end sm:space-x-3">
                            <a href="{{ route('membership-fees.show', $fee) }}" class="mt-3 sm:mt-0 w-full sm:w-auto inline-flex justify-center items-center px-4 py-2 border border-gray-300 dark:border-gray-600 shadow-sm text-sm font-medium rounded-md text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-800 hover:bg-gray-50 dark:hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                Cancel
                            </a>
                            <button type="submit" class="w-full sm:w-auto inline-flex justify-center items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                Update Payment
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    @endsection

    @section('scripts')
    <script>
        document.addEventListener('alpine:init', () => {
            // Any additional Alpine.js component initialization
        });
    </script>
    @endsection
</x-app-layout>
