<x-app-layout>
    @section('page-title', 'Members Directory')

    @section('content')
        <div class="min-h-screen bg-gradient-to-br from-gray-900 via-gray-800 to-gray-900 relative overflow-hidden">
            <!-- Glassmorphism Background Elements -->
            <div class="absolute inset-0">
                <div class="absolute top-0 left-1/4 w-96 h-96 bg-blue-500/10 rounded-full blur-3xl animate-pulse"></div>
                <div class="absolute bottom-0 right-1/4 w-80 h-80 bg-purple-500/10 rounded-full blur-3xl animate-pulse delay-1000"></div>
                <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 w-64 h-64 bg-indigo-500/5 rounded-full blur-2xl animate-ping"></div>
            </div>
            
            <div class="relative z-10 max-w-7xl mx-auto px-2 sm:px-4 lg:px-8 py-8">
                <div class="mb-8 flex flex-col md:flex-row md:items-center md:justify-between animate-fade-in">
                    <div class="backdrop-blur-xl bg-white/5 border border-white/10 rounded-2xl p-6 mb-4 md:mb-0">
                        <h2 class="text-2xl sm:text-3xl font-bold text-white drop-shadow-lg">Members Directory</h2>
                        <p class="mt-2 text-sm text-gray-300">View and connect with all Yuvans Club members.</p>
                    </div>
                    <div class="flex-shrink-0">
                        <a href="{{ route('members.create') }}" class="inline-flex items-center px-6 py-3 text-sm font-semibold rounded-2xl text-white bg-gradient-to-r from-blue-500/80 to-blue-700/80 hover:from-blue-600/90 hover:to-blue-800/90 backdrop-blur-xl border border-blue-400/30 shadow-2xl hover:shadow-blue-500/25 transform hover:scale-105 focus:outline-none focus:ring-4 focus:ring-blue-500/50 transition-all duration-300">
                            <svg class="-ml-1 mr-2 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                            </svg>
                            Add New Member
                        </a>
                    </div>
                </div>

            <!-- Search and Filter -->
            <div x-data="{ 
                openFilters: false, 
                searchQuery: '{{ request('search') }}',
                filteredMembers: [],
                init() {
                    this.filteredMembers = this.getAllMembers();
                    this.$watch('searchQuery', () => this.filterMembers());
                },
                getAllMembers() {
                    return Array.from(document.querySelectorAll('.member-card')).map(card => ({
                        element: card,
                        name: card.dataset.name.toLowerCase(),
                        mobile: card.dataset.mobile.toLowerCase(),
                        status: card.dataset.status.toLowerCase()
                    }));
                },
                filterMembers() {
                    const query = this.searchQuery.toLowerCase();
                    this.filteredMembers.forEach(member => {
                        const matches = member.name.includes(query) || member.mobile.includes(query);
                        member.element.style.display = matches ? 'block' : 'none';
                    });
                }
            }" class="bg-white/90 dark:bg-gray-800/90 backdrop-blur-sm shadow-[0_20px_50px_rgba(8,_112,_184,_0.7)] rounded-2xl mb-6 overflow-hidden border border-gray-200/50 dark:border-gray-700/50 animate-slide-up transform-gpu">
                <div class="px-4 py-5 sm:p-6">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between space-y-3 sm:space-y-0">
                        <div class="flex-1 min-w-0">
                            <div class="flex w-full md:max-w-md">
                                <div class="relative flex-grow focus-within:z-10">
                                    <input type="text" x-model="searchQuery" id="search" class="focus:ring-blue-400/50 focus:border-blue-400/50 block w-full rounded-l-2xl pl-4 sm:text-sm bg-white/10 border border-white/20 text-white placeholder-gray-300 backdrop-blur-sm shadow-inner" placeholder="Search members...">
                                </div>
                                <button type="button" class="-ml-px relative inline-flex items-center px-4 py-2 border border-blue-400/50 text-sm font-medium rounded-r-2xl text-white bg-gradient-to-r from-blue-500/80 to-blue-600/80 hover:from-blue-600/90 hover:to-blue-700/90 backdrop-blur-sm focus:outline-none focus:ring-1 focus:ring-blue-400/50 shadow-lg transform hover:scale-105 transition-all duration-200">
                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                    </svg>
                                </button>
                            </div>
                        </div>
                        <div>
                            <button @click="openFilters = !openFilters" type="button" class="inline-flex items-center px-4 py-2 border border-white/20 shadow-lg text-sm leading-4 font-medium rounded-2xl text-white bg-white/10 hover:bg-white/20 backdrop-blur-sm focus:outline-none focus:ring-2 focus:ring-blue-400/50 transform hover:scale-105 transition-all duration-200">
                                <svg class="-ml-0.5 mr-2 h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
                                </svg>
                                Filters
                                <svg :class="openFilters ? 'rotate-180' : ''" class="ml-2 h-4 w-4 transition-transform duration-200" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                </svg>
                            </button>
                        </div>
                    </div>
                    
                    <!-- Filter options -->
                    <div x-show="openFilters" x-cloak
                         x-transition:enter="transition ease-out duration-100"
                         x-transition:enter-start="transform opacity-0 scale-95"
                         x-transition:enter-end="transform opacity-100 scale-100"
                         x-transition:leave="transition ease-in duration-75"
                         x-transition:leave-start="transform opacity-100 scale-100"
                         x-transition:leave-end="transform opacity-0 scale-95"
                         class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
                        <div>
                            <label for="status" class="block text-sm font-medium text-gray-200">Status</label>
                            <select id="status" name="status" class="mt-1 block w-full rounded-xl bg-white/10 border border-white/20 text-white backdrop-blur-sm shadow-sm focus:border-blue-400/50 focus:ring-blue-400/50 sm:text-sm">
                                <option value="">All Statuses</option>
                                <option value="active">Active</option>
                                <option value="inactive">Inactive</option>
                                <option value="pending">Pending</option>
                            </select>
                        </div>
                        
                        <div>
                            <label for="sort" class="block text-sm font-medium text-gray-200">Sort By</label>
                            <select id="sort" name="sort" class="mt-1 block w-full rounded-xl bg-white/10 border border-white/20 text-white backdrop-blur-sm shadow-sm focus:border-blue-400/50 focus:ring-blue-400/50 sm:text-sm">
                                <option value="name">Name</option>
                                <option value="created_at">Date Joined</option>
                                <option value="date_of_birth">Date of Birth</option>
                            </select>
                        </div>
                        
                        <div class="sm:col-span-2 lg:col-span-1 flex items-end">
                            <button type="submit" class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-xl text-white bg-gradient-to-r from-blue-500/80 to-blue-600/80 hover:from-blue-600/90 hover:to-blue-700/90 backdrop-blur-sm focus:outline-none focus:ring-2 focus:ring-blue-400/50">
                                Apply Filters
                            </button>
                            <button type="button" class="ml-3 inline-flex justify-center py-2 px-4 border border-white/20 shadow-sm text-sm font-medium rounded-xl text-white bg-white/10 hover:bg-white/20 backdrop-blur-sm focus:outline-none focus:ring-2 focus:ring-white/20">
                                Reset
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Members Grid -->
            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 animate-stagger-in perspective-1000">
                @forelse ($members as $member)
                    <div class="member-card bg-white/95 dark:bg-gray-800/95 backdrop-blur-sm rounded-3xl overflow-hidden border border-gray-200/30 dark:border-gray-700/30 group transform-gpu transition-all duration-700 ease-out hover:scale-[1.05] hover:-translate-y-4 hover:rotate-y-12 shadow-[0_8px_30px_rgb(0,0,0,0.12)] hover:shadow-[0_20px_60px_rgba(59,130,246,0.5)] dark:hover:shadow-[0_20px_60px_rgba(59,130,246,0.3)]" 
                         data-name="{{ $member->name }}" 
                         data-mobile="{{ $member->mobile }}" 
                         data-status="{{ $member->status }}"
                         style="transform-style: preserve-3d;">
                        <div class="relative h-48 overflow-hidden">
                            @if($member->photo)
                                <img src="{{ Storage::url($member->photo) }}" alt="{{ $member->name }}" class="absolute h-full w-full object-cover transition-transform duration-700 group-hover:scale-110">
                            @else
                                <div class="absolute inset-0 bg-gradient-to-br from-blue-500 via-purple-600 to-indigo-700 flex items-center justify-center transition-all duration-700 group-hover:from-blue-600 group-hover:via-purple-700 group-hover:to-indigo-800">
                                    <span class="text-white text-4xl font-bold transform transition-all duration-700 group-hover:scale-125 group-hover:rotate-12">{{ substr($member->name, 0, 1) }}</span>
                                </div>
                            @endif
                            <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                            <div class="absolute bottom-0 left-0 right-0 p-4 transform translate-y-2 group-hover:translate-y-0 transition-transform duration-500">
                                <h3 class="text-lg font-bold text-white truncate drop-shadow-lg">{{ $member->name }}</h3>
                            </div>
                            <div class="absolute top-3 right-3">
                                <span class="inline-flex items-center px-3 py-1.5 rounded-full text-xs font-bold shadow-2xl backdrop-blur-sm border border-white/20 {{ $member->status === 'active' ? 'bg-gradient-to-r from-green-400/90 to-green-600/90 text-white' : ($member->status === 'inactive' ? 'bg-gradient-to-r from-red-400/90 to-red-600/90 text-white' : 'bg-gradient-to-r from-yellow-400/90 to-orange-500/90 text-white') }} transform hover:scale-110 transition-all duration-300 hover:rotate-3">
                                    {{ ucfirst($member->status) }}
                                </span>
                            </div>
                            <!-- 3D Floating Elements -->
                            <div class="absolute top-4 left-4 w-2 h-2 bg-white/30 rounded-full animate-pulse"></div>
                            <div class="absolute top-8 left-8 w-1 h-1 bg-white/20 rounded-full animate-ping"></div>
                        </div>
                        <div class="p-5 relative">
                            <!-- Subtle 3D background pattern -->
                            <div class="absolute inset-0 opacity-5 bg-gradient-to-br from-blue-500 to-purple-600 transform rotate-1 scale-105 rounded-b-3xl"></div>
                            <div class="relative z-10">
                                <div class="flex items-center text-sm text-gray-200 mb-3">
                                    <div class="flex-shrink-0 mr-3 p-1.5 rounded-lg bg-blue-500/20 backdrop-blur-sm">
                                        <svg class="h-4 w-4 text-blue-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                        </svg>
                                    </div>
                                    <span class="font-medium">{{ $member->mobile }}</span>
                                </div>
                                
                                @if($member->date_of_birth)
                                    <div class="flex items-center text-sm text-gray-200 mb-4">
                                        <div class="flex-shrink-0 mr-3 p-1.5 rounded-lg bg-purple-500/20 backdrop-blur-sm">
                                            <svg class="h-4 w-4 text-purple-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                            </svg>
                                        </div>
                                        <span class="font-medium">{{ date('d M, Y', strtotime($member->date_of_birth)) }}</span>
                                    </div>
                                @endif
                                
                                <div class="flex justify-end space-x-3">
                                    <a href="{{ route('members.show', $member) }}" class="inline-flex items-center px-4 py-2 text-xs font-bold rounded-xl text-white bg-gradient-to-r from-blue-500 to-blue-600 hover:from-blue-600 hover:to-blue-700 shadow-lg hover:shadow-xl transform hover:scale-110 hover:-translate-y-1 focus:outline-none focus:ring-4 focus:ring-blue-500/50 transition-all duration-300 border border-blue-400/30">
                                        <svg class="w-3 h-3 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                        </svg>
                                        View
                                    </a>
                                    <a href="{{ route('members.edit', $member) }}" class="inline-flex items-center px-4 py-2 text-xs font-bold rounded-xl text-white bg-white/20 hover:bg-white/30 backdrop-blur-sm shadow-lg hover:shadow-xl transform hover:scale-110 hover:-translate-y-1 focus:outline-none focus:ring-4 focus:ring-white/20 transition-all duration-300 border border-white/30">
                                        <svg class="w-3 h-3 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                        </svg>
                                        Edit
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="sm:col-span-2 lg:col-span-3 xl:col-span-4 flex flex-col items-center justify-center py-12 px-4 text-center">
                        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                        </svg>
                        <h3 class="mt-2 text-sm font-medium text-gray-900 dark:text-gray-100">No members found</h3>
                        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                            Get started by creating a new member profile.
                        </p>
                        <div class="mt-6">
                            <a href="{{ route('members.create') }}" class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                <svg class="-ml-1 mr-2 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                                </svg>
                                Add New Member
                            </a>
                        </div>
                    </div>
                @endforelse
            </div>

            <!-- Pagination -->
            @if($members->hasPages())
                <div class="mt-6 flex justify-center">
                    {{ $members->links() }}
                </div>
            @endif
            </div>
        </div>
    @endsection

    @section('styles')
    <style>
        .perspective-1000 {
            perspective: 1000px;
        }
        
        .member-card {
            transform-style: preserve-3d;
            backface-visibility: hidden;
        }
        
        .member-card:hover {
            transform: translateY(-16px) rotateX(5deg) rotateY(-5deg) scale(1.05);
        }
        
        @keyframes float {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-10px) rotate(2deg); }
        }
        
        .member-card:nth-child(odd) {
            animation: float 6s ease-in-out infinite;
        }
        
        .member-card:nth-child(even) {
            animation: float 6s ease-in-out infinite reverse;
        }
        
        .member-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(45deg, rgba(59, 130, 246, 0.2), rgba(147, 51, 234, 0.2));
            border-radius: 24px;
            opacity: 0;
            transition: opacity 0.3s ease;
            z-index: -1;
        }
        
        .member-card:hover::before {
            opacity: 1;
        }
        
        .member-card::after {
            content: '';
            position: absolute;
            top: -2px;
            left: -2px;
            right: -2px;
            bottom: -2px;
            background: linear-gradient(45deg, rgba(59, 130, 246, 0.5), rgba(139, 92, 246, 0.5), rgba(6, 182, 212, 0.5), rgba(16, 185, 129, 0.5));
            border-radius: 26px;
            opacity: 0;
            z-index: -2;
            transition: opacity 0.3s ease;
        }
        
        .member-card:hover::after {
            opacity: 0.3;
        }
        
        .rotate-y-12 {
            transform: rotateY(12deg);
        }
        
        .animate-stagger-in > * {
            animation: staggerIn 0.6s ease-out forwards;
            opacity: 0;
            transform: translateY(20px);
        }
        
        .animate-stagger-in > *:nth-child(1) { animation-delay: 0.1s; }
        .animate-stagger-in > *:nth-child(2) { animation-delay: 0.2s; }
        .animate-stagger-in > *:nth-child(3) { animation-delay: 0.3s; }
        .animate-stagger-in > *:nth-child(4) { animation-delay: 0.4s; }
        .animate-stagger-in > *:nth-child(5) { animation-delay: 0.5s; }
        .animate-stagger-in > *:nth-child(6) { animation-delay: 0.6s; }
        .animate-stagger-in > *:nth-child(7) { animation-delay: 0.7s; }
        .animate-stagger-in > *:nth-child(8) { animation-delay: 0.8s; }
        
        @keyframes staggerIn {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .transform-gpu {
            transform: translateZ(0);
            will-change: transform;
        }
    </style>
    @endsection
</x-app-layout>
