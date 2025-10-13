@extends('frontend.layouts.app')

@section('title', 'Available Books - BookShare')

@section('content')
<div class="min-h-screen bg-gray-50 dark:bg-gray-900 py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header Section -->
        <div class="text-center mb-12">
            <h1 class="text-4xl font-bold text-gray-900 dark:text-white mb-4">
                📚 Available Books
            </h1>
            <p class="text-xl text-gray-600 dark:text-gray-300 max-w-3xl mx-auto">
                Discover our collection of books available for borrowing. Find your next great read and request to borrow it today!
            </p>
        </div>

        <!-- Messages -->
        @if(session('success'))
            <div class="mb-6 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg">
                <div class="flex items-center">
                    <i class="fas fa-check-circle mr-2"></i>
                    {{ session('success') }}
                </div>
            </div>
        @endif

        @if(session('warning'))
            <div class="mb-6 bg-yellow-100 border border-yellow-400 text-yellow-700 px-4 py-3 rounded-lg">
                <div class="flex items-center">
                    <i class="fas fa-exclamation-triangle mr-2"></i>
                    {{ session('warning') }}
                </div>
            </div>
        @endif

        <!-- Books Grid -->
        @if($books->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8">
                @foreach($books as $book)
                    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2 overflow-hidden group">
                        <!-- Book Cover Placeholder -->
                        <div class="h-48 bg-gradient-to-br from-blue-500 to-purple-600 flex items-center justify-center relative overflow-hidden">
                            <div class="text-white text-center">
                                <i class="fas fa-book text-6xl opacity-80"></i>
                                <img 
    src="{{ asset('public/img/4300_7_03.jpg' . $book->image) }}" 
    alt="{{ $book->title }}"
    class="w-full h-full object-cover transition-opacity duration-300"
    onload="this.style.opacity=1"
    style="opacity:0"
>
                            </div>
                            <div class="absolute top-4 right-4">
                                <span class="bg-green-500 text-white px-3 py-1 rounded-full text-sm font-semibold">
                                    {{ $book->quantity }} available
                                </span>
                            </div>
                        </div>

                        <!-- Book Content -->
                        <div class="p-6">
                            <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-2 line-clamp-2 group-hover:text-blue-600 transition-colors">
                                {{ $book->title }}
                            </h3>
                            
                            <p class="text-gray-600 dark:text-gray-400 mb-3 flex items-center">
                                <i class="fas fa-user-edit mr-2 text-sm"></i>
                                by {{ $book->author }}
                            </p>

                            <p class="text-gray-700 dark:text-gray-300 text-sm mb-4 line-clamp-3">
                                {{ Str::limit($book->description, 120) }}
                            </p>

                            @if($book->moral)
                                <div class="bg-blue-50 dark:bg-blue-900/20 border-l-4 border-blue-500 p-3 rounded-r-lg mb-4">
                                    <p class="text-sm text-blue-800 dark:text-blue-200">
                                        <strong>💡 Moral:</strong> {{ $book->moral }}
                                    </p>
                                </div>
                            @endif

                            <!-- Action Buttons -->
                            <div class="flex space-x-3">
                                <a href="{{ route('frontend.borrow.create', $book) }}" 
                                   class="flex-1 bg-gradient-to-r from-blue-500 to-blue-600 hover:from-blue-600 hover:to-blue-700 text-white py-3 px-4 rounded-lg font-semibold text-center transition-all duration-300 transform hover:scale-105 flex items-center justify-center">
                                    <i class="fas fa-hand-holding mr-2"></i>
                                    Borrow
                                </a>
                                
                                <button onclick="openBookModal({{ $book->id }})" 
                                        class="bg-gray-100 dark:bg-gray-700 hover:bg-gray-200 dark:hover:bg-gray-600 text-gray-700 dark:text-gray-300 py-3 px-4 rounded-lg font-semibold transition-all duration-300 flex items-center justify-center">
                                    <i class="fas fa-info-circle"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Modal Structure -->
                    <div id="bookModal{{ $book->id }}" 
                         class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center p-4 z-50 hidden transition-opacity duration-300">
                        <div class="bg-white dark:bg-gray-800 rounded-2xl max-w-2xl w-full max-h-[90vh] overflow-y-auto transform transition-transform duration-300 scale-95">
                            <div class="p-6">
                                <!-- Modal Header -->
                                <div class="flex justify-between items-center mb-6">
                                    <h3 class="text-2xl font-bold text-gray-900 dark:text-white">{{ $book->title }}</h3>
                                    <button onclick="closeBookModal({{ $book->id }})" 
                                            class="text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200 transition-colors">
                                        <i class="fas fa-times text-2xl"></i>
                                    </button>
                                </div>

                                <!-- Modal Content -->
                                <div class="space-y-4">
                                    <div class="flex items-center text-gray-600 dark:text-gray-400">
                                        <i class="fas fa-user-edit mr-3"></i>
                                        <span class="font-semibold">Author:</span>
                                        <span class="ml-2">{{ $book->author }}</span>
                                    </div>

                                    <div class="flex items-center text-gray-600 dark:text-gray-400">
                                        <i class="fas fa-copy mr-3"></i>
                                        <span class="font-semibold">Available Copies:</span>
                                        <span class="ml-2">{{ $book->quantity }}</span>
                                    </div>

                                    <div>
                                        <h4 class="font-semibold text-gray-900 dark:text-white mb-2">Description</h4>
                                        <p class="text-gray-700 dark:text-gray-300 leading-relaxed">
                                            {{ $book->description }}
                                        </p>
                                    </div>

                                    @if($book->moral)
                                        <div class="bg-yellow-50 dark:bg-yellow-900/20 border-l-4 border-yellow-500 p-4 rounded-r-lg">
                                            <h4 class="font-semibold text-yellow-800 dark:text-yellow-200 mb-2">
                                                <i class="fas fa-lightbulb mr-2"></i>Moral of the Story
                                            </h4>
                                            <p class="text-yellow-700 dark:text-yellow-300">{{ $book->moral }}</p>
                                        </div>
                                    @endif
                                </div>

                                <!-- Modal Footer -->
                                <div class="flex space-x-3 mt-8 pt-6 border-t border-gray-200 dark:border-gray-700">
                                    <a href="{{ route('frontend.borrow.create', $book) }}" 
                                       class="flex-1 bg-gradient-to-r from-blue-500 to-blue-600 hover:from-blue-600 hover:to-blue-700 text-white py-3 px-6 rounded-lg font-semibold text-center transition-all duration-300 transform hover:scale-105 flex items-center justify-center">
                                        <i class="fas fa-hand-holding mr-2"></i>
                                        Request to Borrow
                                    </a>
                                    <button onclick="closeBookModal({{ $book->id }})" 
                                            class="bg-gray-100 dark:bg-gray-700 hover:bg-gray-200 dark:hover:bg-gray-600 text-gray-700 dark:text-gray-300 py-3 px-6 rounded-lg font-semibold transition-all duration-300">
                                        Close
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="mt-12 flex justify-center">
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-4">
                    {{ $books->links() }}
                </div>
            </div>
        @else
            <!-- Empty State -->
            <div class="text-center py-16">
                <div class="max-w-md mx-auto">
                    <div class="text-8xl mb-6 text-gray-300 dark:text-gray-600">
                        <i class="fas fa-book-open"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-4">
                        No Books Available
                    </h3>
                    <p class="text-gray-600 dark:text-gray-400 mb-8">
                        We're currently updating our library. Please check back later for new additions!
                    </p>
                    <div class="animate-pulse">
                        <div class="h-4 bg-gray-200 dark:bg-gray-700 rounded w-3/4 mx-auto mb-2"></div>
                        <div class="h-4 bg-gray-200 dark:bg-gray-700 rounded w-1/2 mx-auto"></div>
                    </div>
                </div>
            </div>
        @endif
    </div>
</div>

<script>
function openBookModal(bookId) {
    const modal = document.getElementById('bookModal' + bookId);
    modal.classList.remove('hidden');
    setTimeout(() => {
        modal.querySelector('.transform').classList.remove('scale-95');
        modal.querySelector('.transform').classList.add('scale-100');
    }, 50);
    document.body.style.overflow = 'hidden';
}

function closeBookModal(bookId) {
    const modal = document.getElementById('bookModal' + bookId);
    modal.querySelector('.transform').classList.remove('scale-100');
    modal.querySelector('.transform').classList.add('scale-95');
    setTimeout(() => {
        modal.classList.add('hidden');
    }, 300);
    document.body.style.overflow = 'auto';
}

// Close modal when clicking outside
document.addEventListener('click', function(event) {
    if (event.target.classList.contains('fixed')) {
        const modals = document.querySelectorAll('[id^="bookModal"]');
        modals.forEach(modal => {
            if (!modal.classList.contains('hidden')) {
                const bookId = modal.id.replace('bookModal', '');
                closeBookModal(bookId);
            }
        });
    }
});

// Close modal with Escape key
document.addEventListener('keydown', function(event) {
    if (event.key === 'Escape') {
        const modals = document.querySelectorAll('[id^="bookModal"]');
        modals.forEach(modal => {
            if (!modal.classList.contains('hidden')) {
                const bookId = modal.id.replace('bookModal', '');
                closeBookModal(bookId);
            }
        });
    }
});
</script>

<style>
.line-clamp-2 {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

.line-clamp-3 {
    display: -webkit-box;
    -webkit-line-clamp: 3;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

/* Smooth scrolling for modal */
.modal-content {
    scrollbar-width: thin;
    scrollbar-color: #cbd5e0 transparent;
}

.modal-content::-webkit-scrollbar {
    width: 6px;
}

.modal-content::-webkit-scrollbar-track {
    background: transparent;
}

.modal-content::-webkit-scrollbar-thumb {
    background-color: #cbd5e0;
    border-radius: 3px;
}
</style>
@endsection