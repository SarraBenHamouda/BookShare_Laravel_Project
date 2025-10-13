@extends('frontend.layouts.app')

@section('title', 'Communities | BookShare')

@section('content')
<div class="bg-white dark:bg-gray-900">
    <div class="px-4 py-8 mx-auto max-w-7xl sm:px-6 lg:px-8">
        <div class="text-center">
            <h1 class="text-3xl font-bold text-gray-900 dark:text-white sm:text-4xl">
                Reading Communities
            </h1>
            <p class="mt-4 text-lg text-gray-600 dark:text-gray-400">
                Join book clubs and reading groups in your area
            </p>
        </div>

        <div class="mt-12 text-center">
            <div class="max-w-md mx-auto">
                <svg class="w-24 h-24 mx-auto text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                </svg>
                <h3 class="mt-6 text-2xl font-bold text-gray-900 dark:text-white">Coming Soon</h3>
                <p class="mt-3 text-gray-600 dark:text-gray-400">
                    Our communities feature is under development. Check back soon for reading groups and book clubs!
                </p>
                <div class="mt-8">
                    <a href="{{ route('frontend.meetups.index') }}" 
                       class="inline-flex items-center px-6 py-3 text-base font-semibold text-white transition-colors bg-teal-600 rounded-lg hover:bg-teal-700">
                        Browse Meetups Instead
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection