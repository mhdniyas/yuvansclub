<x-app-layout>
    @section('page-title', 'Reports')

    @section('content')
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-2xl font-bold text-gray-900 dark:text-gray-100 mb-5">
                Reports Dashboard
            </h2>

            <!-- Report Filters -->
            <div x-data="{ activeTab: 'membership' }" class="bg-white dark:bg-gray-800 shadow rounded-lg mb-6 overflow-hidden">
                <div class="border-b border-gray-200 dark:border-gray-700">
                    <nav class="-mb-px flex" aria-label="Tabs">
                        <button @click="activeTab = 'membership'" :class="{'border-blue-500 text-blue-600 dark:text-blue-400': activeTab === 'membership', 'border-transparent text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-300 hover:border-gray-300': activeTab !== 'membership'}" class="w-1/3 py-4 px-1 text-center border-b-2 font-medium text-sm">
                            Membership Reports
                        </button>
                        <button @click="activeTab = 'payment'" :class="{'border-blue-500 text-blue-600 dark:text-blue-400': activeTab === 'payment', 'border-transparent text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-300 hover:border-gray-300': activeTab !== 'payment'}" class="w-1/3 py-4 px-1 text-center border-b-2 font-medium text-sm">
                            Payment Reports
                        </button>
                        <button @click="activeTab = 'export'" :class="{'border-blue-500 text-blue-600 dark:text-blue-400': activeTab === 'export', 'border-transparent text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-300 hover:border-gray-300': activeTab !== 'export'}" class="w-1/3 py-4 px-1 text-center border-b-2 font-medium text-sm">
                            Export Data
                        </button>
                    </nav>
                </div>

                <!-- Membership Reports -->
                <div x-show="activeTab === 'membership'" class="px-4 py-5 sm:p-6">
                    <div class="mb-6">
                        <h3 class="text-lg leading-6 font-medium text-gray-900 dark:text-gray-100 mb-4">
                            Membership Statistics
                        </h3>
                        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">
                            <!-- Total Members -->
                            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow rounded-lg border border-gray-200 dark:border-gray-700">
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
                            </div>

                            <!-- Active Members -->
                            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow rounded-lg border border-gray-200 dark:border-gray-700">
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
                            </div>

                            <!-- Inactive Members -->
                            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow rounded-lg border border-gray-200 dark:border-gray-700">
                                <div class="p-5">
                                    <div class="flex items-center">
                                        <div class="flex-shrink-0 bg-red-500 rounded-md p-3">
                                            <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                            </svg>
                                        </div>
                                        <div class="ml-5 w-0 flex-1">
                                            <dl>
                                                <dt class="text-sm font-medium text-gray-500 dark:text-gray-400 truncate">
                                                    Inactive Members
                                                </dt>
                                                <dd>
                                                    <div class="text-lg font-medium text-gray-900 dark:text-gray-100">
                                                        {{ App\Models\Member::where('status', 'inactive')->count() }}
                                                    </div>
                                                </dd>
                                            </dl>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- New Members This Month -->
                            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow rounded-lg border border-gray-200 dark:border-gray-700">
                                <div class="p-5">
                                    <div class="flex items-center">
                                        <div class="flex-shrink-0 bg-indigo-500 rounded-md p-3">
                                            <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                                            </svg>
                                        </div>
                                        <div class="ml-5 w-0 flex-1">
                                            <dl>
                                                <dt class="text-sm font-medium text-gray-500 dark:text-gray-400 truncate">
                                                    New Members ({{ date('M Y') }})
                                                </dt>
                                                <dd>
                                                    <div class="text-lg font-medium text-gray-900 dark:text-gray-100">
                                                        {{ App\Models\Member::whereMonth('created_at', date('m'))->whereYear('created_at', date('Y'))->count() }}
                                                    </div>
                                                </dd>
                                            </dl>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mb-6">
                        <h3 class="text-lg leading-6 font-medium text-gray-900 dark:text-gray-100 mb-4">
                            Membership Trends
                        </h3>
                        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow rounded-lg border border-gray-200 dark:border-gray-700">
                            <div class="p-5">
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    <!-- Monthly Membership Growth (Last 6 Months) -->
                                    <div>
                                        <h4 class="text-base font-medium text-gray-700 dark:text-gray-300 mb-4">
                                            Monthly Growth (Last 6 Months)
                                        </h4>
                                        <div class="relative h-60">
                                            @php
                                                $months = [];
                                                $counts = [];
                                                for ($i = 5; $i >= 0; $i--) {
                                                    $date = \Carbon\Carbon::now()->subMonths($i);
                                                    $months[] = $date->format('M Y');
                                                    $counts[] = App\Models\Member::whereMonth('created_at', $date->month)
                                                        ->whereYear('created_at', $date->year)
                                                        ->count();
                                                }
                                                $maxCount = max($counts) > 0 ? max($counts) : 1;
                                            @endphp
                                            <div class="flex items-end h-48 space-x-2">
                                                @foreach($counts as $index => $count)
                                                    <div class="flex-1 flex flex-col items-center">
                                                        <div class="relative w-full">
                                                            <div class="bg-blue-500 rounded-t w-full" style="height: {{ ($count / $maxCount) * 100 }}%"></div>
                                                        </div>
                                                        <div class="text-xs text-gray-500 dark:text-gray-400 mt-2 whitespace-nowrap transform -rotate-45 origin-top-left">
                                                            {{ $months[$index] }}
                                                        </div>
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Membership Status Distribution -->
                                    <div>
                                        <h4 class="text-base font-medium text-gray-700 dark:text-gray-300 mb-4">
                                            Membership Status Distribution
                                        </h4>
                                        <div class="flex items-center justify-center h-60">
                                            @php
                                                $activeCount = App\Models\Member::where('status', 'active')->count();
                                                $inactiveCount = App\Models\Member::where('status', 'inactive')->count();
                                                $pendingCount = App\Models\Member::where('status', 'pending')->count();
                                                $total = $activeCount + $inactiveCount + $pendingCount;
                                                
                                                $activePercentage = $total > 0 ? round(($activeCount / $total) * 100) : 0;
                                                $inactivePercentage = $total > 0 ? round(($inactiveCount / $total) * 100) : 0;
                                                $pendingPercentage = $total > 0 ? round(($pendingCount / $total) * 100) : 0;
                                            @endphp
                                            
                                            <div class="w-full max-w-xs">
                                                <div class="mb-6">
                                                    <div class="flex items-center justify-between mb-1">
                                                        <span class="text-sm font-medium text-gray-700 dark:text-gray-300">Active</span>
                                                        <span class="text-sm font-medium text-gray-700 dark:text-gray-300">{{ $activePercentage }}%</span>
                                                    </div>
                                                    <div class="w-full bg-gray-200 dark:bg-gray-700 rounded-full h-2.5">
                                                        <div class="bg-green-500 h-2.5 rounded-full" style="width: {{ $activePercentage }}%"></div>
                                                    </div>
                                                </div>
                                                <div class="mb-6">
                                                    <div class="flex items-center justify-between mb-1">
                                                        <span class="text-sm font-medium text-gray-700 dark:text-gray-300">Inactive</span>
                                                        <span class="text-sm font-medium text-gray-700 dark:text-gray-300">{{ $inactivePercentage }}%</span>
                                                    </div>
                                                    <div class="w-full bg-gray-200 dark:bg-gray-700 rounded-full h-2.5">
                                                        <div class="bg-red-500 h-2.5 rounded-full" style="width: {{ $inactivePercentage }}%"></div>
                                                    </div>
                                                </div>
                                                <div>
                                                    <div class="flex items-center justify-between mb-1">
                                                        <span class="text-sm font-medium text-gray-700 dark:text-gray-300">Pending</span>
                                                        <span class="text-sm font-medium text-gray-700 dark:text-gray-300">{{ $pendingPercentage }}%</span>
                                                    </div>
                                                    <div class="w-full bg-gray-200 dark:bg-gray-700 rounded-full h-2.5">
                                                        <div class="bg-yellow-500 h-2.5 rounded-full" style="width: {{ $pendingPercentage }}%"></div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Payment Reports -->
                <div x-show="activeTab === 'payment'" class="px-4 py-5 sm:p-6">
                    <div class="mb-6">
                        <h3 class="text-lg leading-6 font-medium text-gray-900 dark:text-gray-100 mb-4">
                            Payment Statistics
                        </h3>
                        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">
                            <!-- Total Collections (Year) -->
                            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow rounded-lg border border-gray-200 dark:border-gray-700">
                                <div class="p-5">
                                    <div class="flex items-center">
                                        <div class="flex-shrink-0 bg-green-500 rounded-md p-3">
                                            <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2z" />
                                            </svg>
                                        </div>
                                        <div class="ml-5 w-0 flex-1">
                                            <dl>
                                                <dt class="text-sm font-medium text-gray-500 dark:text-gray-400 truncate">
                                                    Total Collections ({{ date('Y') }})
                                                </dt>
                                                <dd>
                                                    <div class="text-lg font-medium text-gray-900 dark:text-gray-100">
                                                        ₹{{ App\Models\MembershipFee::where('status', 'paid')->whereYear('payment_date', date('Y'))->sum('amount') }}
                                                    </div>
                                                </dd>
                                            </dl>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- This Month's Collections -->
                            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow rounded-lg border border-gray-200 dark:border-gray-700">
                                <div class="p-5">
                                    <div class="flex items-center">
                                        <div class="flex-shrink-0 bg-blue-500 rounded-md p-3">
                                            <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                            </svg>
                                        </div>
                                        <div class="ml-5 w-0 flex-1">
                                            <dl>
                                                <dt class="text-sm font-medium text-gray-500 dark:text-gray-400 truncate">
                                                    {{ date('F') }} Collections
                                                </dt>
                                                <dd>
                                                    <div class="text-lg font-medium text-gray-900 dark:text-gray-100">
                                                        ₹{{ App\Models\MembershipFee::where('status', 'paid')
                                                            ->whereMonth('payment_date', date('m'))
                                                            ->whereYear('payment_date', date('Y'))
                                                            ->sum('amount') }}
                                                    </div>
                                                </dd>
                                            </dl>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Pending Payments -->
                            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow rounded-lg border border-gray-200 dark:border-gray-700">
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
                                                        ₹{{ App\Models\MembershipFee::where('status', 'pending')->sum('amount') }}
                                                    </div>
                                                </dd>
                                            </dl>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Overdue Payments -->
                            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow rounded-lg border border-gray-200 dark:border-gray-700">
                                <div class="p-5">
                                    <div class="flex items-center">
                                        <div class="flex-shrink-0 bg-red-500 rounded-md p-3">
                                            <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                            </svg>
                                        </div>
                                        <div class="ml-5 w-0 flex-1">
                                            <dl>
                                                <dt class="text-sm font-medium text-gray-500 dark:text-gray-400 truncate">
                                                    Overdue Payments
                                                </dt>
                                                <dd>
                                                    <div class="text-lg font-medium text-gray-900 dark:text-gray-100">
                                                        ₹{{ App\Models\MembershipFee::where('status', 'overdue')->sum('amount') }}
                                                    </div>
                                                </dd>
                                            </dl>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mb-6">
                        <h3 class="text-lg leading-6 font-medium text-gray-900 dark:text-gray-100 mb-4">
                            Payment Trends
                        </h3>
                        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow rounded-lg border border-gray-200 dark:border-gray-700">
                            <div class="p-5">
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    <!-- Monthly Collections (Last 6 Months) -->
                                    <div>
                                        <h4 class="text-base font-medium text-gray-700 dark:text-gray-300 mb-4">
                                            Monthly Collections (Last 6 Months)
                                        </h4>
                                        <div class="relative h-60">
                                            @php
                                                $months = [];
                                                $amounts = [];
                                                for ($i = 5; $i >= 0; $i--) {
                                                    $date = \Carbon\Carbon::now()->subMonths($i);
                                                    $months[] = $date->format('M Y');
                                                    $amounts[] = App\Models\MembershipFee::where('status', 'paid')
                                                        ->whereMonth('payment_date', $date->month)
                                                        ->whereYear('payment_date', $date->year)
                                                        ->sum('amount');
                                                }
                                                $maxAmount = max($amounts) > 0 ? max($amounts) : 1;
                                            @endphp
                                            <div class="flex items-end h-48 space-x-2">
                                                @foreach($amounts as $index => $amount)
                                                    <div class="flex-1 flex flex-col items-center">
                                                        <div class="relative w-full">
                                                            <div class="bg-green-500 rounded-t w-full" style="height: {{ ($amount / $maxAmount) * 100 }}%"></div>
                                                        </div>
                                                        <div class="text-xs text-gray-500 dark:text-gray-400 mt-2 whitespace-nowrap transform -rotate-45 origin-top-left">
                                                            {{ $months[$index] }}
                                                        </div>
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Payment Status Distribution -->
                                    <div>
                                        <h4 class="text-base font-medium text-gray-700 dark:text-gray-300 mb-4">
                                            Payment Status Distribution
                                        </h4>
                                        <div class="flex items-center justify-center h-60">
                                            @php
                                                $paidCount = App\Models\MembershipFee::where('status', 'paid')->count();
                                                $pendingCount = App\Models\MembershipFee::where('status', 'pending')->count();
                                                $overdueCount = App\Models\MembershipFee::where('status', 'overdue')->count();
                                                $total = $paidCount + $pendingCount + $overdueCount;
                                                
                                                $paidPercentage = $total > 0 ? round(($paidCount / $total) * 100) : 0;
                                                $pendingPercentage = $total > 0 ? round(($pendingCount / $total) * 100) : 0;
                                                $overduePercentage = $total > 0 ? round(($overdueCount / $total) * 100) : 0;
                                            @endphp
                                            
                                            <div class="w-full max-w-xs">
                                                <div class="mb-6">
                                                    <div class="flex items-center justify-between mb-1">
                                                        <span class="text-sm font-medium text-gray-700 dark:text-gray-300">Paid</span>
                                                        <span class="text-sm font-medium text-gray-700 dark:text-gray-300">{{ $paidPercentage }}%</span>
                                                    </div>
                                                    <div class="w-full bg-gray-200 dark:bg-gray-700 rounded-full h-2.5">
                                                        <div class="bg-green-500 h-2.5 rounded-full" style="width: {{ $paidPercentage }}%"></div>
                                                    </div>
                                                </div>
                                                <div class="mb-6">
                                                    <div class="flex items-center justify-between mb-1">
                                                        <span class="text-sm font-medium text-gray-700 dark:text-gray-300">Pending</span>
                                                        <span class="text-sm font-medium text-gray-700 dark:text-gray-300">{{ $pendingPercentage }}%</span>
                                                    </div>
                                                    <div class="w-full bg-gray-200 dark:bg-gray-700 rounded-full h-2.5">
                                                        <div class="bg-yellow-500 h-2.5 rounded-full" style="width: {{ $pendingPercentage }}%"></div>
                                                    </div>
                                                </div>
                                                <div>
                                                    <div class="flex items-center justify-between mb-1">
                                                        <span class="text-sm font-medium text-gray-700 dark:text-gray-300">Overdue</span>
                                                        <span class="text-sm font-medium text-gray-700 dark:text-gray-300">{{ $overduePercentage }}%</span>
                                                    </div>
                                                    <div class="w-full bg-gray-200 dark:bg-gray-700 rounded-full h-2.5">
                                                        <div class="bg-red-500 h-2.5 rounded-full" style="width: {{ $overduePercentage }}%"></div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Export Data -->
                <div x-show="activeTab === 'export'" class="px-4 py-5 sm:p-6">
                    <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                        <!-- Member Exports -->
                        <div class="bg-white dark:bg-gray-800 shadow overflow-hidden rounded-lg border border-gray-200 dark:border-gray-700">
                            <div class="px-4 py-5 sm:p-6">
                                <h3 class="text-lg leading-6 font-medium text-gray-900 dark:text-gray-100 mb-4">
                                    Export Member Data
                                </h3>
                                <p class="text-sm text-gray-500 dark:text-gray-400 mb-5">
                                    Export member data in different formats. Select the options below to customize your export.
                                </p>
                                <form action="{{ route('admin.export-members') }}" method="GET" class="space-y-4">
                                    <div>
                                        <label for="member_status" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                            Member Status
                                        </label>
                                        <select id="member_status" name="status" class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-md">
                                            <option value="">All Members</option>
                                            <option value="active">Active Members</option>
                                            <option value="inactive">Inactive Members</option>
                                            <option value="pending">Pending Members</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label for="format" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                            Export Format
                                        </label>
                                        <select id="format" name="format" class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-md">
                                            <option value="csv">CSV</option>
                                            <option value="excel">Excel</option>
                                            <option value="pdf">PDF</option>
                                        </select>
                                    </div>
                                    <div class="pt-3">
                                        <button type="submit" class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                            <svg class="-ml-1 mr-2 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                                            </svg>
                                            Export Member Data
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>

                        <!-- Payment Exports -->
                        <div class="bg-white dark:bg-gray-800 shadow overflow-hidden rounded-lg border border-gray-200 dark:border-gray-700">
                            <div class="px-4 py-5 sm:p-6">
                                <h3 class="text-lg leading-6 font-medium text-gray-900 dark:text-gray-100 mb-4">
                                    Export Payment Data
                                </h3>
                                <p class="text-sm text-gray-500 dark:text-gray-400 mb-5">
                                    Export payment records in different formats. Filter by date range and payment status.
                                </p>
                                <form action="{{ route('admin.export-payments') }}" method="GET" class="space-y-4">
                                    <div>
                                        <label for="payment_status" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                            Payment Status
                                        </label>
                                        <select id="payment_status" name="status" class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-md">
                                            <option value="">All Payments</option>
                                            <option value="paid">Paid</option>
                                            <option value="pending">Pending</option>
                                            <option value="overdue">Overdue</option>
                                        </select>
                                    </div>
                                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                                        <div>
                                            <label for="start_date" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                                Start Date
                                            </label>
                                            <input type="date" name="start_date" id="start_date" class="mt-1 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                                        </div>
                                        <div>
                                            <label for="end_date" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                                End Date
                                            </label>
                                            <input type="date" name="end_date" id="end_date" class="mt-1 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                                        </div>
                                    </div>
                                    <div>
                                        <label for="payment_format" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                            Export Format
                                        </label>
                                        <select id="payment_format" name="format" class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-md">
                                            <option value="csv">CSV</option>
                                            <option value="excel">Excel</option>
                                            <option value="pdf">PDF</option>
                                        </select>
                                    </div>
                                    <div class="pt-3">
                                        <button type="submit" class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500">
                                            <svg class="-ml-1 mr-2 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                                            </svg>
                                            Export Payment Data
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endsection
</x-app-layout>
