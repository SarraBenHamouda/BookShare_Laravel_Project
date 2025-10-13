@extends("backend.layouts.app")

@section("title")
    @lang("Books Management")
@endsection

@section("breadcrumbs")
    <x-backend.breadcrumbs />
@endsection

@section("content")
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <h4 class="mb-0">
                            <i class="fas fa-book me-2"></i>
                            @lang("Books Management")
                        </h4>
                        <a href="{{ route('backend.books.create') }}" class="btn btn-light btn-sm">
                            <i class="fas fa-plus me-1"></i> Add New Book
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <!-- Statistics Cards -->
                    <div class="row mb-4">
                        <div class="col-md-3">
                            <div class="card border-success">
                                <div class="card-body">
                                    <div class="d-flex align-items-center">
                                        <div class="flex-shrink-0">
                                            <i class="fas fa-book fa-2x text-success"></i>
                                        </div>
                                        <div class="flex-grow-1 ms-3">
                                            <h4 class="mb-0">{{ $books->total() }}</h4>
                                            <small class="text-muted">Total Books</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card border-info">
                                <div class="card-body">
                                    <div class="d-flex align-items-center">
                                        <div class="flex-shrink-0">
                                            <i class="fas fa-check-circle fa-2x text-info"></i>
                                        </div>
                                        <div class="flex-grow-1 ms-3">
                                            <h4 class="mb-0">{{ $availableBooks }}</h4>
                                            <small class="text-muted">Available Books</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card border-warning">
                                <div class="card-body">
                                    <div class="d-flex align-items-center">
                                        <div class="flex-shrink-0">
                                            <i class="fas fa-file-pdf fa-2x text-warning"></i>
                                        </div>
                                        <div class="flex-grow-1 ms-3">
                                            <h4 class="mb-0">{{ $booksWithPDF }}</h4>
                                            <small class="text-muted">Books with PDF</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card border-danger">
                                <div class="card-body">
                                    <div class="d-flex align-items-center">
                                        <div class="flex-shrink-0">
                                            <i class="fas fa-times-circle fa-2x text-danger"></i>
                                        </div>
                                        <div class="flex-grow-1 ms-3">
                                            <h4 class="mb-0">{{ $outOfStockBooks }}</h4>
                                            <small class="text-muted">Out of Stock</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Books Table -->
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead class="table-dark">
                                <tr>
                                    <th>Cover</th>
                                    <th>Book Details</th>
                                    <th>Category</th>
                                    <th>Quantity</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($books as $book)
                                <tr>
                                    <td>
                                        @if($book->cover_image)
                                            <img src="{{ Storage::url($book->cover_image) }}" alt="Cover" 
                                                 class="rounded" style="width: 60px; height: 80px; object-fit: cover;">
                                        @else
                                            <div class="bg-secondary text-white text-center rounded d-flex align-items-center justify-content-center" 
                                                 style="width: 60px; height: 80px;">
                                                <i class="fas fa-book fa-lg"></i>
                                            </div>
                                        @endif
                                    </td>
                                    <td>
                                        <h6 class="mb-1">{{ $book->title }}</h6>
                                        <p class="mb-1 text-muted small">
                                            <i class="fas fa-user-edit me-1"></i>{{ $book->author }}
                                        </p>
                                        @if($book->description)
                                            <p class="mb-0 text-muted small">
                                                {{ Str::limit($book->description, 80) }}
                                            </p>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="badge bg-info text-dark">
                                            {{ $book->category ? $book->category->name : 'Uncategorized' }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge bg-{{ $book->quantity > 0 ? 'primary' : 'danger' }} fs-6">
                                            {{ $book->quantity }}
                                        </span>
                                    </td>
                                    <td>
                                        <form action="{{ route('backend.books.toggle-availability', $book) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn btn-sm btn-{{ $book->available ? 'success' : 'secondary' }}">
                                                <i class="fas fa-{{ $book->available ? 'check' : 'times' }} me-1"></i>
                                                {{ $book->available ? 'Available' : 'Unavailable' }}
                                            </button>
                                        </form>
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('backend.books.show', $book) }}" 
                                               class="btn btn-info btn-sm" 
                                               title="View Details">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('backend.books.edit', $book) }}" 
                                               class="btn btn-warning btn-sm" 
                                               title="Edit Book">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <form action="{{ route('backend.books.destroy', $book) }}" 
                                                  method="POST" 
                                                  class="d-inline"
                                                  onsubmit="return confirm('Are you sure you want to delete this book?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm" title="Delete Book">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="text-center py-4">
                                        <div class="text-muted">
                                            <i class="fas fa-book fa-3x mb-3"></i>
                                            <h5>No books found</h5>
                                            <p>Get started by creating your first book.</p>
                                            <a href="{{ route('backend.books.create') }}" class="btn btn-primary">
                                                <i class="fas fa-plus me-1"></i> Add New Book
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    @if($books->hasPages())
                    <div class="d-flex justify-content-between align-items-center mt-3">
                        <div class="text-muted">
                            Showing {{ $books->firstItem() }} to {{ $books->lastItem() }} of {{ $books->total() }} results
                        </div>
                        {{ $books->links() }}
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
