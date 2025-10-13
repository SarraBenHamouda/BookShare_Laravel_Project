@extends("backend.layouts.app")

@section("title")
    @lang("Create Borrow Request")
@endsection

@section("breadcrumbs")
    <x-backend.breadcrumbs />
@endsection

@section("content")
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="text-white card-header bg-success">
                    <div class="d-flex justify-content-between align-items-center">
                        <h4 class="mb-0">
                            <i class="fas fa-plus-circle me-2"></i>
                            @lang("Create New Borrow Request")
                        </h4>
                        <a href="{{ route('backend.borrow-requests.index') }}" class="btn btn-light btn-sm">
                            <i class="fas fa-arrow-left me-1"></i> Back to List
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <form action="{{ route('backend.borrow-requests.store') }}" method="POST" id="borrowRequestForm">
                        @csrf
                        
                        <div class="row">
                            <!-- Book Selection -->
                            <div class="col-md-6">
                                <div class="mb-4 card">
                                    <div class="card-header bg-light">
                                        <h6 class="mb-0">
                                            <i class="fas fa-book me-2"></i>Book Selection
                                        </h6>
                                    </div>
                                    <div class="card-body">
                                        <div class="mb-3">
                                            <label for="book_id" class="form-label fw-semibold">
                                                Select Book *
                                                <span class="text-danger">*</span>
                                            </label>
                                            <select name="book_id" id="book_id" class="form-select @error('book_id') is-invalid @enderror" required>
                                                <option value="">@lang("Choose a book...")</option>
                                                @foreach($books as $book)
                                                    @if($book->available && $book->quantity > 0)
                                                        <option value="{{ $book->id }}" 
                                                            {{ old('book_id') == $book->id ? 'selected' : '' }}
                                                            data-quantity="{{ $book->quantity }}"
                                                            data-author="{{ $book->author }}"
                                                            data-description="{{ Str::limit($book->description, 100) }}">
                                                            {{ $book->title }} - {{ $book->author }} ({{ $book->quantity }} available)
                                                        </option>
                                                    @endif
                                                @endforeach
                                            </select>
                                            @error('book_id')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                            <div class="form-text">
                                                <i class="fas fa-info-circle me-1"></i>
                                                Only available books with quantity > 0 are shown.
                                            </div>
                                        </div>
                                        
                                        <!-- Book Preview -->
                                        <div id="bookPreview" class="p-3 mt-3 rounded bg-light d-none">
                                            <div class="d-flex align-items-start">
                                                <div class="flex-shrink-0">
                                                    <i class="fas fa-book fa-2x text-muted"></i>
                                                </div>
                                                <div class="flex-grow-1 ms-3">
                                                    <h6 id="bookTitle" class="mb-1"></h6>
                                                    <p id="bookAuthor" class="mb-1 text-muted small"></p>
                                                    <p id="bookDescription" class="mb-2 text-muted small"></p>
                                                    <div class="gap-2 d-flex">
                                                        <span id="bookQuantity" class="badge bg-success"></span>
                                                        <span class="badge bg-info">Available</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- No Books Available Warning -->
                                        @if($books->where('available', true)->where('quantity', '>', 0)->count() == 0)
                                            <div class="mt-3 alert alert-warning">
                                                <i class="fas fa-exclamation-triangle me-2"></i>
                                                No books are currently available for borrowing. Please add books first.
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <!-- Borrower Selection -->
                            <div class="col-md-6">
                                <div class="mb-4 card">
                                    <div class="card-header bg-light">
                                        <h6 class="mb-0">
                                            <i class="fas fa-user me-2"></i>Borrower Selection
                                        </h6>
                                    </div>
                                    <div class="card-body">
                                        <div class="mb-3">
                                            <label for="borrower_id" class="form-label fw-semibold">
                                                Select Borrower *
                                                <span class="text-danger">*</span>
                                            </label>
                                            <select name="borrower_id" id="borrower_id" class="form-select @error('borrower_id') is-invalid @enderror" required>
                                                <option value="">@lang("Choose a borrower...")</option>
                                                @foreach($users as $user)
                                                    <option value="{{ $user->id }}" 
                                                        {{ old('borrower_id') == $user->id ? 'selected' : '' }}
                                                        data-email="{{ $user->email }}">
                                                        {{ $user->name }} ({{ $user->email }})
                                                    </option>
                                                @endforeach
                                            </select>
                                            @error('borrower_id')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        
                                        <!-- User Preview -->
                                        <div id="userPreview" class="p-3 mt-3 rounded bg-light d-none">
                                            <div class="d-flex align-items-center">
                                                <div class="flex-shrink-0">
                                                    <div class="bg-primary rounded-circle d-flex align-items-center justify-content-center" 
                                                         style="width: 40px; height: 40px;">
                                                        <span class="text-white fw-bold" id="userInitial"></span>
                                                    </div>
                                                </div>
                                                <div class="flex-grow-1 ms-3">
                                                    <h6 id="userName" class="mb-1"></h6>
                                                    <p id="userEmail" class="mb-0 text-muted small"></p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Request Details -->
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-4 card">
                                    <div class="card-header bg-light">
                                        <h6 class="mb-0">
                                            <i class="fas fa-calendar me-2"></i>Request Details
                                        </h6>
                                    </div>
                                    <div class="card-body">
                                        <div class="mb-3">
                                            <label for="request_date" class="form-label fw-semibold">
                                                Request Date *
                                                <span class="text-danger">*</span>
                                            </label>
                                            <div class="input-group">
                                                <span class="input-group-text">
                                                    <i class="fas fa-calendar-alt"></i>
                                                </span>
                                                <input type="date" name="request_date" id="request_date" 
                                                       class="form-control @error('request_date') is-invalid @enderror" 
                                                       value="{{ old('request_date', date('Y-m-d')) }}" required>
                                            </div>
                                            @error('request_date')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                            <div class="form-text">
                                                <i class="fas fa-info-circle me-1"></i>
                                                The date when the borrower wants to pick up the book.
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Additional Information -->
                            <div class="col-md-6">
                                <div class="mb-4 card">
                                    <div class="card-header bg-light">
                                        <h6 class="mb-0">
                                            <i class="fas fa-info-circle me-2"></i>Additional Information
                                        </h6>
                                    </div>
                                    <div class="card-body">
                                        <div class="alert alert-info">
                                            <h6 class="alert-heading">
                                                <i class="fas fa-lightbulb me-2"></i>Important Notes
                                            </h6>
                                            <ul class="mb-0 ps-3">
                                                <li>New requests are created with "Pending" status</li>
                                                <li>You can approve or reject requests later</li>
                                                <li>Approved requests will create transaction records</li>
                                                <li>Book quantity will be updated automatically</li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="row">
                            <div class="col-12">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <a href="{{ route('backend.borrow-requests.index') }}" class="btn btn-outline-secondary">
                                                <i class="fas fa-times me-2"></i>Cancel
                                            </a>
                                            <div class="gap-2 d-flex">
                                                <button type="reset" class="btn btn-warning">
                                                    <i class="fas fa-undo me-2"></i>Reset Form
                                                </button>
                                                <button type="submit" class="btn btn-success" id="submitBtn">
                                                    <i class="fas fa-plus-circle me-2"></i>Create Borrow Request
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Book selection preview
    const bookSelect = document.getElementById('book_id');
    const bookPreview = document.getElementById('bookPreview');
    const bookTitle = document.getElementById('bookTitle');
    const bookAuthor = document.getElementById('bookAuthor');
    const bookDescription = document.getElementById('bookDescription');
    const bookQuantity = document.getElementById('bookQuantity');

    bookSelect.addEventListener('change', function() {
        const selectedOption = this.options[this.selectedIndex];
        if (selectedOption.value) {
            const quantity = selectedOption.getAttribute('data-quantity');
            const author = selectedOption.getAttribute('data-author');
            const description = selectedOption.getAttribute('data-description');
            
            bookTitle.textContent = selectedOption.text.split(' - ')[0];
            bookAuthor.textContent = `by ${author}`;
            bookDescription.textContent = description || 'No description available';
            bookQuantity.textContent = `${quantity} copies available`;
            bookPreview.classList.remove('d-none');
        } else {
            bookPreview.classList.add('d-none');
        }
    });

    // User selection preview
    const userSelect = document.getElementById('borrower_id');
    const userPreview = document.getElementById('userPreview');
    const userInitial = document.getElementById('userInitial');
    const userName = document.getElementById('userName');
    const userEmail = document.getElementById('userEmail');

    userSelect.addEventListener('change', function() {
        const selectedOption = this.options[this.selectedIndex];
        if (selectedOption.value) {
            const email = selectedOption.getAttribute('data-email');
            const name = selectedOption.text.split(' (')[0];
            
            userInitial.textContent = name.charAt(0).toUpperCase();
            userName.textContent = name;
            userEmail.textContent = email;
            userPreview.classList.remove('d-none');
        } else {
            userPreview.classList.add('d-none');
        }
    });

    // Form submission handling
    const form = document.getElementById('borrowRequestForm');
    const submitBtn = document.getElementById('submitBtn');

    form.addEventListener('submit', function(e) {
        // Add loading state to button
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Creating...';
    });

    // Set minimum date to today
    const today = new Date().toISOString().split('T')[0];
    document.getElementById('request_date').min = today;
});
</script>
@endpush
