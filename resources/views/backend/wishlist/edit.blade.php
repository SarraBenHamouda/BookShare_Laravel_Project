@extends("backend.layouts.app")

@section("title")
    @lang("Edit Wishlist Book")
@endsection

@section("content")
    <div class="mb-4 card">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h4 class="mb-1">
                        <i class="fa-solid fa-pen-to-square text-warning me-2"></i>
                        @lang("Edit Wishlist Book")
                    </h4>
                    <p class="text-muted mb-0">@lang("Modify book information in the wishlist")</p>
                </div>
                <a href="{{ route('backend.wishlist.index') }}" class="btn btn-outline-secondary">
                    <i class="fa-solid fa-arrow-left me-2"></i>
                    @lang("Back")
                </a>
            </div>

            <form action="{{ route('backend.wishlist.update', $wishlist->id) }}" method="POST">
                @csrf
                @method('PUT')
                
                <div class="row">
                    <div class="col-lg-8">
                        <div class="card">
                            <div class="card-header bg-light">
                                <h5 class="mb-0 card-title">
                                    <i class="fa-solid fa-book me-2"></i>
                                    @lang("Book Information")
                                </h5>
                            </div>
                            <div class="card-body">
                                <div class="mb-3">
                                    <label for="book_title" class="form-label">
                                        @lang("Book Title") <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" 
                                           class="form-control @error('book_title') is-invalid @enderror" 
                                           id="book_title" 
                                           name="book_title" 
                                           value="{{ old('book_title', $wishlist->book_title) }}" 
                                           required
                                           placeholder="Ex: The Little Prince">
                                    @error('book_title')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="author" class="form-label">
                                        @lang("Author") <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" 
                                           class="form-control @error('author') is-invalid @enderror" 
                                           id="author" 
                                           name="author" 
                                           value="{{ old('author', $wishlist->author) }}" 
                                           required
                                           placeholder="Ex: Antoine de Saint-Exupéry">
                                    @error('author')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-lg-4">
                        <div class="card">
                            <div class="card-header bg-info text-white">
                                <h6 class="mb-0 card-title">
                                    <i class="fa-solid fa-circle-info me-2"></i>
                                    @lang("Book Details")
                                </h6>
                            </div>
                            <div class="card-body">
                                <div class="mb-3">
                                    <strong class="text-muted">@lang("Reader"):</strong>
                                    <div class="d-flex align-items-center mt-2">
                                        @if($wishlist->user->avatar ?? false)
                                            <img src="{{ asset($wishlist->user->avatar) }}" 
                                                 alt="{{ $wishlist->user->name }}" 
                                                 class="avatar avatar-sm me-2">
                                        @else
                                            <div class="avatar avatar-sm bg-secondary me-2 d-flex align-items-center justify-content-center">
                                                <i class="fa-solid fa-user text-white fa-xs"></i>
                                            </div>
                                        @endif
                                        <div>
                                            <div class="fw-semibold">{{ $wishlist->user->name ?? 'N/A' }}</div>
                                            <small class="text-muted">{{ $wishlist->user->email ?? '' }}</small>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="mb-3">
                                    <strong class="text-muted">@lang("Added on"):</strong>
                                    <div class="mt-1">
                                        <i class="fa-solid fa-calendar-plus text-muted me-1"></i>
                                        <span class="text-muted">{{ $wishlist->created_at->format('m/d/Y at H:i') }}</span>
                                    </div>
                                </div>
                                
                                <div class="mb-3">
                                    <strong class="text-muted">@lang("Modified on"):</strong>
                                    <div class="mt-1">
                                        <i class="fa-solid fa-calendar-check text-muted me-1"></i>
                                        <span class="text-muted">{{ $wishlist->updated_at->format('m/d/Y at H:i') }}</span>
                                    </div>
                                </div>
                                
                                <div class="mt-4 p-3 bg-light rounded">
                                    <small class="text-muted">
                                        <i class="fa-solid fa-clock me-1"></i>
                                        @lang("Last modification") : {{ $wishlist->updated_at->diffForHumans() }}
                                    </small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row mt-4">
                    <div class="col-12">
                        <div class="d-flex justify-content-between align-items-center">
                            <a href="{{ route('backend.wishlist.index') }}" class="btn btn-outline-secondary">
                                <i class="fa-solid fa-times me-2"></i>
                                @lang("Cancel")
                            </a>
                            <button type="submit" class="btn btn-warning">
                                <i class="fa-solid fa-rotate me-2"></i>
                                @lang("Update")
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection