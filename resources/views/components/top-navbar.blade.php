<!-- Top navbar -->
<div class="sticky top-0 z-20 flex-shrink-0 h-16">
    <div class="w-full">
        <div class="nav-container flex justify-between items-center 
                    bg-gradient-to-r from-[#8d9db6] via-[#7ea28b] to-[#667b97]
                    backdrop-blur-lg border-b border-white/20
                    shadow-[0_4px_20px_rgba(0,0,0,0.15)] px-6 py-3 h-16 relative">
            
            <!-- Left section: Mobile menu button + Page title -->
            <div class="flex items-center">
                <button @click="toggleSidebar" type="button" class="lg:hidden inline-flex items-center justify-center p-2 rounded-full text-white hover:bg-white/10 focus:outline-none transition-colors">
                    <span class="sr-only">Open sidebar</span>
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                    </svg>
                </button>
                
                <!-- Page title -->
                <h1 class="text-lg sm:text-xl font-bold text-white ml-2 drop-shadow truncate">@yield('page-title', 'Yuvans Club KVM')</h1>
            </div>
            
            <!-- Right section: Profile dropdown -->
            <div class="flex items-center space-x-3">
                <div class="relative" x-data="{ open: false }">
                    <button @click="open = !open" class="flex items-center space-x-2 px-3 py-2 rounded-xl bg-white/10 hover:bg-white/20 focus:outline-none transition-all duration-200 border border-white/20 profile-dropdown-mobile sm:px-3" id="user-menu-button" aria-expanded="false" aria-haspopup="true">
                        <img class="h-8 w-8 rounded-full object-cover border-2 border-white/30" src="{{ auth()->user() && auth()->user()->member && auth()->user()->member->photo ? Storage::url(auth()->user()->member->photo) : 'https://ui-avatars.com/api/?name=' . urlencode(auth()->user() ? auth()->user()->name : 'User') . '&color=FFFFFF&background=667b97' }}" alt="User avatar">
                        <div class="hidden sm:block text-left profile-info">
                            <p class="text-sm font-medium text-white">{{ auth()->user() ? auth()->user()->name : 'User' }}</p>
                            <p class="text-xs text-white/70">{{ auth()->user() && auth()->user()->isAdmin() ? 'Administrator' : 'Member' }}</p>
                        </div>
                        <svg class="h-4 w-4 text-white/70" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </button>
                    
                    <!-- Profile Dropdown Menu -->
                    <div x-cloak x-show="open" 
                         @click.away="open = false" 
                         x-transition:enter="transition ease-out duration-200"
                         x-transition:enter-start="transform opacity-0 scale-95"
                         x-transition:enter-end="transform opacity-100 scale-100"
                         x-transition:leave="transition ease-in duration-150"
                         x-transition:leave-start="transform opacity-100 scale-100"
                         x-transition:leave-end="transform opacity-0 scale-95"
                         class="origin-top-right absolute right-0 mt-3 w-64 rounded-2xl shadow-2xl py-2 bg-white backdrop-blur-lg border border-gray-200 focus:outline-none z-50" 
                         role="menu" 
                         aria-orientation="vertical" 
                         aria-labelledby="user-menu-button" 
                         tabindex="-1">
                        
                        <!-- User Info Header -->
                        <div class="px-4 py-3 border-b border-gray-100">
                            <div class="flex items-center space-x-3">
                                <img class="h-10 w-10 rounded-full object-cover" src="{{ auth()->user() && auth()->user()->member && auth()->user()->member->photo ? Storage::url(auth()->user()->member->photo) : 'https://ui-avatars.com/api/?name=' . urlencode(auth()->user() ? auth()->user()->name : 'User') . '&color=FFFFFF&background=667b97' }}" alt="User avatar">
                                <div>
                                    <p class="text-sm font-semibold text-gray-900">{{ auth()->user() ? auth()->user()->name : 'User' }}</p>
                                    <p class="text-xs text-gray-500">{{ auth()->user() ? auth()->user()->email : '' }}</p>
                                    @if(auth()->user() && auth()->user()->isAdmin())
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800 mt-1">
                                            Administrator
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </div>
                        
                        <!-- Menu Items -->
                        <div class="py-2">
                            <a href="{{ route('profile.edit') }}" @click="showLoading(); open = false" class="flex items-center px-4 py-3 text-sm text-gray-700 hover:bg-gray-50 transition-colors" role="menuitem">
                                <svg class="mr-3 h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                </svg>
                                Your Profile
                            </a>
                            
                            @if(auth()->user() && auth()->user()->isAdmin())
                            <a href="{{ route('admin.index') }}" @click="showLoading(); open = false" class="flex items-center px-4 py-3 text-sm text-gray-700 hover:bg-gray-50 transition-colors" role="menuitem">
                                <svg class="mr-3 h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                                </svg>
                                Admin Dashboard
                            </a>
                            @endif
                            
                            <div class="border-t border-gray-100 my-2"></div>
                            
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <a href="{{ route('logout') }}" @click="showLoading(); open = false" onclick="event.preventDefault(); this.closest('form').submit();" class="flex items-center px-4 py-3 text-sm text-red-600 hover:bg-red-50 transition-colors" role="menuitem">
                                    <svg class="mr-3 h-5 w-5 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                                    </svg>
                                    Sign Out
                                </a>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
