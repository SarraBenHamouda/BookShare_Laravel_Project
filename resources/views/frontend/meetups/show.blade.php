{{-- resources/views/frontend/meetups/show.blade.php --}}
@extends('frontend.layouts.app')

@section('title', $meetup->name . ' | BookShare')

@section('content')
<div class="bg-white dark:bg-gray-900">
    <div class="max-w-4xl px-4 py-8 mx-auto sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="mb-8">
            <div class="flex items-start justify-between">
                <div>
                    <!-- Type Badge -->
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium 
                        @if($meetup->type == 'book_exchange') bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-300
                        @elseif($meetup->type == 'reading_circle') bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-300
                        @elseif($meetup->type == 'author_meet') bg-purple-100 text-purple-800 dark:bg-purple-900 dark:text-purple-300
                        @else bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-300
                        @endif">
                        {{ str_replace('_', ' ', ucfirst($meetup->type)) }}
                    </span>
                    
                    <h1 class="mt-2 text-3xl font-bold text-gray-900 dark:text-white">{{ $meetup->name }}</h1>
                    
                    <!-- Status and Date -->
                    <div class="flex items-center mt-2 space-x-4 text-sm text-gray-600 dark:text-gray-400">
                        <span class="flex items-center">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                            {{ $meetup->datetime->format('l, F j, Y \\a\\t g:i A') }}
                        </span>
                        <span class="flex items-center">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            {{ $meetup->datetime->diffForHumans() }}
                        </span>
                    </div>
                </div>
                
                <!-- Participation Button -->
                @auth
                <div class="flex space-x-2">
                    @if($meetup->organizer_id == Auth::id())
                        <span class="inline-flex items-center px-3 py-1 text-sm font-medium text-blue-800 bg-blue-100 rounded-full dark:bg-blue-900 dark:text-blue-300">
                            Organizer
                        </span>
                    @elseif($isParticipating)
                        @if($participationStatus == 'confirmed')
                            <form action="{{ route('frontend.meetups.leave', $meetup->id) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="px-4 py-2 text-white transition-colors bg-red-600 rounded-lg hover:bg-red-700">
                                    Leave Meetup
                                </button>
                            </form>
                        @else
                            <span class="inline-flex items-center px-3 py-1 text-sm font-medium text-yellow-800 bg-yellow-100 rounded-full dark:bg-yellow-900 dark:text-yellow-300">
                                Participation Pending
                            </span>
                        @endif
                    @else
                        @if($meetup->canJoin())
                            <form action="{{ route('frontend.meetups.join', $meetup->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="px-4 py-2 text-white transition-colors bg-teal-600 rounded-lg hover:bg-teal-700">
                                    Join Meetup
                                </button>
                            </form>
                        @else
                            <span class="inline-flex items-center px-3 py-1 text-sm font-medium text-gray-800 bg-gray-100 rounded-full dark:bg-gray-700 dark:text-gray-300">
                                Meetup Full
                            </span>
                        @endif
                    @endif
                </div>
                @endauth
            </div>
        </div>

        <div class="grid grid-cols-1 gap-8 lg:grid-cols-3">
            <!-- Main Content -->
            <div class="space-y-6 lg:col-span-2">
                <!-- Description -->
                <div class="p-6 bg-white border border-gray-200 rounded-lg shadow-sm dark:bg-gray-800 dark:border-gray-700">
                    <h2 class="mb-4 text-xl font-semibold text-gray-900 dark:text-white">About This Meetup</h2>
                    <div class="prose dark:prose-invert max-w-none">
                        {!! nl2br(e($meetup->description)) !!}
                    </div>
                    
                    <!-- Tags -->
                    @if($meetup->tags && count($meetup->tags) > 0)
                    <div class="mt-4">
                        <div class="flex flex-wrap gap-2">
                            @foreach($meetup->tags as $tag)
                            <span class="inline-flex items-center px-2 py-1 text-xs font-medium text-gray-800 bg-gray-100 rounded-full dark:bg-gray-700 dark:text-gray-300">
                                {{ $tag }}
                            </span>
                            @endforeach
                        </div>
                    </div>
                    @endif
                </div>

                <!-- Location Details -->
                <div class="p-6 bg-white border border-gray-200 rounded-lg shadow-sm dark:bg-gray-800 dark:border-gray-700">
                    <h2 class="mb-4 text-xl font-semibold text-gray-900 dark:text-white">Location</h2>
                    <div class="space-y-3">
                        <div class="flex items-center">
                            <svg class="w-5 h-5 mr-3 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                            <div>
                                <p class="font-medium text-gray-900 dark:text-white">{{ $meetup->location->address }}</p>
                                <p class="text-gray-600 dark:text-gray-400">{{ $meetup->location->city }}, {{ $meetup->location->country }}</p>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Map Placeholder -->
                    <div class="flex items-center justify-center h-48 mt-4 bg-gray-100 rounded-lg dark:bg-gray-700">
                        <div class="text-center">
                            <svg class="w-8 h-8 mx-auto text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/>
                            </svg>
                            <p class="mt-2 text-sm text-gray-600 dark:text-gray-400">Map integration available</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="space-y-6">
                <!-- Organizer Info -->
                <div class="p-6 bg-white border border-gray-200 rounded-lg shadow-sm dark:bg-gray-800 dark:border-gray-700">
                    <h3 class="mb-4 text-lg font-semibold text-gray-900 dark:text-white">Organizer</h3>
                    <div class="flex items-center">
                        <img class="w-12 h-12 rounded-full" src="{{ $meetup->organizer->avatar }}" alt="{{ $meetup->organizer->name }}">
                        <div class="ml-4">
                            <p class="font-medium text-gray-900 dark:text-white">{{ $meetup->organizer->name }}</p>
                            <p class="text-sm text-gray-600 dark:text-gray-400">Organizer</p>
                        </div>
                    </div>
                </div>

                <!-- Participants -->
                <div class="p-6 bg-white border border-gray-200 rounded-lg shadow-sm dark:bg-gray-800 dark:border-gray-700">
                    <h3 class="mb-4 text-lg font-semibold text-gray-900 dark:text-white">
                        Participants ({{ $meetup->current_participants }}/{{ $meetup->max_participants }})
                    </h3>
                    <div class="space-y-3">
                        <!-- Organizer -->
                        <div class="flex items-center">
                            <img class="w-8 h-8 rounded-full" src="{{ $meetup->organizer->avatar }}" alt="{{ $meetup->organizer->name }}">
                            <div class="ml-3">
                                <p class="text-sm font-medium text-gray-900 dark:text-white">{{ $meetup->organizer->name }}</p>
                                <p class="text-xs text-gray-500 dark:text-gray-400">Organizer</p>
                            </div>
                        </div>
                        
                        <!-- Confirmed Participants -->
                        {{-- Replace the problematic section around line 164 --}}
