@extends('layouts.app')

@section('content')
<div class="container mx-auto max-w-[calc(100%-200px)]" style="padding: 100px">

    <h2 class="text-2xl font-bold" style="margin-bottom: 40px">Book Reviews Preview</h2>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 w-full">
 
        @foreach($books as $book)
            <a href="{{ route('reviews.index', $book) }}" class="block bg-white shadow-md rounded-lg p-4 hover:shadow-lg transition duration-200" style="box-shadow: 0 4px 6px rgba(0,0,0,0.1); transition: box-shadow 0.2s;" 
                onmouseover="this.style.boxShadow='0 10px 15px rgba(0,0,0,0.2)'" 
                onmouseout="this.style.boxShadow='0 4px 6px rgba(0,0,0,0.1)'">
                {{-- Book Info --}}
                <h3 class="text-lg font-semibold mb-2">{{ $book->title }}</h3>
                <p class="text-gray-600 mb-2">Author: {{ $book->author->name ?? 'Unknown' }}</p>
                <p class="text-gray-500 mb-4">{{ Str::limit($book->description ?? 'No description', 100) }}</p>

                {{-- Up to 3 reviews --}}
                @if($book->reviews->count() > 0)
                    <div class="space-y-2">
                        @foreach($book->reviews->take(3) as $review)
                            <div class="bg-gray-100 rounded p-2 text-sm">
                                <div class="flex justify-between">
                                    <span class="font-semibold">{{ $review->user->name }}</span>
                                    <span class="text-yellow-500">⭐ {{ $review->rating }}/5</span>
                                </div>
                                <p>{{ Str::limit($review->comment, 80) }}</p>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-gray-400 text-sm">No reviews yet.</p>
                @endif
            </a>
        @endforeach
    </div>
</div>


@endsection
