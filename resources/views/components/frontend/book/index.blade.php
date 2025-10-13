@extends('frontend.layouts.app')

@section('title')
    Book Library - {{ app_name() }}
@endsection

@section('content')
<div class="container py-4">
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <h1 class="h3 mb-0">
                    <i class="fas fa-book me-2 text-primary"></i>
                    Book Library
                </h1>
                <div class="d-flex gap-2">
                    <!-- Search Form -->
                    <form action="{{ route('books.index') }}" method="GET" class="d-flex">
                        <div class="input-group">
                            <input type="text" name="search" class="form-control" 
                                   placeholder="Search books..." value="{{ request('search') }}">
                            <button class="btn btn-outline-primary" type="submit">
                                <i class="fas fa-search"></i>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
            <p class="text-muted">Discover amazing books from our collection</p>
        </div>
    </div>

    <!-- Filters -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="row g-3 align-items-center">
                        <div class="col-md-4">
                            <label for="sort" class="form-label mb-0">Sort By:</label>
                            <select name="sort" id="sort" class="form-select" onchange="this.form.submit()">
                                <option value="latest" {{ request('sort') == 'latest' ? 'selected' : '' }}>Latest</option>
                                <option value="title" {{ request('sort') == 'title' ? 'selected' : '' }}>Title A-Z</option>
                                <option value="author" {{ request('sort') == 'author' ? 'selected' : '' }}>Author A-Z</option>
                                <option value="popular" {{ request('sort') == 'popular' ? 'selected' : '' }}>Most Popular</option>
                            </select>
                        </div>
                        <div class="col-md-8 text-md-end">
                            <span class="text-muted">
                                Showing {{ $books->firstItem() }} - {{ $books->lastItem() }} of {{ $books->total() }} books
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Books Grid -->
    <div class="row">
        @forelse($books as $book)
        <div class="col-xl-3 col-lg-4 col-md-6 mb-4">
            <div class="card book-card h-100 shadow-sm">
                <!-- Book Cover -->
                <div class="position-relative">
                    @if($book->cover_image)
                        <img src="{{ Storage::url($book->cover_image) }}" 
                             class="card-img-top" 
                             alt="{{ $book->title }}"
                             style="height: 250px; object-fit: cover;">
                    @else
                        <div class="card-img-top bg-light d-flex align-items-center justify-content-center" 
                             style="height: 250px;">
                            <i class="fas fa-book fa-4x text-muted"></i>
                        </div>
                    @endif
                    
                    <!-- Like Button -->
                    <div class="position-absolute top-0 end-0 p-2">
                        <button class="btn btn-sm btn-light like-btn" 
                                data-book-id="{{ $book->id }}"
                                data-liked="false">
                            <i class="far fa-heart"></i>
                            <span class="likes-count">{{ $book->likers()->count() }}</span>
                        </button>
                    </div>

                    <!-- Availability Badge -->
                    <div class="position-absolute top-0 start-0 p-2">
                        @if($book->available && $book->quantity > 0)
                            <span class="badge bg-success">Available</span>
                        @else
                            <span class="badge bg-secondary">Unavailable</span>
                        @endif
                    </div>
                </div>

                <div class="card-body d-flex flex-column">
                    <!-- Book Title & Author -->
                    <h5 class="card-title text-truncate" title="{{ $book->title }}">
                        {{ $book->title }}
                    </h5>
                    <p class="card-text text-muted small mb-2">
                        <i class="fas fa-user-edit me-1"></i>
                        {{ $book->author }}
                    </p>

                    <!-- Book Description (Truncated) -->
                    @if($book->description)
                        <p class="card-text small text-muted book-description">
                            {{ Str::limit($book->description, 100) }}
                        </p>
                    @endif

                    <!-- Book Features -->
                    <div class="mt-auto">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <div class="d-flex gap-1">
                                @if($book->pdf_file)
                                    <span class="badge bg-primary">
                                        <i class="fas fa-file-pdf me-1"></i>PDF
                                    </span>
                                @endif
                                @if($book->video_url)
                                    <span class="badge bg-info">
                                        <i class="fas fa-video me-1"></i>Video
                                    </span>
                                @endif
                            </div>
                            <span class="badge bg-secondary">
                                <i class="fas fa-copy me-1"></i>{{ $book->quantity }}
                            </span>
                        </div>

                        <!-- Action Buttons -->
                        <div class="d-grid gap-2">
                            <a href="{{ route('books.show', $book) }}" 
                               class="btn btn-outline-primary btn-sm">
                                <i class="fas fa-eye me-1"></i> View Details
                            </a>
                            
                            @if($book->available && $book->quantity > 0 && auth()->check())
                                <a href="{{ route('frontend.borrow.create', $book) }}" 
                                   class="btn btn-primary btn-sm">
                                    <i class="fas fa-handshake me-1"></i> Borrow Book
                                </a>
                            @elseif(!auth()->check())
                                <a href="{{ route('login') }}" class="btn btn-warning btn-sm">
                                    <i class="fas fa-sign-in-alt me-1"></i> Login to Borrow
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12">
            <div class="text-center py-5">
                <i class="fas fa-book fa-4x text-muted mb-3"></i>
                <h3>No Books Found</h3>
                <p class="text-muted">We couldn't find any books matching your criteria.</p>
                <a href="{{ route('books.index') }}" class="btn btn-primary">
                    <i class="fas fa-refresh me-1"></i> Clear Filters
                </a>
            </div>
        </div>
        @endforelse
    </div>

    <!-- Pagination -->
    @if($books->hasPages())
    <div class="row mt-4">
        <div class="col-12">
            <div class="d-flex justify-content-center">
                {{ $books->links() }}
            </div>
        </div>
    </div>
    @endif
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Like button functionality
    const likeButtons = document.querySelectorAll('.like-btn');
    
    likeButtons.forEach(button => {
        button.addEventListener('click', function() {
            const bookId = this.dataset.bookId;
            const likeIcon = this.querySelector('i');
            const likesCount = this.querySelector('.likes-count');
            
            // Check if user is logged in
            @if(!auth()->check())
                window.location.href = "{{ route('login') }}";
                return;
            @endif

            // Send AJAX request
            fetch(`/books/${bookId}/toggle-like`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                credentials: 'same-origin'
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    if (data.liked) {
                        likeIcon.className = 'fas fa-heart text-danger';
                        this.classList.add('liked');
                    } else {
                        likeIcon.className = 'far fa-heart';
                        this.classList.remove('liked');
                    }
                    likesCount.textContent = data.likes_count;
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Error liking book. Please try again.');
            });
        });
    });

    // Auto-submit sort form
    document.getElementById('sort').addEventListener('change', function() {
        this.form.submit();
    });
});
</script>
@endpush

@push('styles')
<style>
.book-card {
    transition: transform 0.2s ease-in-out, box-shadow 0.2s ease-in-out;
}

.book-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.15) !important;
}

.like-btn.liked {
    background-color: #fff5f5;
    border-color: #f56565;
}

.book-description {
    display: -webkit-box;
    -webkit-line-clamp: 3;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
</style>
@endpush