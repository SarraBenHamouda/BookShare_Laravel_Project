@extends('frontend.layouts.app')

@section('title', 'BookShare - Connect, Share, Read')

@section('content')
    <!-- Hero Section with subtle gradient -->
    <section class="bg-gradient-to-br from-slate-50 to-gray-100 dark:from-gray-900 dark:to-slate-800">
        <div class="px-4 py-20 mx-auto max-w-7xl sm:px-6 lg:px-8">
            <div class="text-center">
                <h1 class="text-4xl font-bold tracking-tight text-gray-900 dark:text-white sm:text-6xl">
                    Share Books, Build Community
                </h1>
                <p class="max-w-2xl mx-auto mt-6 text-lg leading-8 text-gray-600 dark:text-gray-400">
                    Connect with fellow readers to share physical books and discover new stories. 
                    Join our vibrant community of book lovers today.
                </p>
                <div class="flex justify-center gap-4 mt-10">
                    @guest
                        @if (user_registration())
                            <a href="{{ route('register') }}" class="px-8 py-3 text-base font-semibold text-white transition-colors duration-200 bg-teal-600 rounded-lg shadow-sm hover:bg-teal-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-teal-600">
                                Join Our Community
                            </a>
                        @endif
                        <a href="{{ route('login') }}" class="px-8 py-3 text-base font-semibold text-gray-700 transition-colors duration-200 bg-white rounded-lg shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50 dark:bg-gray-800 dark:text-white dark:ring-gray-700 dark:hover:bg-gray-700">
                            Sign In
                        </a>
                    @else
                        <a href="{{ route('frontend.books.index') }}" class="px-8 py-3 text-base font-semibold text-white transition-colors duration-200 bg-teal-600 rounded-lg shadow-sm hover:bg-teal-500">
                            Browse Books
                        </a>
                        <a href="{{ route('backend.dashboard') }}" class="px-8 py-3 text-base font-semibold text-gray-700 transition-colors duration-200 bg-white rounded-lg shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50 dark:bg-gray-800 dark:text-white dark:ring-gray-700 dark:hover:bg-gray-700">
                            Go to Dashboard
                        </a>
                    @endguest
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="py-20 bg-white dark:bg-gray-900">
        <div class="px-4 mx-auto max-w-7xl sm:px-6 lg:px-8">
            <div class="text-center">
                <h2 class="text-3xl font-bold tracking-tight text-gray-900 dark:text-white sm:text-4xl">
                    Why Choose BookShare?
                </h2>
                <p class="max-w-2xl mx-auto mt-4 text-lg text-gray-600 dark:text-gray-400">
                    Discover the benefits of joining our book sharing community
                </p>
            </div>
            
            <div class="grid grid-cols-1 gap-8 mt-16 md:grid-cols-3">
                <div class="p-8 transition-transform duration-200 bg-white rounded-lg shadow-sm dark:bg-gray-800 hover:shadow-md hover:-translate-y-1">
                    <div class="flex items-center justify-center w-12 h-12 bg-indigo-100 rounded-lg dark:bg-indigo-900">
                        <svg class="w-6 h-6 text-indigo-600 dark:text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                        </svg>
                    </div>
                    <h3 class="mt-6 text-lg font-semibold text-gray-900 dark:text-white">Share Physical Books</h3>
                    <p class="mt-2 text-gray-600 dark:text-gray-400">
                        Connect with readers in your area to share physical books and expand your reading horizons.
                    </p>
                </div>
                
                <div class="p-8 transition-transform duration-200 bg-white rounded-lg shadow-sm dark:bg-gray-800 hover:shadow-md hover:-translate-y-1">
                    <div class="flex items-center justify-center w-12 h-12 rounded-lg bg-amber-100 dark:bg-amber-900">
                        <svg class="w-6 h-6 text-amber-600 dark:text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                        </svg>
                    </div>
                    <h3 class="mt-6 text-lg font-semibold text-gray-900 dark:text-white">Reading reviews</h3>
                    <p class="mt-2 text-gray-600 dark:text-gray-400">
                        Join or create reading groups and participate in engaging discussions with fellow book lovers.
                    </p>
                </div>
                
                <div class="p-8 transition-transform duration-200 bg-white rounded-lg shadow-sm dark:bg-gray-800 hover:shadow-md hover:-translate-y-1">
                    <div class="flex items-center justify-center w-12 h-12 rounded-lg bg-emerald-100 dark:bg-emerald-900">
                        <svg class="w-6 h-6 text-emerald-600 dark:text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                        </svg>
                    </div>
                    <h3 class="mt-6 text-lg font-semibold text-gray-900 dark:text-white">Quality Assurance</h3>
                    <p class="mt-2 text-gray-600 dark:text-gray-400">
                        Our book condition tracking system ensures transparency and trust in every exchange.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- How It Works -->
    <section class="py-20 bg-gray-50 dark:bg-gray-800">
        <div class="px-4 mx-auto max-w-7xl sm:px-6 lg:px-8">
            <div class="text-center">
                <h2 class="text-3xl font-bold tracking-tight text-gray-900 dark:text-white sm:text-4xl">
                    How BookShare Works
                </h2>
                <p class="max-w-2xl mx-auto mt-4 text-lg text-gray-600 dark:text-gray-400">
                    Get started in four simple steps
                </p>
            </div>
            
            <div class="grid grid-cols-1 gap-8 mt-16 lg:grid-cols-4">
                <div class="text-center">
                    <div class="flex items-center justify-center w-16 h-16 mx-auto text-white bg-indigo-600 rounded-full">
                        <span class="text-xl font-semibold">1</span>
                    </div>
                    <h3 class="mt-6 text-lg font-semibold text-gray-900 dark:text-white">Create Account</h3>
                    <p class="mt-2 text-gray-600 dark:text-gray-400">
                        Sign up and set up your reading preferences
                    </p>
                </div>
                
                <div class="text-center">
                    <div class="flex items-center justify-center w-16 h-16 mx-auto text-white rounded-full bg-amber-600">
                        <span class="text-xl font-semibold">2</span>
                    </div>
                    <h3 class="mt-6 text-lg font-semibold text-gray-900 dark:text-white">Add Books</h3>
                    <p class="mt-2 text-gray-600 dark:text-gray-400">
                        List books you're willing to share
                    </p>
                </div>
                
                <div class="text-center">
                    <div class="flex items-center justify-center w-16 h-16 mx-auto text-white rounded-full bg-emerald-600">
                        <span class="text-xl font-semibold">3</span>
                    </div>
                    <h3 class="mt-6 text-lg font-semibold text-gray-900 dark:text-white">Connect</h3>
                    <p class="mt-2 text-gray-600 dark:text-gray-400">
                        Find readers and arrange exchanges
                    </p>
                </div>
                
                <div class="text-center">
                    <div class="flex items-center justify-center w-16 h-16 mx-auto text-white bg-teal-600 rounded-full">
                        <span class="text-xl font-semibold">4</span>
                    </div>
                    <h3 class="mt-6 text-lg font-semibold text-gray-900 dark:text-white">Share & Discuss</h3>
                    <p class="mt-2 text-gray-600 dark:text-gray-400">
                        Join reading groups and share thoughts
                    </p>
                </div>
            </div>
        </div>
    </section>
@endsection