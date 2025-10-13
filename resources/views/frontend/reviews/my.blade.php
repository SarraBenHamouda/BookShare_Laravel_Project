@extends('layouts.app')

@section('content')
<div class="container mx-auto p-4">
    <h2 class="text-2xl font-bold mb-4">My Reviews</h2>

    @if($reviews->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach($reviews as $review)
            <a href="{{ route('reviews.index', $review->book) }}" class="block">
                <div class="bg-white shadow-md rounded-lg p-4 hover:shadow-lg transition duration-200" style="min-height: 170px;">
                    <div class="flex justify-between items-center mb-2">
                        <strong class="text-gray-800">{{ $review->book->title ?? 'Unknown Book' }}</strong>
                        <span class="text-yellow-500 font-semibold">⭐ {{ $review->rating }}/5</span>
                    </div>
                    <p class="text-gray-600 mb-2">{{ $review->comment }}</p>

                    {{-- Delete button --}}
                    <form action="{{ route('reviews.destroy', $review) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this review?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                            class="text-red-600 border border-red-600 px-3 py-1 rounded text-sm transition-colors duration-200"
                            style="transition: all 0.2s;"                                        onmouseover="this.style.backgroundColor='red'; this.style.color='white';"
                            onmouseout="this.style.backgroundColor='white'; this.style.color='red';">
                            Delete
                        </button>
                    </form>
                </div>
            </a>
            @endforeach
        </div>
    @else
        <p class="text-gray-500">You haven’t posted any reviews yet.</p>
    @endif
</div>
@endsection
