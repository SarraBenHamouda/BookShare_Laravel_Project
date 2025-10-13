@extends("backend.layouts.app")

@section("title")
    @lang("Add Wishlist Book")
@endsection

@section("content")
    <div class="mb-4 card">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h4 class="mb-1">
                        <i class="fa-solid fa-plus text-success me-2"></i>
                        @lang("Add Wishlist Book")
                    </h4>
                    <p class="text-muted mb-0">@lang("Add a new book to the wishlist")</p>
                </div>
                <a href="{{ route('backend.wishlist.index') }}" class="btn btn-outline-secondary">
                    <i class="fa-solid fa-arrow-left me-2"></i>
                    @lang("Back")
                </a>
            </div>

            <form action="{{ route('backend.wishlist.store') }}" method="POST">
                @csrf
                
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
                                           value="{{ old('book_title') }}" 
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
                                           value="{{ old('author') }}" 
                                           required
                                           placeholder="Ex: Antoine de Saint-Exupéry">
                                    @error('author')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="user_id" class="form-label">
                                        @lang("Reader ID") <span class="text-danger">*</span>
                                    </label>
                                    <input type="number" 
                                           class="form-control @error('user_id') is-invalid @enderror" 
                                           id="user_id" 
                                           name="user_id" 
                                           value="{{ old('user_id') }}" 
                                           required
                                           placeholder="Ex: 1"
                                           min="1">
                                    @error('user_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <div class="form-text">
                                        @lang("Enter the numeric ID of the user who wants this book")
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-lg-4">
                        <div class="card bg-light">
                            <div class="card-header">
                                <h6 class="mb-0 card-title">
                                    <i class="fa-solid fa-info-circle me-2"></i>
                                    @lang("Information")
                                </h6>
                            </div>
                            <div class="card-body">
                                <div class="d-flex align-items-start mb-3">
                                    <i class="fa-solid fa-lightbulb text-warning mt-1 me-2"></i>
                                    <div>
                                        <small class="text-muted">
                                            @lang("Add books that readers wish to read or acquire.")
                                        </small>
                                    </div>
                                </div>
                                <div class="d-flex align-items-start mb-3">
                                    <i class="fa-solid fa-users text-info mt-1 me-2"></i>
                                    <div>
                                        <small class="text-muted">
                                            @lang("These wishes can be used to organize exchanges.")
                                        </small>
                                    </div>
                                </div>
                                <div class="d-flex align-items-start mb-3">
                                    <i class="fa-solid fa-id-card text-primary mt-1 me-2"></i>
                                    <div>
                                        <small class="text-muted">
                                            @lang("The user ID must match an existing reader in the system.")
                                        </small>
                                    </div>
                                </div>
                                <div class="d-flex align-items-start">
                                    <i class="fa-solid fa-heart text-danger mt-1 me-2"></i>
                                    <div>
                                        <small class="text-muted">
                                            @lang("Help readers find the books they are looking for.")
                                        </small>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Section to find user IDs -->
                        <div class="card mt-3">
                            <div class="card-header">
                                <h6 class="mb-0 card-title">
                                    <i class="fa-solid fa-search me-2"></i>
                                    @lang("Find a User ID")
                                </h6>
                            </div>
                            <div class="card-body">
                                <p class="small text-muted mb-2">
                                    @lang("To find a user ID:")
                                </p>
                                <ol class="small text-muted ps-3">
                                    <li>@lang("Go to the readers list")</li>
                                    <li>@lang("Note the ID displayed in the ID column")</li>
                                    <li>@lang("Use this ID in the form")</li>
                                </ol>
                                <a href="{{ route('backend.users.index') }}" class="btn btn-sm btn-outline-primary w-100">
                                    <i class="fa-solid fa-users me-1"></i>
                                    @lang("View Readers")
                                </a>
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
                            <button type="submit" class="btn btn-success">
                                <i class="fa-solid fa-check me-2"></i>
                                @lang("Save Book")
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection

