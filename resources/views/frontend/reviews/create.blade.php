@extends('layouts.app')

@section('content')
<div class="container mx-auto p-4">
    {{-- Book Overview --}}
    <div class="bg-white shadow-md rounded-lg p-6 mb-6">
        <h2 class="text-2xl font-bold mb-2">{{ $book->title }}</h2>
        <p class="text-gray-700 mb-2">Author: {{ $book->author->name ?? 'Unknown' }}</p>
        <p class="text-gray-700 mb-2">Description: {{ $book->description ?? 'No description available.' }}</p>
    </div>

    {{-- Review Form --}}
    <div class="bg-white shadow-md rounded-lg p-6 mb-6 max-w-md mx-auto text-center">
    <h3 class="text-xl font-bold mb-4">Leave a Review</h3>

    <form action="{{ route('reviews.store') }}" method="POST">
        @csrf
        <input type="hidden" name="book_id" value="{{ $book->id }}">

        <div class="mb-4">
            <label class="block font-semibold mb-1">Rating</label>
            <div class="flex justify-center space-x-1">
                @for ($i = 1; $i <= 5; $i++)
                    <input type="radio" id="star{{ $i }}" name="rating" value="{{ $i }}" class="hidden" required>
                    <label for="star{{ $i }}" class="cursor-pointer text-gray-400 hover:text-yellow-400 text-3xl">
                        &#9733;
                    </label>
                @endfor
            </div>
        </div>

        <div class="mb-4">
            <label for="comment" class="block font-semibold mb-1">Comment</label>
            <textarea id="comment" name="comment" rows="4" class="border rounded w-full p-2"></textarea>
        </div>

        <button type="submit" class="inline-block mt-4 px-8 py-3 bg-teal-600 text-white rounded-lg hover:bg-teal-500 transition duration-200">
            Submit Review
        </button>
    </form>
</div>


</div>
<script>
    // Optional: add a little JS to highlight stars on hover/selection
    const stars = document.querySelectorAll('label[for^="star"]');
    stars.forEach(star => {
        star.addEventListener('mouseenter', () => {
            const value = parseInt(star.getAttribute('for').replace('star',''));
            highlightStars(value);
        });
        star.addEventListener('mouseleave', () => {
            const selected = document.querySelector('input[name="rating"]:checked');
            highlightStars(selected ? selected.value : 0);
        });
        star.addEventListener('click', () => {
            const value = parseInt(star.getAttribute('for').replace('star',''));
            highlightStars(value);
        });
    });

    function highlightStars(rating) {
        stars.forEach(star => {
            const value = parseInt(star.getAttribute('for').replace('star',''));
            star.style.color = value <= rating ? 'gold' : '#9CA3AF'; // gold or gray
        });
    }

    // Initialize highlight if a star is pre-checked
    const selected = document.querySelector('input[name="rating"]:checked');
    if(selected) highlightStars(selected.value);
</script>
@endsection