@if($meetup->confirmedParticipants->count() > 0)
    @foreach($meetup->confirmedParticipants->take(5) as $participant)
    <div class="flex items-center">
        <img class="w-8 h-8 rounded-full" src="{{ $participant->avatar ?? asset('img/default-avatar.png') }}" alt="{{ $participant->name }}">
        <div class="ml-3">
            <p class="text-sm font-medium text-gray-900 dark:text-white">{{ $participant->name }}</p>
            <p class="text-xs text-gray-500 dark:text-gray-400">Participant</p>
        </div>
    </div>
    @endforeach
    
    @if($meetup->current_participants > 5)
    <p class="text-sm text-gray-600 dark:text-gray-400">
        +{{ $meetup->current_participants - 5 }} more participants
    </p>
    @endif
@else
    <p class="text-sm text-gray-500 dark:text-gray-400">No participants yet</p>
@endif
                </div>

                <!-- Meetup Details -->
                <div class="p-6 bg-white border border-gray-200 rounded-lg shadow-sm dark:bg-gray-800 dark:border-gray-700">
                    <h3 class="mb-4 text-lg font-semibold text-gray-900 dark:text-white">Meetup Details</h3>
                    <dl class="space-y-3">
                        <div>
                            <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Status</dt>
                            <dd class="text-sm text-gray-900 capitalize dark:text-white">{{ $meetup->status }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Visibility</dt>
                            <dd class="text-sm text-gray-900 dark:text-white">
                                {{ $meetup->is_public ? 'Public' : 'Private' }}
                            </dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Created</dt>
                            <dd class="text-sm text-gray-900 dark:text-white">{{ $meetup->created_at->diffForHumans() }}</dd>
                        </div>
                    </dl>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection