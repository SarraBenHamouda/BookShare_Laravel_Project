@extends('frontend.layouts.app')

@section('title', 'BookShare - Reviews')

@section('content')
<div class="min-h-screen py-12 bg-gradient-to-br from-green-50 to-blue-50 dark:from-gray-900 dark:to-gray-800">
    <div class="px-4 mx-auto max-w-7xl sm:px-6 lg:px-8">
        <div class="mb-12 text-center">
            <h1 class="mb-4 text-4xl font-bold text-gray-900 md:text-5xl dark:text-white">
                💬 Reviews for: {{ $book->title }}
            </h1>
        </div>
        <div class="p-8 text-center bg-white shadow-lg dark:bg-gray-800 rounded-2xl">
            @if($reviews->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    @foreach($reviews as $review)
                        <div class="bg-white shadow-md rounded-lg p-4 hover:shadow-lg transition duration-200">
                            <div class="flex items-center justify-between mb-2">
                                <strong class="text-gray-800">{{ $review->user->name }}</strong>
                                <div class="flex items-center space-x-2">
                                    <span class="text-yellow-500 font-semibold">⭐ {{ $review->rating }}/5</span>
                                    
                                    {{-- Delete button only for owner --}}
                                    @if(auth()->id() === $review->user_id || auth()->user()->can('delete_reviews'))
                                        <form action="{{ route('reviews.destroy', $review) }}" method="POST" 
                                            onsubmit="return confirm('Are you sure you want to delete this review?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="text-red-600 border border-red-600 px-3 py-1 rounded text-sm transition-colors duration-200"
                                                style="transition: all 0.2s;"
                                                onmouseover="this.style.backgroundColor='red'; this.style.color='white';"
                                                onmouseout="this.style.backgroundColor='white'; this.style.color='red';">
                                                Delete
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </div>
                            <p class="text-gray-600">{{ $review->comment }}</p>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-gray-500">No reviews yet for this book.</p>
            @endif
            <a href="{{ route('reviews.create', $book) }}" 
            class="inline-block mt-4 px-8 py-3 bg-teal-600 text-white rounded-lg hover:bg-teal-500 transition duration-200">
            Write a Review
            </a>

        </div>
    </div>
</div>
@endsection