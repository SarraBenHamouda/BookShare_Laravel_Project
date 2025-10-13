@extends('frontend.layouts.app')

@section('title', 'Browse Books - BookShare')

@section('content')
<div class="relative min-h-screen py-12 overflow-hidden">

    <!-- Background Video -->
    <video autoplay muted loop class="absolute top-0 left-0 w-full h-full object-cover opacity-30 z-0">
        <source src="{{ asset('videos/Cozy.mp4') }}" type="video/mp4">
        Your browser does not support the video tag.
    </video>

    <!-- Overlay content -->
    <div class="relative z-10 px-4 mx-auto max-w-7xl sm:px-6 lg:px-8">
        <div class="mb-12 text-center text-white">
            <h1 class="mb-4 text-4xl font-bold md:text-5xl">📚 Browse Books</h1>
            <p class="text-xl">Discover amazing books shared by our community</p>
        </div>

        <div class="grid grid-cols-1 gap-8 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4">
            @forelse($books as $book)
                <a href="{{ route('reviews.index', $book) }}" class="block p-6 bg-white shadow-md hover:shadow-lg rounded-xl relative z-10">

                    <!-- Book Cover -->
                    @if($book->cover_image)
                        <img src="{{ asset('storage/books/covers/' . $book->cover_image) }}" 
                             alt="{{ $book->title }}" 
                             class="mb-3 w-full h-48 object-cover rounded-md shadow-sm">
                    @else
                        <div class="mb-3 w-full h-48 bg-gray-200 flex items-center justify-center rounded-md">
                            <i class="fas fa-book text-4xl text-gray-400"></i>
                        </div>
                    @endif

                    <!-- Title & Author -->
                    <h3 class="mb-2 text-lg font-bold text-gray-900">{{ $book->title }}</h3>
                    <p class="mb-3 text-gray-600">Author: {{ $book->author ?? 'Unknown' }}</p>

                    <!-- Short Description -->
                    <p class="mb-4 text-sm text-gray-500">{{ Str::limit($book->description ?? 'No description available.', 100) }}</p>
                </a>
            @empty
                <p class="text-center text-gray-500 col-span-full">No books available yet. Be the first to share one!</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
