@extends('frontend.layouts.app')

@section('title') Organize a Meetup @endsection

@section('content')
<div class="container px-4 py-8 mx-auto">
    <div class="max-w-2xl mx-auto">
        <div class="p-6 bg-white rounded-lg shadow-md dark:bg-gray-800">
            <h1 class="mb-6 text-2xl font-bold text-gray-900 dark:text-white">Organize a Book Meetup</h1>

            <form action="{{ route('frontend.meetups.store') }}" method="POST">
                @csrf

                <div class="space-y-6">
                    <!-- Meetup Name -->
                    <div>
                        <label for="name" class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">
                            Meetup Name *
                        </label>
                        <input type="text" 
                               name="name" 
                               id="name"
                               value="{{ old('name') }}"
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg shadow-sm dark:border-gray-600 focus:outline-none focus:ring-2 focus:ring-teal-500 focus:border-teal-500 dark:bg-gray-700 dark:text-white"
                               placeholder="e.g., BookTok Gathering, Sci-Fi Book Club"
                               required>
                        @error('name')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Description -->
                    <div>
                        <label for="description" class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">
                            Description *
                        </label>
                        <textarea name="description" 
                                  id="description"
                                  rows="4"
                                  class="w-full px-3 py-2 border border-gray-300 rounded-lg shadow-sm dark:border-gray-600 focus:outline-none focus:ring-2 focus:ring-teal-500 focus:border-teal-500 dark:bg-gray-700 dark:text-white"
                                  placeholder="Describe your meetup, what books you'll discuss, etc."
                                  required>{{ old('description') }}</textarea>
                        @error('description')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Date & Time -->
                    <div>
                        <label for="datetime" class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">
                            Date & Time *
                        </label>
                        <input type="datetime-local" 
                               name="datetime" 
                               id="datetime"
                               value="{{ old('datetime') }}"
                               min="{{ now()->format('Y-m-d\TH:i') }}"
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg shadow-sm dark:border-gray-600 focus:outline-none focus:ring-2 focus:ring-teal-500 focus:border-teal-500 dark:bg-gray-700 dark:text-white"
                               required>
                        @error('datetime')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Location -->
                    <div>
                        <label for="location_id" class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">
                            Location *
                        </label>
                        <select name="location_id" 
                                id="location_id"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg shadow-sm dark:border-gray-600 focus:outline-none focus:ring-2 focus:ring-teal-500 focus:border-teal-500 dark:bg-gray-700 dark:text-white"
                                required>
                            <option value="">Select a location</option>
                            @foreach($locations as $location)
                                <option value="{{ $location->id }}" {{ old('location_id') == $location->id ? 'selected' : '' }}>
                                    {{ $location->address }}, {{ $location->city }}, {{ $location->country }}
                                </option>
                            @endforeach
                        </select>
                        @error('location_id')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Max Participants -->
                    <div>
                        <label for="max_participants" class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">
                            Maximum Participants *
                        </label>
                        <input type="number" 
                               name="max_participants" 
                               id="max_participants"
                               value="{{ old('max_participants', 10) }}"
                               min="2"
                               max="100"
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg shadow-sm dark:border-gray-600 focus:outline-none focus:ring-2 focus:ring-teal-500 focus:border-teal-500 dark:bg-gray-700 dark:text-white"
                               required>
                        @error('max_participants')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Submit Buttons -->
                    <div class="flex items-center justify-between pt-6">
                        <a href="{{ route('frontend.meetups.index') }}" 
                           class="px-4 py-2 text-gray-700 transition-colors border border-gray-300 rounded-lg dark:text-gray-300 dark:border-gray-600 hover:bg-gray-50 dark:hover:bg-gray-700">
                            Cancel
                        </a>
                        <button type="submit" 
                                class="px-6 py-2 text-white transition-colors bg-teal-600 rounded-lg hover:bg-teal-700 focus:outline-none focus:ring-2 focus:ring-teal-500 focus:ring-offset-2">
                            Create Meetup
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection