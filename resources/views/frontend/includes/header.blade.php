{{-- Palestine Support Banner --}}
<div class="relative px-4 py-2 overflow-hidden text-center text-white bg-gradient-to-r from-green-500 via-white to-black">
    <div class="absolute inset-0 bg-black bg-opacity-10"></div>
    <div class="relative z-10 flex items-center justify-center space-x-2 text-sm font-semibold">
        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none">
            <!-- Correct Palestinian Flag -->
            <rect width="24" height="24" fill="#FFFFFF"/> <!-- White background -->
            <rect width="24" height="8" fill="#007A3D"/> <!-- Green stripe -->
            <rect y="16" width="24" height="8" fill="#000000"/> <!-- Black stripe -->
            <polygon points="0,0 0,24 8,12" fill="#CE1126"/> <!-- Red triangle -->
        </svg>
        <span>📚 BookShare Stands with Palestine - Free Palestine! 🇵🇸</span>
        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none">
            <rect width="24" height="24" fill="#FFFFFF"/>
            <rect width="24" height="8" fill="#007A3D"/>
            <rect y="16" width="24" height="8" fill="#000000"/>
            <polygon points="0,0 0,24 8,12" fill="#CE1126"/>
        </svg>
    </div>
</div>

<nav class="bg-white border-b border-gray-200 shadow-sm dark:bg-gray-900 dark:border-gray-700">
    <div class="px-4 mx-auto max-w-7xl sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <!-- Logo -->
            <div class="flex items-center">
                <a href="{{ route('frontend.index') }}" class="flex items-center space-x-3">
                    <div class="flex items-center justify-center w-10 h-10 bg-teal-600 rounded-lg">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                        </svg>
                    </div>
                    <span class="text-xl font-bold text-gray-900 dark:text-white">BookShare</span>
                </a>
            </div>

            <!-- Desktop Navigation -->
            <div class="hidden space-x-1 sm:flex sm:items-center">
                <x-frontend.nav-item :active="request()->routeIs('frontend.index')" href="{{ route('frontend.index') }}">
                    Home
                </x-frontend.nav-item>
                <x-frontend.nav-item :href="route('frontend.books.index')" :active="request()->routeIs('frontend.books.*')">
                    Browse Books
                </x-frontend.nav-item>
                
                @auth
                <!-- Borrowing System Links - ONLY FOR LOGGED IN USERS (From current) -->
                <x-frontend.nav-item :href="route('frontend.borrow.index')" :active="request()->routeIs('frontend.borrow.index')">
                    Borrow Books
                </x-frontend.nav-item>
                <x-frontend.nav-item :href="route('frontend.borrow.my-requests')" :active="request()->routeIs('frontend.borrow.my-requests')">
                    My Requests
                </x-frontend.nav-item>
                @endauth
                
                <!-- Book Reviews Link (From incoming) -->
                <x-frontend.nav-item :href="route('reviews.preview')" 
                     :active="request()->routeIs('reviews.preview')">
                    Book Reviews
                </x-frontend.nav-item>
                
                <x-frontend.nav-item :href="route('frontend.communities.index')" :active="request()->routeIs('frontend.communities.*')">
                    Communities
                </x-frontend.nav-item>
                
                <!-- Updated Modules Dropdown -->
                <div class="relative" x-data="{ open: false }" x-init="() => { open = false }">
                    <button 
                        @click="open = !open"
                        class="flex items-center px-3 py-2 text-sm font-medium text-gray-700 transition-colors duration-200 rounded-lg hover:bg-gray-100 dark:text-gray-300 dark:hover:bg-gray-800 focus:outline-none focus:ring-2 focus:ring-teal-500 focus:ring-opacity-50"
                        :class="{ 'bg-gray-100 dark:bg-gray-800': open }"
                    >
                        <span>Modules</span>
                        <svg class="w-4 h-4 ml-1 transition-transform duration-200" :class="{ 'rotate-180': open }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </button>
                    
                    <div 
                        x-show="open" 
                        x-cloak
                        @click.outside="open = false" 
                        class="absolute left-0 z-50 w-56 mt-2 bg-white rounded-lg shadow-lg dark:bg-gray-800 ring-1 ring-black ring-opacity-5"
                        x-transition:enter="transition ease-out duration-200"
                        x-transition:enter-start="opacity-0 transform -translate-y-2"
                        x-transition:enter-end="opacity-100 transform translate-y-0"
                        x-transition:leave="transition ease-in duration-150"
                        x-transition:leave-start="opacity-100 transform translate-y-0"
                        x-transition:leave-end="opacity-0 transform -translate-y-2"
                    >
                        <div class="py-2">
                            <a href="#" class="flex items-center px-4 py-2 text-sm text-gray-700 transition-colors duration-150 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700">
                                <svg class="w-4 h-4 mr-3 text-teal-600 dark:text-teal-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                                </svg>
                                Book & Category Management
                            </a>
                            <a href="{{ route('frontend.borrow.index') }}" class="flex items-center px-4 py-2 text-sm text-gray-700 transition-colors duration-150 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700">
                                <svg class="w-4 h-4 mr-3 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                </svg>
                                Borrowing System
                            </a>
                            <a href="{{ route('reviews.preview') }}" class="flex items-center px-4 py-2 text-sm text-gray-700 transition-colors duration-150 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700">
                                <svg class="w-4 h-4 mr-3 text-amber-600 dark:text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8h2a2 2 0 012 2v6a2 2 0 01-2 2h-2v4l-4-4H9a2 2 0 01-2-2v-1m2-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                Reviews & Discussions
                            </a>
                            <a href="#" class="flex items-center px-4 py-2 text-sm text-gray-700 transition-colors duration-150 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700">
                                <svg class="w-4 h-4 mr-3 text-emerald-600 dark:text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"></path>
                                </svg>
                                Wishlist & Exchange System
                            </a>
                            <a href="{{ route('frontend.meetups.index') }}" class="flex items-center px-4 py-2 text-sm text-gray-700 transition-colors duration-150 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700">
                                <svg class="w-4 h-4 mr-3 text-purple-600 dark:text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                </svg>
                                Meetup Coordination
                            </a>
                        </div>
                    </div>
                </div>
                
                <x-frontend.nav-item :href="route('frontend.about')" :active="request()->routeIs('frontend.about')">
                    About
                </x-frontend.nav-item>
                <x-frontend.nav-item :href="route('frontend.contact')" :active="request()->routeIs('frontend.contact')">
                    Contact
                </x-frontend.nav-item>
            </div>

            <!-- Right side items -->
            <div class="flex items-center space-x-4">
                <!-- Theme Toggle -->
                <button id="theme-toggle" class="p-2 text-gray-500 transition-colors duration-200 rounded-lg hover:bg-gray-100 dark:text-gray-400 dark:hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-teal-500 focus:ring-opacity-50">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M17.293 13.293A8 8 0 016.707 2.707a8.001 8.001 0 1010.586 10.586z"></path>
                    </svg>
                </button>

                <!-- Auth Links -->
                @guest
                    <a href="{{ route('login') }}" class="font-medium text-gray-700 transition-colors duration-200 dark:text-gray-300 hover:text-teal-600 dark:hover:text-teal-400">
                        Sign In
                    </a>
                    @if (user_registration())
                        <a href="{{ route('register') }}" class="px-4 py-2 text-white transition-colors duration-200 bg-teal-600 rounded-lg hover:bg-teal-700 focus:outline-none focus:ring-2 focus:ring-teal-500 focus:ring-offset-2">
                            Join Now
                        </a>
                    @endif
                @else
                    <div class="relative" x-data="{ open: false }" x-init="() => { open = false }">
                        <button 
                            @click="open = !open" 
                            class="flex items-center space-x-2 rounded-full focus:outline-none focus:ring-2 focus:ring-teal-500 focus:ring-opacity-50"
                        >
                            <div class="flex items-center justify-center w-8 h-8 bg-teal-100 rounded-full dark:bg-teal-900">
                                <span class="text-sm font-medium text-teal-600 dark:text-teal-300">
                                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                                </span>
                            </div>
                        </button>
                        
                        <div 
                            x-show="open" 
                            x-cloak
                            @click.outside="open = false" 
                            class="absolute right-0 z-50 w-48 mt-2 bg-white rounded-lg shadow-lg dark:bg-gray-800 ring-1 ring-black ring-opacity-5"
                            x-transition:enter="transition ease-out duration-200"
                            x-transition:enter-start="opacity-0 transform -translate-y-2"
                            x-transition:enter-end="opacity-100 transform translate-y-0"
                            x-transition:leave="transition ease-in duration-150"
                            x-transition:leave-start="opacity-100 transform translate-y-0"
                            x-transition:leave-end="opacity-0 transform -translate-y-2"
                        >
                            <div class="py-1">
                                <a href="{{ route('frontend.users.profile') }}" class="block px-4 py-2 text-sm text-gray-700 transition-colors duration-150 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700">
                                    My Profile
                                </a>
                                <!-- COMBINED: Both borrowing and reviews links -->
                                <a href="{{ route('frontend.borrow.my-requests') }}" class="block px-4 py-2 text-sm text-gray-700 transition-colors duration-150 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700">
                                    My Borrow Requests
                                </a>
                                <a href="{{ route('reviews.my') }}" class="block px-4 py-2 text-sm text-gray-700 transition-colors duration-150 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700">
                                    My Reviews
                                </a>
                                @if(auth()->user()->hasRole('admin') || auth()->user()->can('view_backend'))
                                <a href="{{ route('backend.dashboard') }}" class="block px-4 py-2 text-sm text-gray-700 transition-colors duration-150 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700">
                                    Admin Panel
                                </a>
                                @endif
                                <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" class="block px-4 py-2 text-sm text-gray-700 transition-colors duration-150 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700">
                                    Sign Out
                                </a>
                            </div>
                        </div>
                    </div>
                @endguest
            </div>
        </div>
    </div>
</nav>

<form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">
    @csrf
</form>

<style>
    [x-cloak] { 
        display: none !important; 
    }
</style>