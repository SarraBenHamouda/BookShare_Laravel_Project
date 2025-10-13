@extends("backend.layouts.app")

@section("title")
    @lang("Borrow Requests Management")
@endsection

@section("breadcrumbs")
    <x-backend.breadcrumbs />
@endsection

@section("content")
    <div class="card">
        <div class="card-body">
            <x-backend.section-header>
                @lang("Borrow Requests Management")
                <x-slot name="toolbar">
                    <div class="gap-2 d-flex">
                        <!-- Filter Dropdown -->
                        <div class="dropdown">
                            <button class="btn btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                <i class="fa-solid fa-filter me-2"></i>Filter
                            </button>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="{{ request()->fullUrlWithQuery(['status' => '']) }}">All Requests</a></li>
                                <li><a class="dropdown-item" href="{{ request()->fullUrlWithQuery(['status' => 'pending']) }}">Pending</a></li>
                                <li><a class="dropdown-item" href="{{ request()->fullUrlWithQuery(['status' => 'approved']) }}">Approved</a></li>
                                <li><a class="dropdown-item" href="{{ request()->fullUrlWithQuery(['status' => 'rejected']) }}">Rejected</a></li>
                            </ul>
                        </div>

                        <!-- Export Button -->
                        <button class="btn btn-outline-primary">
                            <i class="fa-solid fa-download me-2"></i>Export
                        </button>

                        <!-- Create Button -->
                        <a href="{{ route('backend.borrow-requests.create') }}" class="btn btn-primary">
                            <i class="fa-solid fa-plus me-2"></i>
                            @lang("Create Borrow Request")
                        </a>
                    </div>
                </x-slot>
            </x-backend.section-header>

            <!-- Stats Cards -->
            <div class="mb-4 row">
                <div class="col-md-3">
                    <div class="text-white card bg-primary">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h4 class="mb-0">{{ $borrowRequests->total() }}</h4>
                                    <small>Total Requests</small>
                                </div>
                                <i class="opacity-50 fa-solid fa-list fa-2x"></i>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-warning text-dark">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h4 class="mb-0">{{ $borrowRequests->where('status', 'pending')->count() }}</h4>
                                    <small>Pending</small>
                                </div>
                                <i class="opacity-50 fa-solid fa-clock fa-2x"></i>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="text-white card bg-success">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h4 class="mb-0">{{ $borrowRequests->where('status', 'approved')->count() }}</h4>
                                    <small>Approved</small>
                                </div>
                                <i class="opacity-50 fa-solid fa-check fa-2x"></i>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="text-white card bg-danger">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h4 class="mb-0">{{ $borrowRequests->where('status', 'rejected')->count() }}</h4>
                                    <small>Rejected</small>
                                </div>
                                <i class="opacity-50 fa-solid fa-times fa-2x"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Search and Filters -->
            <div class="mb-3 row">
                <div class="col-md-6">
                    <form method="GET" class="gap-2 d-flex">
                        <div class="input-group">
                            <span class="input-group-text">
                                <i class="fa-solid fa-search"></i>
                            </span>
                            <input type="text" name="search" class="form-control" placeholder="Search books or borrowers..." 
                                   value="{{ request('search') }}">
                        </div>
                        <button type="submit" class="btn btn-primary">Search</button>
                        @if(request()->has('search') || request()->has('status'))
                            <a href="{{ route('backend.borrow-requests.index') }}" class="btn btn-outline-secondary">Clear</a>
                        @endif
                    </form>
                </div>
                <div class="col-md-6 text-end">
                    <div class="text-muted">
                        Showing {{ $borrowRequests->firstItem() ?? 0 }}-{{ $borrowRequests->lastItem() ?? 0 }} of {{ $borrowRequests->total() }} requests
                    </div>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table align-middle table-hover table-striped">
                    <thead class="table-light">
                        <tr>
                            <th width="80">ID</th>
                            <th>Book Details</th>
                            <th>Borrower</th>
                            <th>Request Date</th>
                            <th>Status</th>
                            <th width="200" class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($borrowRequests as $request)
                            <tr class="@if($request->status == 'pending') table-warning @endif">
                                <td>
                                    <span class="badge bg-secondary">#{{ $request->id }}</span>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="flex-shrink-0">
                                            @if($request->book->image)
                                                <img src="{{ asset('storage/' . $request->book->image) }}" 
                                                     alt="{{ $request->book->title }}" 
                                                     class="rounded" 
                                                     width="40" 
                                                     height="50"
                                                     style="object-fit: cover;">
                                            @else
                                                <div class="rounded bg-light d-flex align-items-center justify-content-center" 
                                                     style="width: 40px; height: 50px;">
                                                    <i class="fa-solid fa-book text-muted"></i>
                                                </div>
                                            @endif
                                        </div>
                                        <div class="flex-grow-1 ms-3">
                                            <h6 class="mb-0">{{ Str::limit($request->book->title, 40) }}</h6>
                                            <small class="text-muted">by {{ $request->book->author }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="flex-shrink-0">
                                            <div class="bg-primary rounded-circle d-flex align-items-center justify-content-center" 
                                                 style="width: 35px; height: 35px;">
                                                <span class="text-white fw-bold">
                                                    {{ substr($request->borrower->name, 0, 1) }}
                                                </span>
                                            </div>
                                        </div>
                                        <div class="flex-grow-1 ms-2">
                                            <h6 class="mb-0">{{ $request->borrower->name }}</h6>
                                            <small class="text-muted">{{ $request->borrower->email }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="text-nowrap">
                                        <strong>{{ $request->request_date->format('M d, Y') }}</strong>
                                        <br>
                                        <small class="text-muted">{{ $request->request_date->diffForHumans() }}</small>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge 
                                        @if($request->status == 'pending') bg-warning
                                        @elseif($request->status == 'approved') bg-success
                                        @else bg-danger @endif rounded-pill px-3 py-2">
                                        <i class="fa-solid 
                                            @if($request->status == 'pending') fa-clock
                                            @elseif($request->status == 'approved') fa-check
                                            @else fa-times @endif me-1"></i>
                                        {{ ucfirst($request->status) }}
                                    </span>
                                </td>
                                <td>
                                    <div class="gap-1 d-flex justify-content-center">
                                        <!-- View Button -->
                                        <a href="{{ route('backend.borrow-requests.show', $request->id) }}" 
                                           class="btn btn-info btn-sm" 
                                           data-bs-toggle="tooltip" 
                                           title="View Details">
                                            <i class="fa-solid fa-eye"></i>
                                        </a>

                                        <!-- Edit Button -->
                                        <a href="{{ route('backend.borrow-requests.edit', $request->id) }}" 
                                           class="btn btn-primary btn-sm" 
                                           data-bs-toggle="tooltip" 
                                           title="Edit Request">
                                            <i class="fa-solid fa-edit"></i>
                                        </a>
                                        
                                        @if($request->status == 'pending')
                                            <!-- Approve Button -->
                                            <form action="{{ route('backend.borrow-requests.approve', $request->id) }}" 
                                                  method="POST" class="d-inline">
                                                @csrf
                                                @method('POST')
                                                <button type="submit" 
                                                        class="btn btn-success btn-sm" 
                                                        data-bs-toggle="tooltip" 
                                                        title="Approve Request"
                                                        onclick="return confirm('Are you sure you want to approve this borrow request?')">
                                                    <i class="fa-solid fa-check"></i>
                                                </button>
                                            </form>

                                            <!-- Reject Button -->
                                            <form action="{{ route('backend.borrow-requests.reject', $request->id) }}" 
                                                  method="POST" class="d-inline">
                                                @csrf
                                                @method('POST')
                                                <button type="submit" 
                                                        class="btn btn-warning btn-sm" 
                                                        data-bs-toggle="tooltip" 
                                                        title="Reject Request"
                                                        onclick="return confirm('Are you sure you want to reject this borrow request?')">
                                                    <i class="fa-solid fa-times"></i>
                                                </button>
                                            </form>
                                        @endif
                                        
                                        <!-- Delete Button -->
                                        <form action="{{ route('backend.borrow-requests.destroy', $request->id) }}" 
                                              method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" 
                                                    class="btn btn-danger btn-sm" 
                                                    data-bs-toggle="tooltip" 
                                                    title="Delete Request"
                                                    onclick="return confirm('Are you sure you want to delete this request? This action cannot be undone.')">
                                                <i class="fa-solid fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-4 text-center">
                                    <div class="empty-state">
                                        <i class="mb-3 fa-solid fa-inbox fa-3x text-muted"></i>
                                        <h5>No borrow requests found</h5>
                                        <p class="text-muted">There are no borrow requests matching your criteria.</p>
                                        @if(request()->has('search') || request()->has('status'))
                                            <a href="{{ route('backend.borrow-requests.index') }}" class="btn btn-primary">
                                                Clear Filters
                                            </a>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if($borrowRequests->hasPages())
                <div class="mt-4 d-flex justify-content-between align-items-center">
                    <div class="text-muted">
                        Showing {{ $borrowRequests->firstItem() ?? 0 }}-{{ $borrowRequests->lastItem() ?? 0 }} of {{ $borrowRequests->total() }} requests
                    </div>
                    <div>
                        {{ $borrowRequests->links() }}
                    </div>
                </div>
            @endif
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        // Initialize tooltips
        document.addEventListener('DOMContentLoaded', function() {
            var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
            var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl)
            });
        });

        // Auto-dismiss alerts after 5 seconds
        document.addEventListener('DOMContentLoaded', function() {
            setTimeout(function() {
                const alerts = document.querySelectorAll('.alert');
                alerts.forEach(function(alert) {
                    const bsAlert = new bootstrap.Alert(alert);
                    bsAlert.close();
                });
            }, 5000);
        });
    </script>
@endpush

@push('styles')
    <style>
        .table > :not(caption) > * > * {
            padding: 0.75rem 0.5rem;
        }
        .empty-state {
            padding: 2rem 0;
        }
        .badge {
            font-size: 0.75em;
        }
        .btn-group .btn {
            margin-right: 0.25rem;
        }
        .table-hover tbody tr:hover {
            background-color: rgba(0, 0, 0, 0.025);
        }
    </style>
@endpush
