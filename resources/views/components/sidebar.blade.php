<!-- Sidebar -->
<div x-cloak 
     x-data="{ hoveredItem: null }"
     :class="{ 'translate-x-0': sidebarOpen, '-translate-x-full': !sidebarOpen }" 
     class="fixed inset-y-0 left-0 z-50 w-64 bg-gradient-to-br from-[#8d9db6] to-[#4a5568] text-white transform transition-all duration-300 ease-out lg:translate-x-0 lg:relative lg:flex-shrink-0 lg:z-0 lg:rounded-r-3xl backdrop-blur-sm flex flex-col max-h-screen lg:block border-r border-white/10 lg:shadow-[0_20px_50px_rgba(8,_112,_184,_0.7)]" :style="sidebarOpen ? 'box-shadow: 0 20px 50px rgba(8, 112, 184, 0.7)' : ''">

    
    <!-- Sidebar Header -->
    <div class="flex items-center justify-between h-20 px-6 border-b border-white/20 bg-gradient-to-r from-[#667b97]/80 to-[#4a5568]/80 backdrop-filter backdrop-blur-lg shadow-lg transition-all duration-300 hover:shadow-xl">
        <div class="flex items-center space-x-3 group" 
             x-data="{ hovered: false }" 
             @mouseenter="hovered = true" 
             @mouseleave="hovered = false">
            <div class="w-12 h-12 bg-white/20 rounded-full flex items-center justify-center shadow-lg transform transition-all duration-300 group-hover:scale-110 group-hover:rotate-3 group-hover:shadow-[0_0_15px_rgba(255,255,255,0.5)]">
                <img src="{{ asset('images/logo.png') }}" alt="Yuvans Club Logo" class="h-10 w-10 rounded-full object-cover">
            </div>
            <span class="text-xl font-bold text-white tracking-wide transform transition-all duration-300 group-hover:translate-x-1 group-hover:text-white/90" style="text-shadow: 0 2px 4px rgba(0,0,0,0.3);">Yuvans Club</span>
        </div>
        <button @click="closeSidebar" 
                @mouseenter="$el.classList.add('rotate-90')" 
                @mouseleave="$el.classList.remove('rotate-90')"
                class="w-10 h-10 rounded-full bg-white/10 hover:bg-white/20 flex items-center justify-center transition-all duration-300 hover:shadow-[0_0_10px_rgba(255,255,255,0.3)] lg:hidden">
            <svg class="h-6 w-6 transition-transform duration-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
            </svg>
        </button>
    </div>
    
    <!-- Navigation Menu -->
    <nav class="flex-1 p-4 overflow-y-auto space-y-2 min-h-0 sidebar-scroll">
        <div class="space-y-2">
            <!-- Main Navigation -->
            <a href="{{ route('dashboard') }}" 
               @click="showLoading(); window.innerWidth < 1024 && closeSidebar()" 
               @mouseenter="hoveredItem = 'dashboard'" 
               @mouseleave="hoveredItem = null"
               class="{{ request()->routeIs('dashboard') ? 'bg-white/20' : 'hover:bg-white/10' }} text-white group flex items-center px-4 py-3 text-base font-medium rounded-xl transition-all duration-300 relative overflow-hidden">
                <div class="absolute inset-0 bg-gradient-to-r from-white/0 via-white/5 to-white/0 transform translate-x-[-100%] group-hover:translate-x-[100%] transition-all duration-700"></div>
                <svg class="mr-3 h-6 w-6 text-white/80 transition-transform duration-300 group-hover:scale-110" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                </svg>
                <span class="relative transform transition-all duration-300 group-hover:translate-x-1" :class="{'font-semibold': hoveredItem === 'dashboard'}">Dashboard</span>
            </a>

            <!-- Communications Section -->
            <div class="pt-4 border-t border-white/20" x-data="{ open: true }">
                <h3 @click="open = !open" class="px-4 text-sm font-semibold text-white/90 uppercase tracking-wider mb-3 flex items-center justify-between cursor-pointer transform transition-all hover:translate-x-1 hover:text-white" style="text-shadow: 0 1px 2px rgba(0,0,0,0.3);">
                    <span>Communications</span>
                    <svg :class="{'rotate-180': open}" class="w-5 h-5 transition-transform duration-300" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                    </svg>
                </h3>
                <div x-show="open" class="space-y-1.5 transition-all duration-300">
                    <a href="{{ route('announcements.index') }}" 
                       @click="showLoading(); window.innerWidth < 1024 && closeSidebar()" 
                       @mouseenter="hoveredItem = 'announcements'" 
                       @mouseleave="hoveredItem = null"
                       class="{{ request()->routeIs('announcements.*') ? 'bg-white/20' : 'hover:bg-white/10' }} text-white group flex items-center px-4 py-3 text-base font-medium rounded-xl transition-all duration-300 relative overflow-hidden">
                        <div class="absolute inset-0 bg-gradient-to-r from-white/0 via-white/5 to-white/0 transform translate-x-[-100%] group-hover:translate-x-[100%] transition-all duration-700"></div>
                        <svg class="mr-3 h-6 w-6 text-white/80 transition-transform duration-300 group-hover:scale-110" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"></path>
                        </svg>
                        <span class="relative transform transition-all duration-300 group-hover:translate-x-1" :class="{'font-semibold': hoveredItem === 'announcements'}">Announcements</span>
                    </a>
                    
                    <a href="{{ route('events.index') }}" 
                       @click="showLoading(); window.innerWidth < 1024 && closeSidebar()" 
                       @mouseenter="hoveredItem = 'events'" 
                       @mouseleave="hoveredItem = null"
                       class="{{ request()->routeIs('events.*') ? 'bg-white/20' : 'hover:bg-white/10' }} text-white group flex items-center px-4 py-3 text-base font-medium rounded-xl transition-all duration-300 relative overflow-hidden">
                        <div class="absolute inset-0 bg-gradient-to-r from-white/0 via-white/5 to-white/0 transform translate-x-[-100%] group-hover:translate-x-[100%] transition-all duration-700"></div>
                        <svg class="mr-3 h-6 w-6 text-white/80 transition-transform duration-300 group-hover:scale-110" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3a2 2 0 012-2h8a2 2 0 012 2v4m0 0V7a2 2 0 01-2 2H10a2 2 0 01-2-2V7m0 0v11a2 2 0 002 2h8a2 2 0 002-2V7"></path>
                        </svg>
                        <span class="relative transform transition-all duration-300 group-hover:translate-x-1" :class="{'font-semibold': hoveredItem === 'events'}">Events</span>
                    </a>
                    
                    @can('admin-access')
                        <a href="{{ route('mails.index') }}" 
                           @click="showLoading(); window.innerWidth < 1024 && closeSidebar()" 
                           @mouseenter="hoveredItem = 'mails'" 
                           @mouseleave="hoveredItem = null"
                           class="{{ request()->routeIs('mails.*') ? 'bg-white/20' : 'hover:bg-white/10' }} text-white group flex items-center px-4 py-3 text-base font-medium rounded-xl transition-all duration-300 relative overflow-hidden">
                            <div class="absolute inset-0 bg-gradient-to-r from-white/0 via-white/5 to-white/0 transform translate-x-[-100%] group-hover:translate-x-[100%] transition-all duration-700"></div>
                            <svg class="mr-3 h-6 w-6 text-white/80 transition-transform duration-300 group-hover:scale-110" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 4.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                            </svg>
                            <span class="relative transform transition-all duration-300 group-hover:translate-x-1" :class="{'font-semibold': hoveredItem === 'mails'}">Mail Center</span>
                        </a>
                    @endcan
                    
                    <a href="{{ route('notifications.index') }}" 
                       @click="showLoading(); window.innerWidth < 1024 && closeSidebar()" 
                       @mouseenter="hoveredItem = 'notifications'" 
                       @mouseleave="hoveredItem = null"
                       class="{{ request()->routeIs('notifications.*') ? 'bg-white/20' : 'hover:bg-white/10' }} text-white group flex items-center px-4 py-3 text-base font-medium rounded-xl transition-all duration-300 relative overflow-hidden">
                        <div class="absolute inset-0 bg-gradient-to-r from-white/0 via-white/5 to-white/0 transform translate-x-[-100%] group-hover:translate-x-[100%] transition-all duration-700"></div>
                        <svg class="mr-3 h-6 w-6 text-white/80 transition-transform duration-300 group-hover:scale-110" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-5 5v-5zM9 7H4l5-5v5zm6 10V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2h6a2 2 0 002-2z"></path>
                        </svg>
                        <span class="relative transform transition-all duration-300 group-hover:translate-x-1 flex items-center" :class="{'font-semibold': hoveredItem === 'notifications'}">
                            Notifications
                            @if(Auth::user()->unreadNotificationsCount() > 0)
                                <span class="ml-2 inline-flex items-center justify-center px-2 py-1 text-xs font-bold leading-none text-white bg-red-600 rounded-full">
                                    {{ Auth::user()->unreadNotificationsCount() }}
                                </span>
                            @endif
                        </span>
                    </a>
                </div>
            </div>

            @can('financial-access')
                <a href="{{ route('financial-reports.index') }}" 
                   @click="showLoading(); window.innerWidth < 1024 && closeSidebar()" 
                   @mouseenter="hoveredItem = 'financial-reports'" 
                   @mouseleave="hoveredItem = null"
                   class="{{ request()->routeIs('financial-reports.*') ? 'bg-white/20' : 'hover:bg-white/10' }} text-white group flex items-center px-4 py-3 text-base font-medium rounded-xl transition-all duration-300 relative overflow-hidden">
                    <div class="absolute inset-0 bg-gradient-to-r from-white/0 via-white/5 to-white/0 transform translate-x-[-100%] group-hover:translate-x-[100%] transition-all duration-700"></div>
                    <svg class="mr-3 h-6 w-6 text-white/80 transition-transform duration-300 group-hover:scale-110" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                    <span class="relative transform transition-all duration-300 group-hover:translate-x-1" :class="{'font-semibold': hoveredItem === 'financial-reports'}">Financial Reports</span>
                </a>
            @endcan
            
            @if(auth()->user() && auth()->user()->isAdmin())
            <div class="mt-6 pt-6 border-t border-white/20" x-data="{ open: true }" x-init="$watch('open', value => {
                if (value) {
                    $nextTick(() => {
                        $el.querySelector('.admin-menu').style.maxHeight = $el.querySelector('.admin-menu').scrollHeight + 'px';
                    });
                } else {
                    $el.querySelector('.admin-menu').style.maxHeight = '0px';
                }
            })">
                <h3 @click="open = !open" class="px-4 text-sm font-semibold text-white/90 uppercase tracking-wider mb-3 flex items-center justify-between cursor-pointer transform transition-all hover:translate-x-1 hover:text-white" style="text-shadow: 0 1px 2px rgba(0,0,0,0.3);">
                    <span>Admin</span>
                    <svg :class="{'rotate-180': open}" class="w-5 h-5 transition-transform duration-300" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                    </svg>
                </h3>
                <div class="space-y-1.5 admin-menu transition-all duration-300 overflow-hidden" style="max-height: 1000px;">
                    <a href="{{ route('admin.members') }}" 
                       @click="showLoading(); window.innerWidth < 1024 && closeSidebar()" 
                       @mouseenter="hoveredItem = 'members'" 
                       @mouseleave="hoveredItem = null"
                       class="{{ request()->routeIs('admin.members') ? 'bg-white/20' : 'hover:bg-white/10' }} text-white group flex items-center px-4 py-3 text-base font-medium rounded-xl transition-all duration-300 relative overflow-hidden">
                        <div class="absolute inset-0 bg-gradient-to-r from-white/0 via-white/5 to-white/0 transform translate-x-[-100%] group-hover:translate-x-[100%] transition-all duration-700"></div>
                        <svg class="mr-3 h-6 w-6 text-white/80 transition-transform duration-300 group-hover:scale-110" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                        </svg>
                        <span class="relative transform transition-all duration-300 group-hover:translate-x-1" :class="{'font-semibold': hoveredItem === 'members'}">Manage Members</span>
                    </a>
                    <a href="{{ route('admin.fees') }}" 
                       @click="showLoading(); window.innerWidth < 1024 && closeSidebar()" 
                       @mouseenter="hoveredItem = 'fees'" 
                       @mouseleave="hoveredItem = null"
                       class="{{ request()->routeIs('admin.fees') ? 'bg-white/20' : 'hover:bg-white/10' }} text-white group flex items-center px-4 py-3 text-base font-medium rounded-xl transition-all duration-300 relative overflow-hidden">
                        <div class="absolute inset-0 bg-gradient-to-r from-white/0 via-white/5 to-white/0 transform translate-x-[-100%] group-hover:translate-x-[100%] transition-all duration-700"></div>
                        <svg class="mr-3 h-6 w-6 text-white/80 transition-transform duration-300 group-hover:scale-110" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
                        </svg>
                        <span class="relative transform transition-all duration-300 group-hover:translate-x-1" :class="{'font-semibold': hoveredItem === 'fees'}">Finance Management</span>
                    </a>
                    <a href="{{ route('admin.reports') }}" 
                       @click="showLoading(); window.innerWidth < 1024 && closeSidebar()" 
                       @mouseenter="hoveredItem = 'reports'" 
                       @mouseleave="hoveredItem = null"
                       class="{{ request()->routeIs('admin.reports') ? 'bg-white/20' : 'hover:bg-white/10' }} text-white group flex items-center px-4 py-3 text-base font-medium rounded-xl transition-all duration-300 relative overflow-hidden">
                        <div class="absolute inset-0 bg-gradient-to-r from-white/0 via-white/5 to-white/0 transform translate-x-[-100%] group-hover:translate-x-[100%] transition-all duration-700"></div>
                        <svg class="mr-3 h-6 w-6 text-white/80 transition-transform duration-300 group-hover:scale-110" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                        <span class="relative transform transition-all duration-300 group-hover:translate-x-1" :class="{'font-semibold': hoveredItem === 'reports'}">Reports</span>
                    </a>
                </div>
            </div>
            @endif
        </div>
        
        <!-- Logout section -->
        <div class="flex-shrink-0 pt-6 border-t border-white/20 mt-4">
            <div class="space-y-1">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <a href="{{ route('logout') }}" 
                       @click="showLoading()" 
                       @mouseenter="hoveredItem = 'logout'" 
                       @mouseleave="hoveredItem = null"
                       onclick="event.preventDefault(); this.closest('form').submit();" 
                       class="text-white hover:bg-white/10 group flex items-center px-4 py-3 text-base font-medium rounded-xl transition-all duration-300 relative overflow-hidden">
                        <div class="absolute inset-0 bg-gradient-to-r from-red-500/10 via-red-500/20 to-red-500/10 transform translate-x-[-100%] group-hover:translate-x-[100%] transition-all duration-700"></div>
                        <svg class="mr-3 h-6 w-6 text-white/80 transition-transform duration-300 group-hover:scale-110 group-hover:rotate-12" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                        </svg>
                        <span class="relative transform transition-all duration-300 group-hover:translate-x-1 group-hover:text-red-100" :class="{'font-semibold': hoveredItem === 'logout'}">Logout</span>
                    </a>
                </form>
            </div>
        </div>
    </nav>
</div>
