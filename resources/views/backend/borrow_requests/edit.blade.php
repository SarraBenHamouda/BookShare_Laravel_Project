@extends("backend.layouts.app")

@section("title")
    @lang("Edit Borrow Request")
@endsection

@section("breadcrumbs")
    <x-backend.breadcrumbs />
@endsection

@section("content")
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="text-white card-header bg-primary">
                    <div class="d-flex justify-content-between align-items-center">
                        <h4 class="mb-0">
                            <i class="fas fa-edit me-2"></i>
                            @lang("Edit Borrow Request") #{{ $borrowRequest->id }}
                        </h4>
                        <a href="{{ route('backend.borrow-requests.index') }}" class="btn btn-light btn-sm">
                            <i class="fas fa-arrow-left me-1"></i> Back
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <form action="{{ route('backend.borrow-requests.update', $borrowRequest->id) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        
                        <!-- Current Request Summary -->
                        <div class="mb-4 row">
                            <div class="col-12">
                                <div class="alert alert-info">
                                    <div class="d-flex align-items-center">
                                        <i class="fas fa-info-circle fa-2x me-3"></i>
                                        <div>
                                            <h6 class="mb-1">Current Request Details</h6>
                                            <p class="mb-0">
                                                <strong>Book:</strong> {{ $borrowRequest->book->title }} | 
                                                <strong>Borrower:</strong> {{ $borrowRequest->borrower->name }} | 
                                                <strong>Status:</strong> 
                                                <span class="badge 
                                                    @if($borrowRequest->status == 'pending') bg-warning
                                                    @elseif($borrowRequest->status == 'approved') bg-success
                                                    @else bg-danger @endif">
                                                    {{ ucfirst($borrowRequest->status) }}
                                                </span>
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <!-- Book Selection -->
                            <div class="col-md-6">
                                <div class="mb-4 card">
                                    <div class="card-header bg-light">
                                        <h6 class="mb-0">
                                            <i class="fas fa-book me-2"></i>Book Information
                                        </h6>
                                    </div>
                                    <div class="card-body">
                                        <div class="mb-3">
                                            <label for="book_id" class="form-label fw-semibold">Select Book *</label>
                                            <select name="book_id" id="book_id" class="form-select @error('book_id') is-invalid @enderror" required>
                                                <option value="">@lang("Choose a book...")</option>
                                                @foreach($books as $book)
                                                    <option value="{{ $book->id }}" 
                                                        {{ $borrowRequest->book_id == $book->id ? 'selected' : '' }}
                                                        data-quantity="{{ $book->quantity }}"
                                                        data-author="{{ $book->author }}">
                                                        {{ $book->title }} - {{ $book->author }} ({{ $book->quantity }} available)
                                                    </option>
                                                @endforeach
                                            </select>
                                            @error('book_id')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        
                                        <!-- Selected Book Preview -->
                                        <div id="bookPreview" class="p-3 mt-3 rounded bg-light d-none">
                                            <div class="d-flex align-items-center">
                                                <div class="flex-shrink-0">
                                                    <i class="fas fa-book fa-2x text-muted"></i>
                                                </div>
                                                <div class="flex-grow-1 ms-3">
                                                    <h6 id="bookTitle" class="mb-1"></h6>
                                                    <p id="bookDetails" class="mb-0 text-muted small"></p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Borrower Selection -->
                            <div class="col-md-6">
                                <div class="mb-4 card">
                                    <div class="card-header bg-light">
                                        <h6 class="mb-0">
                                            <i class="fas fa-user me-2"></i>Borrower Information
                                        </h6>
                                    </div>
                                    <div class="card-body">
                                        <div class="mb-3">
                                            <label for="borrower_id" class="form-label fw-semibold">Select Borrower *</label>
                                            <select name="borrower_id" id="borrower_id" class="form-select @error('borrower_id') is-invalid @enderror" required>
                                                <option value="">@lang("Choose a borrower...")</option>
                                                @foreach($users as $user)
                                                    <option value="{{ $user->id }}" 
                                                        {{ $borrowRequest->borrower_id == $user->id ? 'selected' : '' }}
                                                        data-email="{{ $user->email }}">
                                                        {{ $user->name }} ({{ $user->email }})
                                                    </option>
                                                @endforeach
                                            </select>
                                            @error('borrower_id')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        
                                        <!-- Selected User Preview -->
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

                        <div class="row">
                            <!-- Request Details -->
                            <div class="col-md-6">
                                <div class="mb-4 card">
                                    <div class="card-header bg-light">
                                        <h6 class="mb-0">
                                            <i class="fas fa-calendar me-2"></i>Request Details
                                        </h6>
                                    </div>
                                    <div class="card-body">
                                        <div class="mb-3">
                                            <label for="request_date" class="form-label fw-semibold">Request Date *</label>
                                            <div class="input-group">
                                                <span class="input-group-text">
                                                    <i class="fas fa-calendar-alt"></i>
                                                </span>
                                                <input type="date" name="request_date" id="request_date" 
                                                       class="form-control @error('request_date') is-invalid @enderror" 
                                                       value="{{ old('request_date', $borrowRequest->request_date->format('Y-m-d')) }}" required>
                                            </div>
                                            @error('request_date')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Status Update -->
                            <div class="col-md-6">
                                <div class="mb-4 card">
                                    <div class="card-header bg-light">
                                        <h6 class="mb-0">
                                            <i class="fas fa-tag me-2"></i>Request Status
                                        </h6>
                                    </div>
                                    <div class="card-body">
                                        <div class="mb-3">
                                            <label for="status" class="form-label fw-semibold">Status *</label>
                                            <select name="status" id="status" class="form-select @error('status') is-invalid @enderror" required>
                                                <option value="pending" {{ $borrowRequest->status == 'pending' ? 'selected' : '' }}>
                                                    <i class="fas fa-clock me-1"></i> Pending
                                                </option>
                                                <option value="approved" {{ $borrowRequest->status == 'approved' ? 'selected' : '' }}>
                                                    <i class="fas fa-check me-1"></i> Approved
                                                </option>
                                                <option value="rejected" {{ $borrowRequest->status == 'rejected' ? 'selected' : '' }}>
                                                    <i class="fas fa-times me-1"></i> Rejected
                                                </option>
                                            </select>
                                            @error('status')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        
                                        <!-- Status Help Text -->
                                        <div class="mt-3 alert alert-warning">
                                            <small>
                                                <i class="fas fa-exclamation-triangle me-1"></i>
                                                <strong>Note:</strong> Changing status to "Approved" will create a transaction record automatically.
                                            </small>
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
                                            <div>
                                                <a href="{{ route('backend.borrow-requests.index') }}" class="btn btn-outline-secondary">
                                                    <i class="fas fa-arrow-left me-2"></i>Cancel
                                                </a>
                                            </div>
                                            <div class="gap-2 d-flex">
                                                <a href="{{ route('backend.borrow-requests.show', $borrowRequest->id) }}" 
                                                   class="btn btn-info">
                                                    <i class="fas fa-eye me-2"></i>View Details
                                                </a>
                                                <button type="submit" class="btn btn-primary">
                                                    <i class="fas fa-save me-2"></i>Update Request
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
    const bookDetails = document.getElementById('bookDetails');

    bookSelect.addEventListener('change', function() {
        const selectedOption = this.options[this.selectedIndex];
        if (selectedOption.value) {
            const quantity = selectedOption.getAttribute('data-quantity');
            const author = selectedOption.getAttribute('data-author');
            
            bookTitle.textContent = selectedOption.text.split(' - ')[0];
            bookDetails.textContent = `by ${author} | ${quantity} copies available`;
            bookPreview.classList.remove('d-none');
        } else {
            bookPreview.classList.add('d-none');
        }
    });

    // Trigger change on page load if book is selected
    if (bookSelect.value) {
        bookSelect.dispatchEvent(new Event('change'));
    }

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

    // Trigger change on page load if user is selected
    if (userSelect.value) {
        userSelect.dispatchEvent(new Event('change'));
    }

    // Form validation enhancement
    const form = document.querySelector('form');
    form.addEventListener('submit', function(e) {
        const status = document.getElementById('status').value;
        if (status === 'approved') {
            if (!confirm('Are you sure you want to approve this request? This will create a transaction.')) {
                e.preventDefault();
            }
        }
    });
});
</script>
@endpush