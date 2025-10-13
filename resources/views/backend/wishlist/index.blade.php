@extends("backend.layouts.app")

@section("title")
    @lang("Wishlist Management")
@endsection

@section("content")
    <div class="mb-4 card">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h4 class="mb-1">
                        <i class="fa-solid fa-heart text-primary me-2"></i>
                        @lang("Wishlist Books")
                    </h4>
                    <p class="text-muted mb-0">@lang("Manage books that readers wish to acquire")</p>
                </div>
                <a href="{{ route('backend.wishlist.create') }}" class="btn btn-primary">
                    <i class="fa-solid fa-plus me-2"></i>
                    @lang("Add Book")
                </a>
            </div>

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fa-solid fa-check-circle me-2"></i>
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-coreui-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if($wishlists->count() > 0)
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>@lang("ID")</th>
                                <th>@lang("Book")</th>
                                <th>@lang("Author")</th>
                                <th>@lang("Reader")</th>
                                <th>@lang("Date")</th>
                                <th class="text-end">@lang("Actions")</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($wishlists as $wishlist)
                                <tr>
                                    <td><strong>#{{ $wishlist->id }}</strong></td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="bg-primary rounded-circle p-2 me-3">
                                                <i class="fa-solid fa-book text-white fa-sm"></i>
                                            </div>
                                            <div>
                                                <div class="fw-semibold">{{ $wishlist->book_title }}</div>
                                                @if($wishlist->notes)
                                                    <small class="text-muted">{{ Str::limit($wishlist->notes, 30) }}</small>
                                                @endif
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <i class="fa-solid fa-user-pen text-muted me-2"></i>
                                            {{ $wishlist->author }}
                                        </div>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            @if($wishlist->user->avatar ?? false)
                                                <img src="{{ asset($wishlist->user->avatar) }}" alt="{{ $wishlist->user->name }}" class="avatar avatar-xs me-2">
                                            @else
                                                <div class="avatar avatar-xs bg-secondary me-2 d-flex align-items-center justify-content-center">
                                                    <i class="fa-solid fa-user text-white fa-xs"></i>
                                                </div>
                                            @endif
                                            <div>
                                                <div class="fw-semibold">{{ $wishlist->user->name ?? 'N/A' }}</div>
                                                <small class="text-muted">{{ $wishlist->user->email ?? '' }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <small class="text-muted">
                                            {{ $wishlist->created_at->format('m/d/Y') }}
                                        </small>
                                    </td>
                                    <td class="text-end">
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('backend.wishlist.show', $wishlist->id) }}" 
                                               class="btn btn-outline-info btn-sm"
                                               data-toggle="tooltip"
                                               title="View details">
                                                <i class="fa-solid fa-eye"></i>
                                            </a>
                                            <a href="{{ route('backend.wishlist.edit', $wishlist->id) }}" 
                                               class="btn btn-outline-warning btn-sm"
                                               data-toggle="tooltip"
                                               title="Edit">
                                                <i class="fa-solid fa-pen-to-square"></i>
                                            </a>
                                            <form action="{{ route('backend.wishlist.destroy', $wishlist->id) }}" 
                                                  method="POST" 
                                                  class="d-inline"
                                                  onsubmit="return confirm('Are you sure you want to delete this book from the wishlist?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" 
                                                        class="btn btn-outline-danger btn-sm"
                                                        data-toggle="tooltip"
                                                        title="Delete">
                                                    <i class="fa-solid fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Statistics without pagination -->
                <div class="mt-3">
                    <small class="text-muted">
                        <i class="fa-solid fa-chart-bar me-1"></i>
                        @lang("Total") : {{ $wishlists->count() }} @lang("book(s) in wishlist")
                    </small>
                </div>
            @else
                <div class="text-center py-5">
                    <div class="bg-light rounded-circle d-inline-flex p-4 mb-3">
                        <i class="fa-solid fa-book-open-reader fa-3x text-muted"></i>
                    </div>
                    <h4 class="text-muted">@lang("No books in wishlist")</h4>
                    <p class="text-muted mb-4">@lang("Start by adding the first book wanted by your readers.")</p>
                    <a href="{{ route('backend.wishlist.create') }}" class="btn btn-primary btn-lg">
                        <i class="fa-solid fa-plus me-2"></i>
                        @lang("Add Book")
                    </a>
                </div>
            @endif
        </div>
    </div>
@endsection

@push('after-scripts')
    <script>
        // Tooltips activation
        $(function () {
            $('[data-toggle="tooltip"]').tooltip()
        })
    </script>
@endpush