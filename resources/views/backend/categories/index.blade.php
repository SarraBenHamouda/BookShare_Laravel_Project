@extends('backend.layouts.app')

@section('title', 'Categories')

@section('content')
<div class="container">
    <div class="row mb-4 align-items-center">
        <div class="col-md-6">
            <h3>Book Categories</h3>
        </div>
        <div class="col-md-6 text-end">
            <a href="{{ route('backend.categories.create') }}" class="btn btn-success">
                <i class="fas fa-plus me-1"></i> Add New Category
            </a>
        </div>
    </div>

    <div class="row">
        @forelse($categories as $category)
            <div class="col-md-3 col-sm-6 mb-4">
                <div class="card text-center shadow-sm border-0 slipper-box h-100">
                    <div class="card-body d-flex flex-column justify-content-center align-items-center">
                        <div class="rounded-circle bg-success text-white d-flex justify-content-center align-items-center mb-3"
                             style="width:70px; height:70px; font-size:24px;">
                            <i class="fas fa-book"></i>
                        </div>
                        <h5 class="card-title">{{ $category->name }}</h5>
                        <p class="text-muted small mb-2">
                            {{ $category->books()->count() }} books
                        </p>
                        <div class="d-flex gap-2">
                            <a href="{{ route('backend.books.index', ['category' => $category->id]) }}" class="btn btn-outline-success btn-sm">
                                View Books
                            </a>
                            <a href="{{ route('backend.categories.show', $category) }}" class="btn btn-info btn-sm">
                                Details
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center py-5">
                <i class="fas fa-folder-open fa-3x mb-3 text-muted"></i>
                <h5>No categories found</h5>
                <p>Click the button above to create a new category.</p>
            </div>
        @endforelse
    </div>
</div>

<style>
.slipper-box {
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}
.slipper-box:hover {
    transform: translateY(-5px);
    box-shadow: 0 6px 12px rgba(0,0,0,0.1);
}
</style>
@endsection
