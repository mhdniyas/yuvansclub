<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Yuvans Club KVM') }}</title>

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        
        <!-- Ice Grey Metallic Theme -->
        <link rel="stylesheet" href="{{ asset('css/ice-grey-metallic.css') }}">
        
        <!-- Custom Styles -->
        <style>
            /* Mobile responsive fixes */
            @media (max-width: 1024px) {
                .main-content {
                    padding-bottom: 100px;
                }
                
                body {
                    overflow-y: auto;
                }
                
                .flex.h-screen {
                    min-height: 100vh;
                }
            }
            
            @media (max-width: 768px) {
                .nav-container {
                    padding: 12px 16px;
                }
                
                .grid {
                    gap: 12px;
                }
                
                /* Mobile profile button adjustments */
                .profile-dropdown-mobile {
                    padding: 8px 12px;
                }
                
                .profile-dropdown-mobile .profile-info {
                    display: none;
                }
            }
        </style>
    </head>
        <body class="font-sans antialiased min-h-screen flex flex-col h-full text-gray-900 overflow-hidden ice-grey-theme">
        <div x-data="{ 
            sidebarOpen: false,
            loading: false,
            toggleSidebar() {
                this.sidebarOpen = !this.sidebarOpen;
            },
            closeSidebar() {
                this.sidebarOpen = false;
            },
            showLoading() {
                this.loading = true;
            }
        }" class="flex h-screen overflow-hidden lg:overflow-auto">
            <!-- Loading Overlay -->
            <div x-show="loading" x-cloak class="fixed inset-0 z-[9999] bg-black/50 backdrop-blur-sm flex items-center justify-center">
                <div class="w-full gap-x-2 flex justify-center items-center">
                    <div class="w-5 bg-[#d991c2] animate-pulse h-5 rounded-full animate-bounce"></div>
                    <div class="w-5 animate-pulse h-5 bg-[#9869b8] rounded-full animate-bounce"></div>
                    <div class="w-5 h-5 animate-pulse bg-[#6756cc] rounded-full animate-bounce"></div>
                </div>
            </div>
            <!-- Mobile sidebar backdrop -->
            <div x-cloak x-show="sidebarOpen" 
                 x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="opacity-0"
                 x-transition:enter-end="opacity-100"
                 x-transition:leave="transition ease-in duration-300"
                 x-transition:leave-start="opacity-100"
                 x-transition:leave-end="opacity-0"
                 @click="closeSidebar"
                 class="fixed inset-0 z-40 bg-black/60 backdrop-blur-sm lg:hidden"></div>
            
            <!-- Sidebar Component -->
            <x-sidebar />
            
            <!-- Content area -->
            <div class="flex-1 flex flex-col min-w-0">
                <!-- Top Navbar Component -->
                <x-top-navbar />
                
                <!-- Main content -->
                <main class="flex-1 overflow-y-auto focus:outline-none main-content">
                    <div class="py-6 px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto">
                        <!-- Flash messages -->
                        @if (session('success'))
                            <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 5000)" class="mb-4 mx-4 bg-green-50 dark:bg-green-900/30 border-l-4 border-green-500 p-4 relative rounded-lg shadow-sm">
                                <div class="flex">
                                    <div class="flex-shrink-0">
                                        <svg class="h-5 w-5 text-green-400" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                                        </svg>
                                    </div>
                                    <div class="ml-3">
                                        <p class="text-sm text-green-700 dark:text-green-300">{{ session('success') }}</p>
                                    </div>
                                    <div class="absolute top-0 right-0 mr-2 mt-2">
                                        <button @click="show = false" class="text-green-400 hover:text-green-500 focus:outline-none">
                                            <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                                            </svg>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        @endif
                        
                        @if (session('error'))
                            <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 5000)" class="mb-4 mx-4 bg-red-50 dark:bg-red-900/30 border-l-4 border-red-500 p-4 relative rounded-lg shadow-sm">
                                <div class="flex">
                                    <div class="flex-shrink-0">
                                        <svg class="h-5 w-5 text-red-400" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path>
                                        </svg>
                                    </div>
                                    <div class="ml-3">
                                        <p class="text-sm text-red-700 dark:text-red-300">{{ session('error') }}</p>
                                    </div>
                                    <div class="absolute top-0 right-0 mr-2 mt-2">
                                        <button @click="show = false" class="text-red-400 hover:text-red-500 focus:outline-none">
                                            <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                                            </svg>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        @endif
                        
                        @yield('content')
                    </div>
                </main>
                
                @auth
                    <x-bottom-navigation />
                @endauth
            </div>
        </div>
        
        @yield('scripts')
    </body>
</html>
