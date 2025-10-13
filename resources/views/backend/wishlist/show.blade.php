@extends("backend.layouts.app")

@section("title")
    @lang("Wishlist Book Details")
@endsection

@section("content")
    <div class="mb-4 card">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h4 class="mb-1">
                        <i class="fa-solid fa-heart text-danger me-2"></i>
                        @lang("Wishlist Book Details")
                    </h4>
                    <p class="text-muted mb-0">@lang("Complete information about the wished book")</p>
                </div>
                <div class="btn-group" role="group">
                    <a href="{{ route('backend.wishlist.edit', $wishlist->id) }}" 
                       class="btn btn-warning">
                        <i class="fa-solid fa-pen-to-square me-2"></i>
                        @lang("Edit")
                    </a>
                    <a href="{{ route('backend.wishlist.index') }}" 
                       class="btn btn-outline-secondary">
                        <i class="fa-solid fa-arrow-left me-2"></i>
                        @lang("Back")
                    </a>
                </div>
            </div>

            <div class="row">
                <div class="col-lg-8">
                    <div class="card">
                        <div class="card-header bg-primary text-white">
                            <h5 class="mb-0 card-title">
                                <i class="fa-solid fa-book me-2"></i>
                                @lang("Book Information")
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-4">
                                        <label class="form-label fw-bold text-muted">@lang("Book Title")</label>
                                        <div class="d-flex align-items-center mt-2">
                                            <div class="bg-primary rounded-circle p-2 me-3">
                                                <i class="fa-solid fa-book text-white"></i>
                                            </div>
                                            <div>
                                                <h5 class="mb-0">{{ $wishlist->book_title }}</h5>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-4">
                                        <label class="form-label fw-bold text-muted">@lang("Author")</label>
                                        <div class="d-flex align-items-center mt-2">
                                            <div class="bg-success rounded-circle p-2 me-3">
                                                <i class="fa-solid fa-user-pen text-white"></i>
                                            </div>
                                            <div>
                                                <h5 class="mb-0">{{ $wishlist->author }}</h5>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            @if($wishlist->notes)
                            <div class="mb-3">
                                <label class="form-label fw-bold text-muted">@lang("Notes")</label>
                                <div class="card bg-light">
                                    <div class="card-body">
                                        <div class="d-flex">
                                            <i class="fa-solid fa-sticky-note text-muted me-3 mt-1"></i>
                                            <div>
                                                {{ $wishlist->notes }}
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-4">
                    <div class="card">
                        <div class="card-header bg-info text-white">
                            <h5 class="mb-0 card-title">
                                <i class="fa-solid fa-user me-2"></i>
                                @lang("Reader")
                            </h5>
                        </div>
                        <div class="card-body text-center">
                            @if($wishlist->user->avatar ?? false)
                                <img src="{{ asset($wishlist->user->avatar) }}" 
                                     alt="{{ $wishlist->user->name }}" 
                                     class="avatar avatar-xxl mb-3">
                            @else
                                <div class="avatar avatar-xxl bg-secondary rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3">
                                    <i class="fa-solid fa-user fa-2x text-white"></i>
                                </div>
                            @endif
                            <h5 class="mb-1">{{ $wishlist->user->name ?? 'N/A' }}</h5>
                            @if($wishlist->user->email ?? false)
                                <p class="text-muted mb-3">{{ $wishlist->user->email }}</p>
                            @endif
                            <div class="badge bg-primary">
                                <i class="fa-solid fa-heart me-1"></i>
                                @lang("Wishes this book")
                            </div>
                        </div>
                    </div>
                    
                    <div class="card mt-3">
                        <div class="card-header">
                            <h5 class="mb-0 card-title">
                                <i class="fa-solid fa-clock me-2 text-muted"></i>
                                @lang("History")
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="timeline">
                                <div class="timeline-item">
                                    <div class="timeline-indicator bg-success">
                                        <i class="fa-solid fa-plus text-white"></i>
                                    </div>
                                    <div class="timeline-content">
                                        <small class="text-muted">@lang("Added on")</small>
                                        <div class="fw-semibold">{{ $wishlist->created_at->format('m/d/Y at H:i') }}</div>
                                    </div>
                                </div>
                                <div class="timeline-item">
                                    <div class="timeline-indicator bg-warning">
                                        <i class="fa-solid fa-pen text-white"></i>
                                    </div>
                                    <div class="timeline-content">
                                        <small class="text-muted">@lang("Modified on")</small>
                                        <div class="fw-semibold">{{ $wishlist->updated_at->format('m/d/Y at H:i') }}</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row mt-4">
                <div class="col-12">
                    <div class="d-flex justify-content-between align-items-center">
                        <form action="{{ route('backend.wishlist.destroy', $wishlist->id) }}" 
                              method="POST" 
                              onsubmit="return confirm('Are you sure you want to delete this book from the wishlist?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">
                                <i class="fa-solid fa-trash me-2"></i>
                                @lang("Delete")
                            </button>
                        </form>
                        
                        <div class="btn-group" role="group">
                            <a href="{{ route('backend.wishlist.edit', $wishlist->id) }}" 
                               class="btn btn-warning">
                                <i class="fa-solid fa-pen-to-square me-2"></i>
                                @lang("Edit")
                            </a>
                            <a href="{{ route('backend.wishlist.index') }}" 
                               class="btn btn-outline-primary">
                                <i class="fa-solid fa-list me-2"></i>
                                @lang("All Wishlists")
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        .timeline {
            position: relative;
            padding-left: 2rem;
        }
        .timeline-item {
            position: relative;
            margin-bottom: 1.5rem;
        }
        .timeline-indicator {
            position: absolute;
            left: -2rem;
            top: 0;
            width: 1.5rem;
            height: 1.5rem;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.75rem;
        }
        .timeline-content {
            padding-left: 0.5rem;
        }
    </style>
@endsection