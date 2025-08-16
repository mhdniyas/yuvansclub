<x-app-layout>
    @section('page-title', 'Record Membership Fee')

    @section('content')
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="mb-6">
                <h2 class="text-2xl font-bold text-gray-900 dark:text-gray-100">Record Membership Fee</h2>
                <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">Complete the form below to record a membership fee payment.</p>
            </div>

            <div class="bg-white dark:bg-gray-800 shadow-sm rounded-lg overflow-hidden">
                <form action="{{ route('membership-fees.store') }}" method="POST" class="divide-y divide-gray-200 dark:divide-gray-700">
                    @csrf
                    
                    <!-- Payment Information -->
                    <div class="p-6 space-y-6">
                        <div>
                            <h3 class="text-lg font-medium leading-6 text-gray-900 dark:text-gray-100">Payment Information</h3>
                            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Enter the details of the membership fee payment.</p>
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
                                                <option value="{{ $member->id }}" {{ old('member_id') == $member->id ? 'selected' : '' }}>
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
                                <input type="hidden" name="member_id" value="{{ auth()->user()->member->id ?? '' }}">
                            @endif
                            
                            <div class="sm:col-span-3">
                                <label for="month" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                    Month<span class="text-red-500">*</span>
                                </label>
                                <div class="mt-1">
                                    <select id="month" name="month" class="shadow-sm focus:ring-blue-500 focus:border-blue-500 block w-full sm:text-sm border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 rounded-md" required>
                                        @foreach (['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'] as $index => $month)
                                            <option value="{{ $index + 1 }}" {{ old('month', date('n')) == $index + 1 ? 'selected' : '' }}>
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
                                            <option value="{{ $i }}" {{ old('year', date('Y')) == $i ? 'selected' : '' }}>{{ $i }}</option>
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
                                    <input type="number" name="amount" id="amount" value="{{ old('amount', 500) }}" min="0" step="1" class="pl-7 focus:ring-blue-500 focus:border-blue-500 block w-full sm:text-sm border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 rounded-md" required>
                                </div>
                                @error('amount')
                                    <p class="mt-2 text-sm text-red-600 dark:text-red-500">{{ $message }}</p>
                                @enderror
                            </div>

                            <div x-data="{ isPaid: '{{ old('status', 'pending') }}' === 'paid' }" class="sm:col-span-3">
                                <label for="status" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                    Status<span class="text-red-500">*</span>
                                </label>
                                <div class="mt-1">
                                    <select id="status" name="status" x-model="isPaid" class="shadow-sm focus:ring-blue-500 focus:border-blue-500 block w-full sm:text-sm border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 rounded-md" required>
                                        <option value="pending" {{ old('status', 'pending') === 'pending' ? 'selected' : '' }}>Pending</option>
                                        <option value="paid" {{ old('status', 'pending') === 'paid' ? 'selected' : '' }}>Paid</option>
                                        @if(auth()->user()->isAdmin())
                                        <option value="overdue" {{ old('status') === 'overdue' ? 'selected' : '' }}>Overdue</option>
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
                                    <input type="date" name="payment_date" id="payment_date" value="{{ old('payment_date', date('Y-m-d')) }}" class="shadow-sm focus:ring-blue-500 focus:border-blue-500 block w-full sm:text-sm border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 rounded-md">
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
                                        <option value="Cash" {{ old('payment_method') === 'Cash' ? 'selected' : '' }}>Cash</option>
                                        <option value="UPI" {{ old('payment_method') === 'UPI' ? 'selected' : '' }}>UPI</option>
                                        <option value="Bank Transfer" {{ old('payment_method') === 'Bank Transfer' ? 'selected' : '' }}>Bank Transfer</option>
                                        <option value="Check" {{ old('payment_method') === 'Check' ? 'selected' : '' }}>Check</option>
                                        <option value="Other" {{ old('payment_method') === 'Other' ? 'selected' : '' }}>Other</option>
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
                                    <input type="text" name="transaction_id" id="transaction_id" value="{{ old('transaction_id') }}" class="shadow-sm focus:ring-blue-500 focus:border-blue-500 block w-full sm:text-sm border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 rounded-md">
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
                                    <textarea id="notes" name="notes" rows="3" class="shadow-sm focus:ring-blue-500 focus:border-blue-500 block w-full sm:text-sm border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 rounded-md">{{ old('notes') }}</textarea>
                                </div>
                                <p class="mt-2 text-xs text-gray-500 dark:text-gray-400">Any additional information about this payment</p>
                                @error('notes')
                                    <p class="mt-2 text-sm text-red-600 dark:text-red-500">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Form Actions -->
                    <div class="px-6 py-4 bg-gray-50 dark:bg-gray-700 flex flex-col-reverse sm:flex-row sm:justify-end sm:space-x-3">
                        <a href="{{ route('membership-fees.index') }}" class="mt-3 sm:mt-0 w-full sm:w-auto inline-flex justify-center items-center px-4 py-2 border border-gray-300 dark:border-gray-600 shadow-sm text-sm font-medium rounded-md text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-800 hover:bg-gray-50 dark:hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                            Cancel
                        </a>
                        <button type="submit" class="w-full sm:w-auto inline-flex justify-center items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                            Record Payment
                        </button>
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
