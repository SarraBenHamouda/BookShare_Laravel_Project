{{-- resources/views/frontend/meetups/index.blade.php --}}
@extends('frontend.layouts.app')

@section('title', 'Book Exchange Meetups | BookShare')

@section('content')
<div class="bg-white dark:bg-gray-900">
    <div class="px-4 py-8 mx-auto max-w-7xl sm:px-6 lg:px-8">
        <!-- Header with Action Buttons -->
        <div class="flex flex-col items-start justify-between gap-4 mb-8 sm:flex-row sm:items-center">
            <div class="text-center sm:text-left">
                <h1 class="text-3xl font-bold text-gray-900 dark:text-white sm:text-4xl">
                    Book Exchange Meetups
                </h1>
                <p class="mt-2 text-lg text-gray-600 dark:text-gray-400">
                    Connect with fellow readers in your area
                </p>
            </div>

            @auth
            <div class="flex flex-wrap w-full gap-3 sm:w-auto">
                <a href="{{ route('frontend.meetups.my-meetups') }}" 
                   class="flex-1 px-6 py-3 font-semibold text-center text-gray-700 transition-colors bg-white border border-gray-300 rounded-lg sm:flex-none hover:bg-gray-50 dark:bg-gray-800 dark:text-white dark:border-gray-600 dark:hover:bg-gray-700">
                    My Meetups
                </a>
                <a href="{{ route('frontend.meetups.create') }}" 
                   class="flex-1 px-6 py-3 font-semibold text-center text-white transition-colors bg-teal-600 rounded-lg sm:flex-none hover:bg-teal-700">
                    Organize a Meetup
                </a>
            </div>
            @else
            <div class="text-sm text-center text-gray-600 dark:text-gray-400 sm:text-right">
                <a href="{{ route('login') }}" class="font-semibold text-teal-600 hover:text-teal-500 dark:text-teal-400">
                    Sign in
                </a>
                to organize or join meetups
            </div>
            @endauth
        </div>

        <!-- Meetups Grid -->
        @if($meetups->count() > 0)
        <div class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">
            @foreach($meetups as $meetup)
            <div class="overflow-hidden transition-all duration-200 bg-white rounded-lg shadow-md dark:bg-gray-800 hover:shadow-lg hover:-translate-y-1">
                <div class="p-6">
                    <!-- Status Badge -->
                    <div class="flex items-center justify-between mb-3">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium 
                            @if($meetup->status == 'upcoming') bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-300
                            @elseif($meetup->status == 'ongoing') bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-300
                            @elseif($meetup->status == 'completed') bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300
                            @else bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-300
                            @endif capitalize">
                            {{ $meetup->status }}
                        </span>
                        <span class="text-sm text-gray-500 dark:text-gray-400">
                            {{ $meetup->current_participants }}/{{ $meetup->max_participants }} spots
                        </span>
                    </div>

                    <!-- Meetup Title -->
                    <h3 class="mb-3 text-xl font-bold text-gray-900 dark:text-white">
                        <a href="{{ route('frontend.meetups.show', $meetup->id) }}" class="transition-colors hover:text-teal-600 dark:hover:text-teal-400">
                            {{ $meetup->name }}
                        </a>
                    </h3>

                    <!-- Description -->
                    <p class="mb-4 text-gray-600 dark:text-gray-400 line-clamp-2">
                        {{ Str::limit($meetup->description, 120) }}
                    </p>

                    <!-- Details -->
                    <div class="space-y-3 text-sm text-gray-600 dark:text-gray-400">
                        <div class="flex items-center">
                            <svg class="flex-shrink-0 w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                            </svg>
                            <span class="truncate">{{ $meetup->location->address }}, {{ $meetup->location->city }}</span>
                        </div>
                        <div class="flex items-center">
                            <svg class="flex-shrink-0 w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                            {{ $meetup->datetime->format('M j, Y') }}
                        </div>
                        <div class="flex items-center">
                            <svg class="flex-shrink-0 w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            {{ $meetup->datetime->format('g:i A') }}
                        </div>
                    </div>

                    <!-- Organizer Info -->
                    <div class="flex items-center pt-4 mt-4 border-t border-gray-200 dark:border-gray-700">
                        <div class="flex-shrink-0">
                            <img class="w-8 h-8 rounded-full" 
                                 src="{{ $meetup->organizer->avatar ?? asset('img/default-avatar.png') }}" 
                                 alt="{{ $meetup->organizer->name }}">
                        </div>
                        <div class="ml-3">
                            <p class="text-sm font-medium text-gray-900 dark:text-white">
                                Organized by {{ $meetup->organizer->name }}
                            </p>
                        </div>
                    </div>

                    <!-- Action Button -->
                    <div class="mt-6">
                        <a href="{{ route('frontend.meetups.show', $meetup->id) }}" 
                           class="block w-full px-4 py-3 font-semibold text-center text-white transition-colors bg-teal-600 rounded-lg hover:bg-teal-700 focus:outline-none focus:ring-2 focus:ring-teal-500 focus:ring-offset-2">
                            View Details & Join
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="mt-8">
            {{ $meetups->links() }}
        </div>
        @else
        <!-- Empty State -->
        <div class="py-16 text-center">
            <div class="max-w-md mx-auto">
                <svg class="w-24 h-24 mx-auto text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
                <h3 class="mt-6 text-2xl font-bold text-gray-900 dark:text-white">No meetups scheduled yet</h3>
                <p class="mt-3 text-gray-600 dark:text-gray-400">
                    Be the first to organize a book exchange meetup in your community!
                </p>
                @auth
                <div class="mt-8">
                    <a href="{{ route('frontend.meetups.create') }}" 
                       class="inline-flex items-center px-6 py-3 text-base font-semibold text-white transition-colors bg-teal-600 rounded-lg hover:bg-teal-700">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                        </svg>
                        Organize First Meetup
                    </a>
                </div>
                @else
                <div class="mt-8">
                    <a href="{{ route('register') }}" 
                       class="inline-flex items-center px-6 py-3 text-base font-semibold text-white transition-colors bg-teal-600 rounded-lg hover:bg-teal-700">
                        Join Community to Organize
                    </a>
                </div>
                @endauth
            </div>
        </div>
        @endif
    </div>
</div>
@endsection

@push('styles')
<style>
.line-clamp-2 {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

.truncate {
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}
</style>
@endpush