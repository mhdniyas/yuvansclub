<div class="bottom-navigation-buttons fixed bottom-0 left-0 right-0 w-full z-[9999] lg:hidden" 
     x-data="{ loading: false }" 
     @show-loading.window="loading = true">
    <!-- Loading Overlay for Bottom Nav -->
    <div x-show="loading" x-cloak class="fixed inset-0 z-[10000] bg-black/50 backdrop-blur-sm flex items-center justify-center">
        <div class="w-full gap-x-2 flex justify-center items-center">
            <div class="w-5 bg-[#d991c2] animate-pulse h-5 rounded-full animate-bounce"></div>
            <div class="w-5 animate-pulse h-5 bg-[#9869b8] rounded-full animate-bounce"></div>
            <div class="w-5 h-5 animate-pulse bg-[#6756cc] rounded-full animate-bounce"></div>
        </div>
    </div>
    <div class="max-w-md mx-auto px-2 sm:px-4 py-2">
        <div class="bg-gradient-to-r from-[#8d9db6] via-[#7ea28b] to-[#667b97] 
                    backdrop-blur-lg border border-white/20 rounded-2xl shadow-2xl px-2 py-2">
            <div class="flex justify-around items-center space-x-1">
                <!-- Dashboard -->
                <a href="{{ route('dashboard') }}" 
                   @click="loading = true; $dispatch('show-loading')"
                   class="{{ request()->routeIs('dashboard') ? 'bg-white/20' : 'hover:bg-white/10' }} 
                          flex flex-col items-center px-3 py-2 rounded-xl transition-all duration-200">
                    <svg class="w-6 h-6 text-white/90 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                    </svg>
                    <span class="text-xs text-white/90 font-medium">Dashboard</span>
                </a>
                
                <!-- Members -->
                <a href="{{ route('members.index') }}" 
                   @click="loading = true; $dispatch('show-loading')"
                   class="{{ request()->routeIs('members.*') ? 'bg-white/20' : 'hover:bg-white/10' }} 
                          flex flex-col items-center px-3 py-2 rounded-xl transition-all duration-200">
                    <svg class="w-6 h-6 text-white/90 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                    </svg>
                    <span class="text-xs text-white/90 font-medium">Members</span>
                </a>
                
                <!-- Fees -->
                <a href="{{ route('membership-fees.index') }}" 
                   @click="loading = true; $dispatch('show-loading')"
                   class="{{ request()->routeIs('membership-fees.*') ? 'bg-white/20' : 'hover:bg-white/10' }} 
                          flex flex-col items-center px-3 py-2 rounded-xl transition-all duration-200">
                    <svg class="w-6 h-6 text-white/90 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <span class="text-xs text-white/90 font-medium">Fees</span>
                </a>
                
                <!-- Profile -->
                <a href="{{ route('profile.edit') }}" 
                   @click="loading = true; $dispatch('show-loading')"
                   class="{{ request()->routeIs('profile.*') ? 'bg-white/20' : 'hover:bg-white/10' }} 
                          flex flex-col items-center px-3 py-2 rounded-xl transition-all duration-200">
                    <svg class="w-6 h-6 text-white/90 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                    </svg>
                    <span class="text-xs text-white/90 font-medium">Profile</span>
                </a>
            </div>
        </div>
    </div>
</div>
