<x-app-layout>
    @section('page-title', 'Admin Dashboard')

    @section('content')
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-2xl font-bold text-gray-900 dark:text-gray-100 mb-5">
                Admin Dashboard
            </h2>

            <!-- Stats Cards -->
            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4 mb-6">
                <!-- Total Members -->
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow rounded-lg">
                    <div class="p-5">
                        <div class="flex items-center">
                            <div class="flex-shrink-0 bg-blue-500 rounded-md p-3">
                                <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                                </svg>
                            </div>
                            <div class="ml-5 w-0 flex-1">
                                <dl>
                                    <dt class="text-sm font-medium text-gray-500 dark:text-gray-400 truncate">
                                        Total Members
                                    </dt>
                                    <dd>
                                        <div class="text-lg font-medium text-gray-900 dark:text-gray-100">
                                            {{ App\Models\Member::count() }}
                                        </div>
                                    </dd>
                                </dl>
                            </div>
                        </div>
                    </div>
                    <div class="bg-gray-50 dark:bg-gray-700 px-5 py-3">
                        <div class="text-sm">
                            <a href="{{ route('members.index') }}" class="font-medium text-blue-600 dark:text-blue-400 hover:text-blue-500 dark:hover:text-blue-300">
                                View all members
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Active Members -->
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow rounded-lg">
                    <div class="p-5">
                        <div class="flex items-center">
                            <div class="flex-shrink-0 bg-green-500 rounded-md p-3">
                                <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                </svg>
                            </div>
                            <div class="ml-5 w-0 flex-1">
                                <dl>
                                    <dt class="text-sm font-medium text-gray-500 dark:text-gray-400 truncate">
                                        Active Members
                                    </dt>
                                    <dd>
                                        <div class="text-lg font-medium text-gray-900 dark:text-gray-100">
                                            {{ App\Models\Member::where('status', 'active')->count() }}
                                        </div>
                                    </dd>
                                </dl>
                            </div>
                        </div>
                    </div>
                    <div class="bg-gray-50 dark:bg-gray-700 px-5 py-3">
                        <div class="text-sm">
                            <a href="{{ route('members.index', ['status' => 'active']) }}" class="font-medium text-blue-600 dark:text-blue-400 hover:text-blue-500 dark:hover:text-blue-300">
                                View active members
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Total Fees Collected -->
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow rounded-lg">
                    <div class="p-5">
                        <div class="flex items-center">
                            <div class="flex-shrink-0 bg-indigo-500 rounded-md p-3">
                                <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2z" />
                                </svg>
                            </div>
                            <div class="ml-5 w-0 flex-1">
                                <dl>
                                    <dt class="text-sm font-medium text-gray-500 dark:text-gray-400 truncate">
                                        Total Fees Collected (This Year)
                                    </dt>
                                    <dd>
                                        <div class="text-lg font-medium text-gray-900 dark:text-gray-100">
                                            ₹{{ App\Models\MembershipFee::where('status', 'paid')->where('year', date('Y'))->sum('amount') }}
                                        </div>
                                    </dd>
                                </dl>
                            </div>
                        </div>
                    </div>
                    <div class="bg-gray-50 dark:bg-gray-700 px-5 py-3">
                        <div class="text-sm">
                            <a href="{{ route('membership-fees.index', ['status' => 'paid']) }}" class="font-medium text-blue-600 dark:text-blue-400 hover:text-blue-500 dark:hover:text-blue-300">
                                View all payments
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Pending Payments -->
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow rounded-lg">
                    <div class="p-5">
                        <div class="flex items-center">
                            <div class="flex-shrink-0 bg-yellow-500 rounded-md p-3">
                                <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <div class="ml-5 w-0 flex-1">
                                <dl>
                                    <dt class="text-sm font-medium text-gray-500 dark:text-gray-400 truncate">
                                        Pending Payments
                                    </dt>
                                    <dd>
                                        <div class="text-lg font-medium text-gray-900 dark:text-gray-100">
                                            {{ App\Models\MembershipFee::where('status', 'pending')->count() }}
                                        </div>
                                    </dd>
                                </dl>
                            </div>
                        </div>
                    </div>
                    <div class="bg-gray-50 dark:bg-gray-700 px-5 py-3">
                        <div class="text-sm">
                            <a href="{{ route('membership-fees.index', ['status' => 'pending']) }}" class="font-medium text-blue-600 dark:text-blue-400 hover:text-blue-500 dark:hover:text-blue-300">
                                View pending payments
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Main Content -->
            <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
                <!-- Recent Activities & Actions -->
                <div class="lg:col-span-2">
                    <div x-data="{ activeTab: 'recent' }" class="bg-white dark:bg-gray-800 shadow overflow-hidden rounded-lg">
                        <div class="border-b border-gray-200 dark:border-gray-700">
                            <nav class="-mb-px flex" aria-label="Tabs">
                                <button @click="activeTab = 'recent'" :class="{'border-blue-500 text-blue-600 dark:text-blue-400': activeTab === 'recent', 'border-transparent text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-300 hover:border-gray-300': activeTab !== 'recent'}" class="w-1/3 py-4 px-1 text-center border-b-2 font-medium text-sm">
                                    Recent Activity
                                </button>
                                <button @click="activeTab = 'payments'" :class="{'border-blue-500 text-blue-600 dark:text-blue-400': activeTab === 'payments', 'border-transparent text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-300 hover:border-gray-300': activeTab !== 'payments'}" class="w-1/3 py-4 px-1 text-center border-b-2 font-medium text-sm">
                                    Recent Payments
                                </button>
                                <button @click="activeTab = 'overdue'" :class="{'border-blue-500 text-blue-600 dark:text-blue-400': activeTab === 'overdue', 'border-transparent text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-300 hover:border-gray-300': activeTab !== 'overdue'}" class="w-1/3 py-4 px-1 text-center border-b-2 font-medium text-sm">
                                    Overdue Payments
                                </button>
                            </nav>
                        </div>

                        <!-- Recent Activity -->
                        <div x-show="activeTab === 'recent'" class="px-4 py-5 sm:p-6">
                            <h3 class="text-lg leading-6 font-medium text-gray-900 dark:text-gray-100 mb-4">
                                Recent Activity
                            </h3>
                            <div class="flow-root">
                                <ul role="list" class="-my-5 divide-y divide-gray-200 dark:divide-gray-700">
                                    @php
                                        $recentMembers = App\Models\Member::latest()->take(5)->get();
                                    @endphp
                                    
                                    @forelse ($recentMembers as $member)
                                        <li class="py-4">
                                            <div class="flex items-center space-x-4">
                                                <div class="flex-shrink-0">
                                                    @if($member->profile_photo)
                                                        <img class="h-10 w-10 rounded-full" src="{{ asset('storage/' . $member->profile_photo) }}" alt="{{ $member->name }}">
                                                    @else
                                                        <div class="h-10 w-10 rounded-full bg-gray-200 dark:bg-gray-700 flex items-center justify-center">
                                                            <span class="text-gray-500 dark:text-gray-400 text-sm font-medium">
                                                                {{ strtoupper(substr($member->name, 0, 1)) }}
                                                            </span>
                                                        </div>
                                                    @endif
                                                </div>
                                                <div class="flex-1 min-w-0">
                                                    <p class="text-sm font-medium text-gray-900 dark:text-gray-100 truncate">
                                                        {{ $member->name }}
                                                    </p>
                                                    <p class="text-sm text-gray-500 dark:text-gray-400 truncate">
                                                        New member added on {{ $member->created_at->format('M d, Y') }}
                                                    </p>
                                                </div>
                                                <div>
                                                    <a href="{{ route('members.show', $member) }}" class="inline-flex items-center shadow-sm px-2.5 py-0.5 border border-gray-300 dark:border-gray-600 text-sm leading-5 font-medium rounded-full text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-800 hover:bg-gray-50 dark:hover:bg-gray-700">
                                                        View
                                                    </a>
                                                </div>
                                            </div>
                                        </li>
                                    @empty
                                        <li class="py-4 text-center text-gray-500 dark:text-gray-400">
                                            No recent member activity
                                        </li>
                                    @endforelse
                                </ul>
                            </div>
                            <div class="mt-6">
                                <a href="{{ route('members.index') }}" class="w-full flex justify-center items-center px-4 py-2 border border-gray-300 dark:border-gray-600 shadow-sm text-sm font-medium rounded-md text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-800 hover:bg-gray-50 dark:hover:bg-gray-700">
                                    View all members
                                </a>
                            </div>
                        </div>

                        <!-- Recent Payments -->
                        <div x-show="activeTab === 'payments'" class="px-4 py-5 sm:p-6">
                            <h3 class="text-lg leading-6 font-medium text-gray-900 dark:text-gray-100 mb-4">
                                Recent Payments
                            </h3>
                            <div class="flow-root">
                                <ul role="list" class="-my-5 divide-y divide-gray-200 dark:divide-gray-700">
                                    @php
                                        $recentPayments = App\Models\MembershipFee::with('member')->where('status', 'paid')->latest()->take(5)->get();
                                    @endphp
                                    
                                    @forelse ($recentPayments as $payment)
                                        <li class="py-4">
                                            <div class="flex items-center space-x-4">
                                                <div class="flex-shrink-0">
                                                    <div class="h-10 w-10 rounded-full bg-green-100 dark:bg-green-900 flex items-center justify-center">
                                                        <svg class="h-6 w-6 text-green-600 dark:text-green-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                                        </svg>
                                                    </div>
                                                </div>
                                                <div class="flex-1 min-w-0">
                                                    <p class="text-sm font-medium text-gray-900 dark:text-gray-100 truncate">
                                                        {{ $payment->member->name }}
                                                    </p>
                                                    <p class="text-sm text-gray-500 dark:text-gray-400 truncate">
                                                        Paid ₹{{ $payment->amount }} for {{ date('F', mktime(0, 0, 0, $payment->month, 1)) }} {{ $payment->year }}
                                                    </p>
                                                </div>
                                                <div>
                                                    <a href="{{ route('membership-fees.show', $payment) }}" class="inline-flex items-center shadow-sm px-2.5 py-0.5 border border-gray-300 dark:border-gray-600 text-sm leading-5 font-medium rounded-full text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-800 hover:bg-gray-50 dark:hover:bg-gray-700">
                                                        View
                                                    </a>
                                                </div>
                                            </div>
                                        </li>
                                    @empty
                                        <li class="py-4 text-center text-gray-500 dark:text-gray-400">
                                            No recent payments
                                        </li>
                                    @endforelse
                                </ul>
                            </div>
                            <div class="mt-6">
                                <a href="{{ route('membership-fees.index', ['status' => 'paid']) }}" class="w-full flex justify-center items-center px-4 py-2 border border-gray-300 dark:border-gray-600 shadow-sm text-sm font-medium rounded-md text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-800 hover:bg-gray-50 dark:hover:bg-gray-700">
                                    View all payments
                                </a>
                            </div>
                        </div>

                        <!-- Overdue Payments -->
                        <div x-show="activeTab === 'overdue'" class="px-4 py-5 sm:p-6">
                            <h3 class="text-lg leading-6 font-medium text-gray-900 dark:text-gray-100 mb-4">
                                Overdue Payments
                            </h3>
                            <div class="flow-root">
                                <ul role="list" class="-my-5 divide-y divide-gray-200 dark:divide-gray-700">
                                    @php
                                        $overduePayments = App\Models\MembershipFee::with('member')->where('status', 'overdue')->latest()->take(5)->get();
                                    @endphp
                                    
                                    @forelse ($overduePayments as $payment)
                                        <li class="py-4">
                                            <div class="flex items-center space-x-4">
                                                <div class="flex-shrink-0">
                                                    <div class="h-10 w-10 rounded-full bg-red-100 dark:bg-red-900 flex items-center justify-center">
                                                        <svg class="h-6 w-6 text-red-600 dark:text-red-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                        </svg>
                                                    </div>
                                                </div>
                                                <div class="flex-1 min-w-0">
                                                    <p class="text-sm font-medium text-gray-900 dark:text-gray-100 truncate">
                                                        {{ $payment->member->name }}
                                                    </p>
                                                    <p class="text-sm text-gray-500 dark:text-gray-400 truncate">
                                                        ₹{{ $payment->amount }} overdue for {{ date('F', mktime(0, 0, 0, $payment->month, 1)) }} {{ $payment->year }}
                                                    </p>
                                                </div>
                                                <div>
                                                    <a href="{{ route('membership-fees.show', $payment) }}" class="inline-flex items-center shadow-sm px-2.5 py-0.5 border border-gray-300 dark:border-gray-600 text-sm leading-5 font-medium rounded-full text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-800 hover:bg-gray-50 dark:hover:bg-gray-700">
                                                        View
                                                    </a>
                                                </div>
                                            </div>
                                        </li>
                                    @empty
                                        <li class="py-4 text-center text-gray-500 dark:text-gray-400">
                                            No overdue payments
                                        </li>
                                    @endforelse
                                </ul>
                            </div>
                            <div class="mt-6">
                                <a href="{{ route('membership-fees.index', ['status' => 'overdue']) }}" class="w-full flex justify-center items-center px-4 py-2 border border-gray-300 dark:border-gray-600 shadow-sm text-sm font-medium rounded-md text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-800 hover:bg-gray-50 dark:hover:bg-gray-700">
                                    View all overdue payments
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Quick Actions & Insights -->
                <div class="lg:col-span-1">
                    <div class="bg-white dark:bg-gray-800 shadow rounded-lg mb-6">
                        <div class="px-4 py-5 sm:p-6">
                            <h3 class="text-lg leading-6 font-medium text-gray-900 dark:text-gray-100 mb-4">
                                Quick Actions
                            </h3>
                            <div class="space-y-3">
                                <a href="{{ route('members.create') }}" class="w-full flex justify-center items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                    <svg class="-ml-1 mr-2 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
                                    </svg>
                                    Add New Member
                                </a>
                                <a href="{{ route('membership-fees.create') }}" class="w-full flex justify-center items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500">
                                    <svg class="-ml-1 mr-2 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    Record Payment
                                </a>
                                <a href="{{ route('membership-fees.index', ['status' => 'pending']) }}" class="w-full flex justify-center items-center px-4 py-2 border border-gray-300 dark:border-gray-600 shadow-sm text-sm font-medium rounded-md text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-800 hover:bg-gray-50 dark:hover:bg-gray-700">
                                    <svg class="-ml-1 mr-2 h-5 w-5 text-gray-500 dark:text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                                    </svg>
                                    Manage Pending Payments
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Monthly Stats -->
                    <div class="bg-white dark:bg-gray-800 shadow rounded-lg">
                        <div class="px-4 py-5 sm:p-6">
                            <h3 class="text-lg leading-6 font-medium text-gray-900 dark:text-gray-100 mb-4">
                                Monthly Statistics
                            </h3>
                            <div class="space-y-4">
                                <!-- This Month's Fees -->
                                <div>
                                    <h4 class="text-sm font-medium text-gray-500 dark:text-gray-400">
                                        This Month's Collections
                                    </h4>
                                    <p class="mt-1 text-3xl font-semibold text-gray-900 dark:text-gray-100">
                                        ₹{{ App\Models\MembershipFee::where('status', 'paid')
                                                ->whereMonth('payment_date', date('m'))
                                                ->whereYear('payment_date', date('Y'))
                                                ->sum('amount') }}
                                    </p>
                                    <div class="mt-1">
                                        <span class="text-sm text-gray-500 dark:text-gray-400">
                                            from {{ App\Models\MembershipFee::where('status', 'paid')
                                                ->whereMonth('payment_date', date('m'))
                                                ->whereYear('payment_date', date('Y'))
                                                ->count() }} payments
                                        </span>
                                    </div>
                                </div>

                                <!-- Pending for This Month -->
                                <div>
                                    <h4 class="text-sm font-medium text-gray-500 dark:text-gray-400">
                                        Pending for {{ date('F Y') }}
                                    </h4>
                                    <p class="mt-1 text-3xl font-semibold text-gray-900 dark:text-gray-100">
                                        {{ App\Models\MembershipFee::where('status', 'pending')
                                                ->where('month', date('m'))
                                                ->where('year', date('Y'))
                                                ->count() }}
                                    </p>
                                    <div class="mt-1">
                                        <span class="text-sm text-gray-500 dark:text-gray-400">
                                            members with pending payments
                                        </span>
                                    </div>
                                </div>

                                <!-- New Members This Month -->
                                <div>
                                    <h4 class="text-sm font-medium text-gray-500 dark:text-gray-400">
                                        New Members This Month
                                    </h4>
                                    <p class="mt-1 text-3xl font-semibold text-gray-900 dark:text-gray-100">
                                        {{ App\Models\Member::whereMonth('created_at', date('m'))
                                                ->whereYear('created_at', date('Y'))
                                                ->count() }}
                                    </p>
                                    <div class="mt-1">
                                        <span class="text-sm text-gray-500 dark:text-gray-400">
                                            joined in {{ date('F Y') }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endsection
</x-app-layout>
