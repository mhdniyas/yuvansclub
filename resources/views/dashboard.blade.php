<x-app-layout>
    @section('page-title', 'Dashboard')

    @section('content')
        <div class="max-w-7xl mx-auto px-2 sm:px-4 lg:px-8">
            <!-- Pending Approval Notice -->
            @include('components.membership.pending-approval-notice')

            <!-- Welcome section -->
            <div class="mb-6 bg-gradient-to-br from-blue-500 via-purple-600 to-indigo-700 dark:from-blue-800 dark:via-purple-800 dark:to-indigo-900 rounded-3xl overflow-hidden shadow-2xl hover:shadow-3xl transform hover:scale-[1.02] transition-all duration-500 animate-fade-in">
                <div class="relative overflow-hidden">
                    <div class="px-4 py-8 sm:px-8 sm:py-10 relative z-10">
                        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-4">
                            <h2 class="text-2xl sm:text-3xl font-extrabold text-white mb-3 sm:mb-0 drop-shadow-lg animate-slide-down">Welcome back, {{ auth()->user()->name }}!</h2>
                            @if(auth()->user()->getPrimaryRole())
                                <span class="inline-flex items-center px-4 py-2 rounded-full text-sm font-medium bg-white/20 text-white border border-white/30 backdrop-blur-sm">
                                    {{ auth()->user()->isAdmin() ? ucfirst(auth()->user()->getPrimaryRole()->name) : 'Member' }}
                                </span>
                            @endif
                        </div>
                        <p class="text-blue-100 text-base sm:text-lg max-w-3xl leading-relaxed animate-slide-up">
                            {{ auth()->user()->isAdmin() ? 'Manage your club members and track financial details from your dashboard.' : 'Stay connected with Yuvans Club and manage your membership from your dashboard.' }}
                        </p>
                    </div>
                    <!-- Enhanced decorative elements -->
                    <div class="absolute inset-0 overflow-hidden">
                        <div class="absolute -bottom-32 -right-32 w-64 h-64 rounded-full bg-gradient-to-r from-pink-400 to-purple-500 opacity-20 animate-pulse"></div>
                        <div class="absolute -top-32 -left-32 w-64 h-64 rounded-full bg-gradient-to-r from-blue-400 to-cyan-500 opacity-20 animate-pulse delay-1000"></div>
                        <div class="absolute top-1/2 right-1/4 w-32 h-32 rounded-full bg-gradient-to-r from-yellow-400 to-orange-500 opacity-10 animate-bounce"></div>
                    </div>
                </div>
            </div>

            <div x-data="{ activeTab: 'overview' }" class="mb-8">
                <!-- Tabs -->
                <div class="border-b border-gray-200 dark:border-gray-700 mb-6">
                    <nav class="-mb-px flex space-x-8">
                        <button @click="activeTab = 'overview'" :class="activeTab === 'overview' ? 'border-blue-500 text-blue-600 dark:text-blue-400' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 dark:text-gray-400 dark:hover:text-gray-300'" class="whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm">
                            Overview
                        </button>
                        <button @click="activeTab = 'activity'" :class="activeTab === 'activity' ? 'border-blue-500 text-blue-600 dark:text-blue-400' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 dark:text-gray-400 dark:hover:text-gray-300'" class="whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm">
                            Recent Activity
                        </button>
                        <button @click="activeTab = 'fees'" :class="activeTab === 'fees' ? 'border-blue-500 text-blue-600 dark:text-blue-400' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 dark:text-gray-400 dark:hover:text-gray-300'" class="whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm">
                            Membership Fees
                        </button>
                    </nav>
                </div>

                <!-- Overview Tab -->
                <div x-show="activeTab === 'overview'">
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4 animate-stagger-in">
                        <!-- Total Members Card -->
                        <div class="bg-white/90 dark:bg-gray-800/90 backdrop-blur-sm overflow-hidden shadow-xl hover:shadow-2xl rounded-2xl border border-gray-200/50 dark:border-gray-700/50 hover:border-blue-300/50 dark:hover:border-blue-600/50 transform hover:scale-105 hover:-translate-y-2 transition-all duration-500 group">
                            <div class="p-4 sm:p-5">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0 bg-gradient-to-br from-blue-400 to-blue-600 dark:from-blue-500 dark:to-blue-700 rounded-xl p-3 shadow-lg group-hover:shadow-xl transition-all duration-300">
                                        <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                                        </svg>
                                    </div>
                                    <div class="ml-4 w-0 flex-1">
                                        <dl>
                                            <dt class="text-sm font-medium text-gray-600 dark:text-gray-300 truncate">
                                                Total Members
                                            </dt>
                                            <dd>
                                                <div class="text-xl sm:text-2xl font-bold text-gray-900 dark:text-white group-hover:text-blue-600 dark:group-hover:text-blue-400 transition-colors duration-300">
                                                    {{ App\Models\Member::count() }}
                                                </div>
                                            </dd>
                                        </dl>
                                    </div>
                                </div>
                            </div>
                            <div class="bg-gradient-to-r from-gray-50 to-blue-50 dark:from-gray-700 dark:to-gray-600 px-4 sm:px-5 py-3">
                                <div class="text-sm">
                                    <a href="{{ route('members.index') }}" class="font-semibold text-blue-600 hover:text-blue-700 dark:text-blue-400 dark:hover:text-blue-300 transition-colors duration-200"> View all → </a>
                                </div>
                            </div>
                        </div>

                        <!-- Active Members Card -->
                        <div class="bg-white/90 dark:bg-gray-800/90 backdrop-blur-sm overflow-hidden shadow-xl hover:shadow-2xl rounded-2xl border border-gray-200/50 dark:border-gray-700/50 hover:border-green-300/50 dark:hover:border-green-600/50 transform hover:scale-105 hover:-translate-y-2 transition-all duration-500 group">
                            <div class="p-4 sm:p-5">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0 bg-gradient-to-br from-green-400 to-green-600 dark:from-green-500 dark:to-green-700 rounded-xl p-3 shadow-lg group-hover:shadow-xl transition-all duration-300">
                                        <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                    </div>
                                    <div class="ml-4 w-0 flex-1">
                                        <dl>
                                            <dt class="text-sm font-medium text-gray-600 dark:text-gray-300 truncate">
                                                Active Members
                                            </dt>
                                            <dd>
                                                <div class="text-xl sm:text-2xl font-bold text-gray-900 dark:text-white group-hover:text-green-600 dark:group-hover:text-green-400 transition-colors duration-300">
                                                    {{ App\Models\Member::where('status', 'active')->count() }}
                                                </div>
                                            </dd>
                                        </dl>
                                    </div>
                                </div>
                            </div>
                            <div class="bg-gradient-to-r from-gray-50 to-green-50 dark:from-gray-700 dark:to-gray-600 px-4 sm:px-5 py-3">
                                <div class="text-sm">
                                    <a href="{{ route('members.index') }}" class="font-semibold text-green-600 hover:text-green-700 dark:text-green-400 dark:hover:text-green-300 transition-colors duration-200"> View details → </a>
                                </div>
                            </div>
                        </div>

                        <!-- Total Fees Card -->
                        <div class="bg-white/90 dark:bg-gray-800/90 backdrop-blur-sm overflow-hidden shadow-xl hover:shadow-2xl rounded-2xl border border-gray-200/50 dark:border-gray-700/50 hover:border-purple-300/50 dark:hover:border-purple-600/50 transform hover:scale-105 hover:-translate-y-2 transition-all duration-500 group">
                            <div class="p-4 sm:p-5">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0 bg-gradient-to-br from-purple-400 to-purple-600 dark:from-purple-500 dark:to-purple-700 rounded-xl p-3 shadow-lg group-hover:shadow-xl transition-all duration-300">
                                        <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                    </div>
                                    <div class="ml-4 w-0 flex-1">
                                        <dl>
                                            <dt class="text-sm font-medium text-gray-600 dark:text-gray-300 truncate">
                                                Total Fees Collected
                                            </dt>
                                            <dd>
                                                <div class="text-xl sm:text-2xl font-bold text-gray-900 dark:text-white group-hover:text-purple-600 dark:group-hover:text-purple-400 transition-colors duration-300">
                                                    ₹{{ App\Models\MembershipFee::where('status', 'paid')->sum('amount') }}
                                                </div>
                                            </dd>
                                        </dl>
                                    </div>
                                </div>
                            </div>
                            <div class="bg-gradient-to-r from-gray-50 to-purple-50 dark:from-gray-700 dark:to-gray-600 px-4 sm:px-5 py-3">
                                <div class="text-sm">
                                    <a href="{{ route('membership-fees.index') }}" class="font-semibold text-purple-600 hover:text-purple-700 dark:text-purple-400 dark:hover:text-purple-300 transition-colors duration-200"> View all → </a>
                                </div>
                            </div>
                        </div>

                        <!-- Pending Fees Card -->
                        <div class="bg-white/90 dark:bg-gray-800/90 backdrop-blur-sm overflow-hidden shadow-xl hover:shadow-2xl rounded-2xl border border-gray-200/50 dark:border-gray-700/50 hover:border-orange-300/50 dark:hover:border-orange-600/50 transform hover:scale-105 hover:-translate-y-2 transition-all duration-500 group">
                            <div class="p-4 sm:p-5">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0 bg-gradient-to-br from-orange-400 to-orange-600 dark:from-orange-500 dark:to-orange-700 rounded-xl p-3 shadow-lg group-hover:shadow-xl transition-all duration-300">
                                        <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                        </svg>
                                    </div>
                                    <div class="ml-4 w-0 flex-1">
                                        <dl>
                                            <dt class="text-sm font-medium text-gray-600 dark:text-gray-300 truncate">
                                                Pending Fees
                                            </dt>
                                            <dd>
                                                <div class="text-xl sm:text-2xl font-bold text-gray-900 dark:text-white group-hover:text-orange-600 dark:group-hover:text-orange-400 transition-colors duration-300">
                                                    {{ App\Models\MembershipFee::where('status', 'pending')->count() }}
                                                </div>
                                            </dd>
                                        </dl>
                                    </div>
                                </div>
                            </div>
                            <div class="bg-gradient-to-r from-gray-50 to-orange-50 dark:from-gray-700 dark:to-gray-600 px-4 sm:px-5 py-3">
                                <div class="text-sm">
                                    <a href="{{ route('membership-fees.index') }}" class="font-semibold text-orange-600 hover:text-orange-700 dark:text-orange-400 dark:hover:text-orange-300 transition-colors duration-200"> View details → </a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Recent Announcements & Events -->
                    <div class="mt-8 grid grid-cols-1 lg:grid-cols-2 gap-6">
                        <!-- Recent Announcements -->
                        <div class="bg-white/90 dark:bg-gray-800/90 backdrop-blur-sm shadow-xl hover:shadow-2xl rounded-2xl border border-gray-200/50 dark:border-gray-700/50 hover:border-blue-300/50 dark:hover:border-blue-600/50 transform hover:scale-[1.02] transition-all duration-500 overflow-hidden">
                            <div class="bg-gradient-to-r from-blue-500 to-purple-600 px-6 py-4">
                                <div class="flex justify-between items-center">
                                    <div class="flex items-center space-x-3">
                                        <div class="h-10 w-10 rounded-full bg-white/20 flex items-center justify-center">
                                            <svg class="h-5 w-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"></path>
                                            </svg>
                                        </div>
                                        <div>
                                            <h3 class="text-lg font-bold text-white">Recent Announcements</h3>
                                            <p class="text-blue-100 text-sm">Latest club updates</p>
                                        </div>
                                    </div>
                                    <a href="{{ route('announcements.index') }}" class="inline-flex items-center px-3 py-1.5 rounded-full text-sm font-medium bg-white/20 text-white hover:bg-white/30 transition-all duration-200">
                                        View all →
                                    </a>
                                </div>
                            </div>
                            <div class="p-1">
                                @php
                                    $recentAnnouncements = App\Models\Announcement::where('status', 'published')->latest()->take(3)->get();
                                @endphp
                                @forelse($recentAnnouncements as $announcement)
                                    <div class="mx-2 my-2 p-4 rounded-xl hover:bg-blue-50 dark:hover:bg-gray-700/50 transition-all duration-300 group cursor-pointer">
                                        <div class="flex items-start space-x-4">
                                            <div class="flex-shrink-0">
                                                <div class="h-10 w-10 rounded-xl bg-gradient-to-br from-blue-400 to-blue-600 flex items-center justify-center shadow-lg group-hover:shadow-xl transition-all duration-300">
                                                    <svg class="h-5 w-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"></path>
                                                    </svg>
                                                </div>
                                            </div>
                                            <div class="flex-1 min-w-0">
                                                <p class="text-sm font-semibold text-gray-900 dark:text-gray-100 group-hover:text-blue-600 dark:group-hover:text-blue-400 transition-colors duration-300 line-clamp-2">{{ $announcement->title }}</p>
                                                <div class="flex items-center mt-2 space-x-2">
                                                    <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200">
                                                        New
                                                    </span>
                                                    <p class="text-xs text-gray-500 dark:text-gray-400">{{ $announcement->published_at->diffForHumans() }}</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @empty
                                    <div class="px-6 py-12 text-center">
                                        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"></path>
                                        </svg>
                                        <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">No announcements yet</p>
                                    </div>
                                @endforelse
                            </div>
                        </div>

                        <!-- Upcoming Events -->
                        <div class="bg-white/90 dark:bg-gray-800/90 backdrop-blur-sm shadow-xl hover:shadow-2xl rounded-2xl border border-gray-200/50 dark:border-gray-700/50 hover:border-green-300/50 dark:hover:border-green-600/50 transform hover:scale-[1.02] transition-all duration-500 overflow-hidden">
                            <div class="bg-gradient-to-r from-green-500 to-emerald-600 px-6 py-4">
                                <div class="flex justify-between items-center">
                                    <div class="flex items-center space-x-3">
                                        <div class="h-10 w-10 rounded-full bg-white/20 flex items-center justify-center">
                                            <svg class="h-5 w-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3a2 2 0 012-2h8a2 2 0 012 2v4m0 0V7a2 2 0 01-2 2H10a2 2 0 01-2-2V7m0 0v11a2 2 0 002 2h8a2 2 0 002-2V7"></path>
                                            </svg>
                                        </div>
                                        <div>
                                            <h3 class="text-lg font-bold text-white">Upcoming Events</h3>
                                            <p class="text-green-100 text-sm">Club activities</p>
                                        </div>
                                    </div>
                                    <a href="{{ route('events.index') }}" class="inline-flex items-center px-3 py-1.5 rounded-full text-sm font-medium bg-white/20 text-white hover:bg-white/30 transition-all duration-200">
                                        View all →
                                    </a>
                                </div>
                            </div>
                            <div class="p-1">
                                @php
                                    $upcomingEvents = App\Models\Event::where('status', 'published')->where('start_date', '>=', now())->orderBy('start_date')->take(3)->get();
                                @endphp
                                @forelse($upcomingEvents as $event)
                                    <div class="mx-2 my-2 p-4 rounded-xl hover:bg-green-50 dark:hover:bg-gray-700/50 transition-all duration-300 group cursor-pointer">
                                        <div class="flex items-start space-x-4">
                                            <div class="flex-shrink-0">
                                                <div class="h-10 w-10 rounded-xl bg-gradient-to-br from-green-400 to-green-600 flex items-center justify-center shadow-lg group-hover:shadow-xl transition-all duration-300">
                                                    <svg class="h-5 w-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3a2 2 0 012-2h8a2 2 0 012 2v4m0 0V7a2 2 0 01-2 2H10a2 2 0 01-2-2V7m0 0v11a2 2 0 002 2h8a2 2 0 002-2V7"></path>
                                                    </svg>
                                                </div>
                                            </div>
                                            <div class="flex-1 min-w-0">
                                                <p class="text-sm font-semibold text-gray-900 dark:text-gray-100 group-hover:text-green-600 dark:group-hover:text-green-400 transition-colors duration-300 line-clamp-2">{{ $event->title }}</p>
                                                <div class="flex items-center mt-2 space-x-2">
                                                    <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200">
                                                        {{ $event->start_date->format('M d') }}
                                                    </span>
                                                    <p class="text-xs text-gray-500 dark:text-gray-400">{{ $event->start_date->format('Y') }}</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @empty
                                    <div class="px-6 py-12 text-center">
                                        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3a2 2 0 012-2h8a2 2 0 012 2v4m0 0V7a2 2 0 01-2 2H10a2 2 0 01-2-2V7m0 0v11a2 2 0 002 2h8a2 2 0 002-2V7"></path>
                                        </svg>
                                        <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">No upcoming events</p>
                                    </div>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Activity Tab -->
                <div x-show="activeTab === 'activity'" x-cloak>
                    <div class="bg-white dark:bg-gray-800 shadow overflow-hidden sm:rounded-lg">
                        <div class="px-4 py-5 sm:px-6">
                            <h3 class="text-lg leading-6 font-medium text-gray-900 dark:text-gray-100">Recent Activity</h3>
                            <p class="mt-1 max-w-2xl text-sm text-gray-500 dark:text-gray-400">Latest updates and activities in the club.</p>
                        </div>
                        <div class="border-t border-gray-200 dark:border-gray-700">
                            <ul class="divide-y divide-gray-200 dark:divide-gray-700">
                                @php
                                    $latestMembers = App\Models\Member::latest()->take(3)->get();
                                    $latestPayments = App\Models\MembershipFee::with('member')->latest()->take(3)->get();
                                @endphp

                                @foreach($latestMembers as $member)
                                    <li class="px-4 py-4 sm:px-6 hover:bg-gray-50 dark:hover:bg-gray-700 transition duration-150 ease-in-out">
                                        <div class="flex items-center space-x-4">
                                            <div class="flex-shrink-0">
                                                @if($member->photo)
                                                    <img class="h-10 w-10 rounded-full object-cover" src="{{ Storage::url($member->photo) }}" alt="{{ $member->name }}">
                                                @else
                                                    <div class="h-10 w-10 rounded-full bg-blue-500 flex items-center justify-center">
                                                        <span class="text-white font-medium text-sm">{{ substr($member->name, 0, 1) }}</span>
                                                    </div>
                                                @endif
                                            </div>
                                            <div class="flex-1 min-w-0">
                                                <p class="text-sm font-medium text-gray-900 dark:text-gray-100 truncate">
                                                    {{ $member->name }} joined the club
                                                </p>
                                                <p class="text-sm text-gray-500 dark:text-gray-400">
                                                    {{ $member->created_at->diffForHumans() }}
                                                </p>
                                            </div>
                                            <div>
                                                <a href="{{ route('members.show', $member) }}" class="inline-flex items-center shadow-sm px-2.5 py-0.5 border border-gray-300 dark:border-gray-600 text-sm leading-5 font-medium rounded-full text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-800 hover:bg-gray-50 dark:hover:bg-gray-700">
                                                    View
                                                </a>
                                            </div>
                                        </div>
                                    </li>
                                @endforeach

                                @foreach($latestPayments as $payment)
                                    <li class="px-4 py-4 sm:px-6 hover:bg-gray-50 dark:hover:bg-gray-700 transition duration-150 ease-in-out">
                                        <div class="flex items-center space-x-4">
                                            <div class="flex-shrink-0">
                                                <div class="h-10 w-10 rounded-full bg-green-100 dark:bg-green-900 flex items-center justify-center">
                                                    <svg class="h-6 w-6 text-green-600 dark:text-green-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                    </svg>
                                                </div>
                                            </div>
                                            <div class="flex-1 min-w-0">
                                                <p class="text-sm font-medium text-gray-900 dark:text-gray-100 truncate">
                                                    {{ $payment->member->name }} paid ₹{{ $payment->amount }}
                                                </p>
                                                <p class="text-sm text-gray-500 dark:text-gray-400">
                                                    {{ $payment->payment_date ? date('F Y', strtotime($payment->payment_date)) : 'Month: ' . $payment->month . '/' . $payment->year }} - {{ $payment->created_at->diffForHumans() }}
                                                </p>
                                            </div>
                                            <div>
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $payment->status === 'paid' ? 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200' : 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200' }}">
                                                    {{ ucfirst($payment->status) }}
                                                </span>
                                            </div>
                                        </div>
                                    </li>
                                @endforeach

                                @if($latestMembers->isEmpty() && $latestPayments->isEmpty())
                                    <li class="px-4 py-12 text-center text-gray-500 dark:text-gray-400">
                                        No recent activity to display.
                                    </li>
                                @endif
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- Fees Tab -->
                <div x-show="activeTab === 'fees'" x-cloak>
                    @if(auth()->user()->member)
                        <div class="bg-white dark:bg-gray-800 shadow overflow-hidden sm:rounded-lg">
                            <div class="px-4 py-5 sm:px-6 flex justify-between">
                                <div>
                                    <h3 class="text-lg leading-6 font-medium text-gray-900 dark:text-gray-100">Your Membership Fees</h3>
                                    <p class="mt-1 max-w-2xl text-sm text-gray-500 dark:text-gray-400">Payment history and pending dues.</p>
                                </div>
                                <a href="{{ route('membership-fees.create') }}" class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                    <svg class="-ml-1 mr-2 h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                                    </svg>
                                    Pay Fees
                                </a>
                            </div>
                            
                            <div class="border-t border-gray-200 dark:border-gray-700">
                                @php
                                    $memberFees = auth()->user()->member->membershipFees()->latest()->take(5)->get();
                                    $pendingFees = auth()->user()->member->pendingFees()->count();
                                @endphp
                                
                                @if($pendingFees > 0)
                                    <div class="bg-yellow-50 dark:bg-yellow-900/30 px-4 py-3 border-l-4 border-yellow-400">
                                        <div class="flex">
                                            <div class="flex-shrink-0">
                                                <svg class="h-5 w-5 text-yellow-400" viewBox="0 0 20 20" fill="currentColor">
                                                    <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                                                </svg>
                                            </div>
                                            <div class="ml-3">
                                                <p class="text-sm text-yellow-700 dark:text-yellow-200">
                                                    You have {{ $pendingFees }} pending fee payments.
                                                    <a href="{{ route('membership-fees.create') }}" class="font-medium underline text-yellow-700 dark:text-yellow-100 hover:text-yellow-600 dark:hover:text-yellow-50">
                                                        Pay now
                                                    </a>
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                                
                                <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                                    <thead class="bg-gray-50 dark:bg-gray-900">
                                        <tr>
                                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Month/Year</th>
                                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Amount</th>
                                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Payment Date</th>
                                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Status</th>
                                            <th scope="col" class="relative px-6 py-3">
                                                <span class="sr-only">Actions</span>
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                                        @forelse($memberFees as $fee)
                                            <tr class="hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors duration-150">
                                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900 dark:text-gray-100">
                                                    {{ date('F', mktime(0, 0, 0, $fee->month, 10)) }} {{ $fee->year }}
                                                </td>
                                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">
                                                    ₹{{ $fee->amount }}
                                                </td>
                                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">
                                                    {{ $fee->payment_date ? date('d M, Y', strtotime($fee->payment_date)) : 'Not paid' }}
                                                </td>
                                                <td class="px-6 py-4 whitespace-nowrap">
                                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $fee->status === 'paid' ? 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200' : ($fee->status === 'pending' ? 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200' : 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200') }}">
                                                        {{ ucfirst($fee->status) }}
                                                    </span>
                                                </td>
                                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                                    <a href="{{ route('membership-fees.show', $fee) }}" class="text-blue-600 hover:text-blue-900 dark:text-blue-400 dark:hover:text-blue-300">Details</a>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="5" class="px-6 py-10 text-center text-gray-500 dark:text-gray-400">
                                                    No membership fees found. <a href="{{ route('membership-fees.create') }}" class="text-blue-600 hover:text-blue-500 dark:text-blue-400">Make your first payment</a>.
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                                
                                @if(count($memberFees) > 0)
                                    <div class="bg-gray-50 dark:bg-gray-700 px-4 py-3 text-right sm:px-6">
                                        <a href="{{ route('membership-fees.index') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm text-sm font-medium text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-800 hover:bg-gray-50 dark:hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                            View All Payments
                                            <svg class="ml-2 -mr-0.5 h-4 w-4" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M10.293 5.293a1 1 0 011.414 0l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414-1.414L12.586 11H5a1 1 0 110-2h7.586l-2.293-2.293a1 1 0 010-1.414z" clip-rule="evenodd" />
                                            </svg>
                                        </a>
                                    </div>
                                @endif
                            </div>
                        </div>
                    @else
                        <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6 text-center">
                            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                            <h3 class="mt-2 text-sm font-medium text-gray-900 dark:text-gray-100">No profile found</h3>
                            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                                You need to create a member profile before managing fees.
                            </p>
                            <div class="mt-6">
                                <a href="{{ route('members.create') }}" class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                    <svg class="-ml-1 mr-2 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                                    </svg>
                                    Create Your Profile
                                </a>
                            </div>
                        </div>
                    @endif
                </div>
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
