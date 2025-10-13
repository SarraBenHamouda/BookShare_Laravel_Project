@extends("backend.layouts.app")

@section("title")
    @lang("Borrow Request Details")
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
                            <i class="fas fa-eye me-2"></i>
                            @lang("Borrow Request Details") #{{ $borrowRequest->id }}
                        </h4>
                        <div class="gap-2 d-flex">
                            <a href="{{ route('backend.borrow-requests.index') }}" class="btn btn-light btn-sm">
                                <i class="fas fa-arrow-left me-1"></i> Back
                            </a>
                            <a href="{{ route('backend.borrow-requests.edit', $borrowRequest->id) }}" class="btn btn-warning btn-sm">
                                <i class="fas fa-edit me-1"></i> Edit
                            </a>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <!-- Main Information -->
                        <div class="col-md-8">
                            <div class="row">
                                <!-- Book Information -->
                                <div class="mb-4 col-md-6">
                                    <div class="card h-100">
                                        <div class="card-header bg-light">
                                            <h6 class="mb-0">
                                                <i class="fas fa-book me-2"></i>Book Information
                                            </h6>
                                        </div>
                                        <div class="card-body">
                                            <div class="d-flex align-items-start">
                                                <div class="flex-shrink-0">
                                                    @if($borrowRequest->book->image)
                                                        <img src="{{ asset('storage/' . $borrowRequest->book->image) }}" 
                                                             alt="{{ $borrowRequest->book->title }}" 
                                                             class="rounded" 
                                                             width="60" 
                                                             height="80"
                                                             style="object-fit: cover;">
                                                    @else
                                                        <div class="rounded bg-light d-flex align-items-center justify-content-center" 
                                                             style="width: 60px; height: 80px;">
                                                            <i class="fas fa-book text-muted fa-2x"></i>
                                                        </div>
                                                    @endif
                                                </div>
                                                <div class="flex-grow-1 ms-3">
                                                    <h5 class="card-title">{{ $borrowRequest->book->title }}</h5>
                                                    <p class="mb-1 text-muted">
                                                        <i class="fas fa-user-edit me-1"></i>
                                                        {{ $borrowRequest->book->author }}
                                                    </p>
                                                    <p class="mb-2 text-muted">
                                                        <i class="fas fa-copy me-1"></i>
                                                        {{ $borrowRequest->book->quantity }} copies available
                                                    </p>
                                                    @if($borrowRequest->book->moral)
                                                        <div class="py-2 mt-2 alert alert-info">
                                                            <small>
                                                                <i class="fas fa-lightbulb me-1"></i>
                                                                <strong>Moral:</strong> {{ Str::limit($borrowRequest->book->moral, 100) }}
                                                            </small>
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Borrower Information -->
                                <div class="mb-4 col-md-6">
                                    <div class="card h-100">
                                        <div class="card-header bg-light">
                                            <h6 class="mb-0">
                                                <i class="fas fa-user me-2"></i>Borrower Information
                                            </h6>
                                        </div>
                                        <div class="card-body">
                                            <div class="mb-3 d-flex align-items-center">
                                                <div class="flex-shrink-0">
                                                    <div class="bg-primary rounded-circle d-flex align-items-center justify-content-center" 
                                                         style="width: 50px; height: 50px;">
                                                        <span class="text-white fw-bold fs-5">
                                                            {{ substr($borrowRequest->borrower->name, 0, 1) }}
                                                        </span>
                                                    </div>
                                                </div>
                                                <div class="flex-grow-1 ms-3">
                                                    <h5 class="mb-1">{{ $borrowRequest->borrower->name }}</h5>
                                                    <p class="mb-0 text-muted">
                                                        <i class="fas fa-envelope me-1"></i>
                                                        {{ $borrowRequest->borrower->email }}
                                                    </p>
                                                </div>
                                            </div>
                                            <div class="mt-3">
                                                <small class="text-muted">
                                                    <i class="fas fa-clock me-1"></i>
                                                    Member since {{ $borrowRequest->borrower->created_at->format('M d, Y') }}
                                                </small>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Request Details -->
                                <div class="mb-4 col-12">
                                    <div class="card">
                                        <div class="card-header bg-light">
                                            <h6 class="mb-0">
                                                <i class="fas fa-info-circle me-2"></i>Request Details
                                            </h6>
                                        </div>
                                        <div class="card-body">
                                            <div class="row">
                                                <div class="col-md-3">
                                                    <div class="p-3 text-center border rounded">
                                                        <div class="mb-2 text-primary">
                                                            <i class="fas fa-calendar-day fa-2x"></i>
                                                        </div>
                                                        <h6 class="mb-1">Request Date</h6>
                                                        <p class="mb-0 fw-bold">{{ $borrowRequest->request_date->format('M d, Y') }}</p>
                                                        <small class="text-muted">{{ $borrowRequest->request_date->diffForHumans() }}</small>
                                                    </div>
                                                </div>
                                                <div class="col-md-3">
                                                    <div class="p-3 text-center border rounded">
                                                        <div class="mb-2 text-warning">
                                                            <i class="fas fa-tag fa-2x"></i>
                                                        </div>
                                                        <h6 class="mb-1">Status</h6>
                                                        <span class="badge 
                                                            @if($borrowRequest->status == 'pending') bg-warning
                                                            @elseif($borrowRequest->status == 'approved') bg-success
                                                            @else bg-danger @endif fs-6 px-3 py-2">
                                                            {{ ucfirst($borrowRequest->status) }}
                                                        </span>
                                                    </div>
                                                </div>
                                                <div class="col-md-3">
                                                    <div class="p-3 text-center border rounded">
                                                        <div class="mb-2 text-info">
                                                            <i class="fas fa-clock fa-2x"></i>
                                                        </div>
                                                        <h6 class="mb-1">Duration</h6>
                                                        <p class="mb-0 fw-bold">14 Days</p>
                                                        <small class="text-muted">Standard period</small>
                                                    </div>
                                                </div>
                                                <div class="col-md-3">
                                                    <div class="p-3 text-center border rounded">
                                                        <div class="mb-2 text-success">
                                                            <i class="fas fa-history fa-2x"></i>
                                                        </div>
                                                        <h6 class="mb-1">Last Updated</h6>
                                                        <p class="mb-0 fw-bold">{{ $borrowRequest->updated_at->format('M d, Y') }}</p>
                                                        <small class="text-muted">{{ $borrowRequest->updated_at->diffForHumans() }}</small>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Transaction Information & Actions -->
                        <div class="col-md-4">
                            @if($borrowRequest->transaction)
                                <!-- Transaction Details -->
                                <div class="mb-4 card">
                                    <div class="text-white card-header bg-success">
                                        <h6 class="mb-0">
                                            <i class="fas fa-exchange-alt me-2"></i>Transaction Details
                                        </h6>
                                    </div>
                                    <div class="card-body">
                                        <div class="mb-3">
                                            <label class="form-label fw-semibold">Start Date</label>
                                            <p class="mb-2">
                                                <i class="fas fa-play-circle me-2 text-primary"></i>
                                                {{ $borrowRequest->transaction->start_date->format('M d, Y') }}
                                            </p>
                                        </div>
                                        
                                        <div class="mb-3">
                                            <label class="form-label fw-semibold">Due Date</label>
                                            <p class="mb-2">
                                                <i class="fas fa-flag-checkered me-2 text-warning"></i>
                                                {{ $borrowRequest->transaction->due_date->format('M d, Y') }}
                                            </p>
                                        </div>
                                        
                                        <div class="mb-3">
                                            <label class="form-label fw-semibold">Return Date</label>
                                            <p class="mb-2">
                                                <i class="fas fa-undo me-2 text-info"></i>
                                                @if($borrowRequest->transaction->return_date)
                                                    {{ $borrowRequest->transaction->return_date->format('M d, Y') }}
                                                @else
                                                    <span class="text-muted">Not returned yet</span>
                                                @endif
                                            </p>
                                        </div>
                                        
                                        <div class="mb-3">
                                            <label class="form-label fw-semibold">Transaction Status</label>
                                            <p class="mb-0">
                                                @php
                                                    $txStatusConfig = [
                                                        'active' => ['color' => 'bg-primary', 'icon' => 'sync'],
                                                        'returned' => ['color' => 'bg-success', 'icon' => 'check-double'],
                                                        'overdue' => ['color' => 'bg-danger', 'icon' => 'exclamation-triangle']
                                                    ];
                                                    $txConfig = $txStatusConfig[$borrowRequest->transaction->status];
                                                @endphp
                                                <span class="badge {{ $txConfig['color'] }} px-3 py-2">
                                                    <i class="fas fa-{{ $txConfig['icon'] }} me-1"></i>
                                                    {{ ucfirst($borrowRequest->transaction->status) }}
                                                </span>
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            @endif

                            <!-- Quick Actions -->
                            <div class="card">
                                <div class="card-header bg-light">
                                    <h6 class="mb-0">
                                        <i class="fas fa-bolt me-2"></i>Quick Actions
                                    </h6>
                                </div>
                                <div class="card-body">
                                    <div class="gap-2 d-grid">
                                        <a href="{{ route('backend.borrow-requests.edit', $borrowRequest->id) }}" 
                                           class="btn btn-primary">
                                            <i class="fas fa-edit me-2"></i>Edit Request
                                        </a>
                                        
                                        @if($borrowRequest->status == 'pending')
                                            <form action="{{ route('backend.borrow-requests.approve', $borrowRequest->id) }}" 
                                                  method="POST" class="d-grid">
                                                @csrf
                                                <button type="submit" class="btn btn-success">
                                                    <i class="fas fa-check me-2"></i>Approve Request
                                                </button>
                                            </form>
                                            <form action="{{ route('backend.borrow-requests.reject', $borrowRequest->id) }}" 
                                                  method="POST" class="d-grid">
                                                @csrf
                                                <button type="submit" class="btn btn-warning">
                                                    <i class="fas fa-times me-2"></i>Reject Request
                                                </button>
                                            </form>
                                        @endif
                                        
                                        <a href="{{ route('backend.borrow-requests.index') }}" 
                                           class="btn btn-outline-secondary">
                                            <i class="fas fa-list me-2"></i>Back to List
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection