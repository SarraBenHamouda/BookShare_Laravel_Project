@extends("backend.layouts.app")

@section("title")
    @lang("Book Details") - {{ $book->title }}
@endsection

@section("breadcrumbs")
    <x-backend.breadcrumbs />
@endsection

@section("content")
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-info text-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <h4 class="mb-0">
                            <i class="fas fa-book me-2"></i>
                            @lang("Book Details")
                        </h4>
                        <div class="d-flex gap-2">
                            <a href="{{ route('backend.books.edit', $book) }}" class="btn btn-warning btn-sm">
                                <i class="fas fa-edit me-1"></i> Edit
                            </a>
                            <a href="{{ route('backend.books.index') }}" class="btn btn-light btn-sm">
                                <i class="fas fa-arrow-left me-1"></i> Back to List
                            </a>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <!-- Left Column - Cover Image & Actions -->
                        <div class="col-md-4">
                            <div class="card mb-4">
                                <div class="card-body text-center">
                                    @if($book->cover_image_url)
                                        <img src="{{ $book->cover_image_url }}" alt="Book Cover" 
                                             class="img-fluid rounded mb-3" style="max-height: 300px;">
                                    @else
                                        <div class="bg-light d-flex align-items-center justify-content-center rounded mb-3" 
                                             style="height: 300px;">
                                            <i class="fas fa-book fa-5x text-muted"></i>
                                        </div>
                                    @endif
                                    
                                    <div class="d-grid gap-2 mt-3">
                                        @if($book->pdf_file_url)
                                            <a href="{{ $book->pdf_file_url }}" target="_blank" 
                                               class="btn btn-primary">
                                                <i class="fas fa-file-pdf me-2"></i> View PDF
                                            </a>
                                        @else
                                            <span class="badge bg-secondary p-2">
                                                <i class="fas fa-file-pdf me-1"></i> No PDF Available
                                            </span>
                                        @endif
                                        
                                        <form action="{{ route('backend.books.toggle-availability', $book) }}" method="POST" class="d-grid">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" 
                                                    class="btn btn-{{ $book->available ? 'success' : 'secondary' }}">
                                                <i class="fas fa-{{ $book->available ? 'check' : 'times' }} me-2"></i>
                                                {{ $book->available ? 'Available' : 'Unavailable' }}
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>

                            <!-- Quick Stats -->
                            <div class="card">
                                <div class="card-header bg-light">
                                    <h6 class="mb-0">
                                        <i class="fas fa-chart-bar me-2"></i>Quick Stats
                                    </h6>
                                </div>
                                <div class="card-body">
                                    <div class="list-group list-group-flush">
                                        <div class="list-group-item d-flex justify-content-between align-items-center">
                                            <span>
                                                <i class="fas fa-cubes me-2 text-primary"></i>
                                                Total Quantity
                                            </span>
                                            <span class="badge bg-primary rounded-pill">{{ $book->quantity }}</span>
                                        </div>
                                        <div class="list-group-item d-flex justify-content-between align-items-center">
                                            <span>
                                                <i class="fas fa-handshake me-2 text-info"></i>
                                                Total Requests
                                            </span>
                                            <span class="badge bg-info rounded-pill">{{ $book->borrowRequests->count() }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Right Column - Book Details -->
                        <div class="col-md-8">
                            <!-- Basic Information -->
                            <div class="card mb-4">
                                <div class="card-header bg-light">
                                    <h6 class="mb-0">
                                        <i class="fas fa-info-circle me-2"></i>Basic Information
                                    </h6>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <strong class="text-muted">Title:</strong>
                                            <p class="mb-0 h5">{{ $book->title }}</p>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <strong class="text-muted">Author:</strong>
                                            <p class="mb-0 h6 text-primary">{{ $book->author }}</p>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <strong class="text-muted">Category:</strong>
                                            <p class="mb-0">
                                                <span class="badge bg-info text-dark">
                                                    {{ $book->category ? $book->category->name : 'Uncategorized' }}
                                                </span>
                                            </p>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <strong class="text-muted">Created Date:</strong>
                                            <p class="mb-0">{{ $book->created_at->format('M d, Y') }}</p>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <strong class="text-muted">Last Updated:</strong>
                                            <p class="mb-0">{{ $book->updated_at->format('M d, Y') }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Content Section -->
                            @if($book->description || $book->moral)
                            <div class="card mb-4">
                                <div class="card-header bg-light">
                                    <h6 class="mb-0">
                                        <i class="fas fa-align-left me-2"></i>Content
                                    </h6>
                                </div>
                                <div class="card-body">
                                    @if($book->description)
                                    <div class="mb-4">
                                        <strong class="text-muted">Description:</strong>
                                        <p class="mb-0 mt-2">{{ $book->description }}</p>
                                    </div>
                                    @endif

                                    @if($book->moral)
                                    <div>
                                        <strong class="text-muted">Moral / Lesson:</strong>
                                        <p class="mb-0 mt-2">{{ $book->moral }}</p>
                                    </div>
                                    @endif
                                </div>
                            </div>
                            @endif

                            <!-- Media & Resources -->
                            <div class="card mb-4">
                                <div class="card-header bg-light">
                                    <h6 class="mb-0">
                                        <i class="fas fa-paperclip me-2"></i>Media & Resources
                                    </h6>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <strong class="text-muted d-block mb-2">Cover Image:</strong>
                                            @if($book->cover_image_url)
                                                <span class="badge bg-success">
                                                    <i class="fas fa-check me-1"></i>Available
                                                </span>
                                            @else
                                                <span class="badge bg-secondary">
                                                    <i class="fas fa-times me-1"></i>No Image
                                                </span>
                                            @endif
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <strong class="text-muted d-block mb-2">PDF File:</strong>
                                            @if($book->pdf_file_url)
                                                <span class="badge bg-success">
                                                    <i class="fas fa-check me-1"></i>Available
                                                </span>
                                            @else
                                                <span class="badge bg-secondary">
                                                    <i class="fas fa-times me-1"></i>No PDF
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                    
                                    @if($book->video_url)
                                    <div class="mt-3">
                                        <strong class="text-muted d-block mb-2">Video URL:</strong>
                                        <a href="{{ $book->video_url }}" target="_blank" class="text-truncate d-inline-block" style="max-width: 100%;">
                                            <i class="fas fa-external-link-alt me-1"></i>{{ $book->video_url }}
                                        </a>
                                    </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
