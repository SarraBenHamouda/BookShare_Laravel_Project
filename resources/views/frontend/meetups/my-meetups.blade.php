{{-- resources/views/frontend/meetups/my-meetups.blade.php --}}
@extends('frontend.layouts.app')

@section('title', 'My Meetups | BookShare')

@section('content')
<div class="bg-white dark:bg-gray-900">
    <div class="px-4 py-8 mx-auto max-w-7xl sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900 dark:text-white">My Meetups</h1>
            <p class="mt-2 text-gray-600 dark:text-gray-400">
                Manage the meetups you're organizing and see which ones you're attending
            </p>
        </div>

        <div class="grid grid-cols-1 gap-8 lg:grid-cols-2">
            <!-- Organized Meetups -->
            <div>
                <div class="flex items-center justify-between mb-6">
                    <h2 class="text-xl font-semibold text-gray-900 dark:text-white">Meetups I'm Organizing</h2>
                    <a href="{{ route('frontend.meetups.create') }}" 
                       class="px-4 py-2 text-sm text-white transition-colors bg-teal-600 rounded-lg hover:bg-teal-700">
                        Organize New Meetup
                    </a>
                </div>

                @if($organized->count() > 0)
                <div class="space-y-4">
                    @foreach($organized as $meetup)
                    <div class="p-4 bg-white border border-gray-200 rounded-lg shadow-sm dark:bg-gray-800 dark:border-gray-700">
                        <div class="flex items-start justify-between">
                            <div class="flex-1">
                                <h3 class="font-semibold text-gray-900 dark:text-white">
                                    <a href="{{ route('frontend.meetups.show', $meetup->id) }}" class="hover:text-teal-600 dark:hover:text-teal-400">
                                        {{ $meetup->name }}
                                    </a>
                                </h3>
                                <div class="flex items-center mt-1 space-x-4 text-sm text-gray-600 dark:text-gray-400">
                                    <span>{{ $meetup->datetime->format('M j, Y') }}</span>
                                    <span>{{ $meetup->location->city }}</span>
                                    <span class="flex items-center">
                                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"/>
                                        </svg>
                                        {{ $meetup->current_participants }}/{{ $meetup->max_participants }}
                                    </span>
                                </div>
                            </div>
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium 
                                @if($meetup->status == 'upcoming') bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-300
                                @elseif($meetup->status == 'ongoing') bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-300
                                @elseif($meetup->status == 'completed') bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300
                                @else bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-300
                                @endif capitalize">
                                {{ $meetup->status }}
                            </span>
                        </div>
                    </div>
                    @endforeach
                </div>
                @else
                <div class="py-8 text-center rounded-lg bg-gray-50 dark:bg-gray-800">
                    <svg class="w-12 h-12 mx-auto text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    <h3 class="mt-4 text-lg font-medium text-gray-900 dark:text-white">No meetups organized yet</h3>
                    <p class="mt-2 text-gray-600 dark:text-gray-400">Start by organizing your first book exchange meetup!</p>
                    <div class="mt-6">
                        <a href="{{ route('frontend.meetups.create') }}" class="px-6 py-3 text-white transition-colors bg-teal-600 rounded-lg hover:bg-teal-700">
                            Organize a Meetup
                        </a>
                    </div>
                </div>
                @endif
            </div>

            <!-- Participating Meetups -->
            <div>
                <h2 class="mb-6 text-xl font-semibold text-gray-900 dark:text-white">Meetups I'm Attending</h2>

                @if($participating->count() > 0)
                <div class="space-y-4">
                    @foreach($participating as $meetup)
                    <div class="p-4 bg-white border border-gray-200 rounded-lg shadow-sm dark:bg-gray-800 dark:border-gray-700">
                        <div class="flex items-start justify-between">
                            <div class="flex-1">
                                <h3 class="font-semibold text-gray-900 dark:text-white">
                                    <a href="{{ route('frontend.meetups.show', $meetup->id) }}" class="hover:text-teal-600 dark:hover:text-teal-400">
                                        {{ $meetup->name }}
                                    </a>
                                </h3>
                                <div class="flex items-center mt-1 space-x-4 text-sm text-gray-600 dark:text-gray-400">
                                    <span>{{ $meetup->datetime->format('M j, Y') }}</span>
                                    <span>{{ $meetup->location->city }}</span>
                                    <span>by {{ $meetup->organizer->name }}</span>
                                </div>
                            </div>
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium 
                                @if($meetup->status == 'upcoming') bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-300
                                @elseif($meetup->status == 'ongoing') bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-300
                                @elseif($meetup->status == 'completed') bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300
                                @else bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-300
                                @endif capitalize">
                                {{ $meetup->status }}
                            </span>
                        </div>
                    </div>
                    @endforeach
                </div>
                @else
                <div class="py-8 text-center rounded-lg bg-gray-50 dark:bg-gray-800">
                    <svg class="w-12 h-12 mx-auto text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                    </svg>
                    <h3 class="mt-4 text-lg font-medium text-gray-900 dark:text-white">Not attending any meetups</h3>
                    <p class="mt-2 text-gray-600 dark:text-gray-400">Browse upcoming meetups to join one!</p>
                    <div class="mt-6">
                        <a href="{{ route('frontend.meetups.index') }}" class="px-6 py-3 text-white transition-colors bg-teal-600 rounded-lg hover:bg-teal-700">
                            Browse Meetups
                        </a>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection