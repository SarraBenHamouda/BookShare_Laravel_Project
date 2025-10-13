@extends("backend.layouts.app")

@section("title", "Category Details")

@section("breadcrumbs")
    <x-backend.breadcrumbs />
@endsection

@section("content")
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card shadow-sm">
            <div class="card-header bg-info text-white">
                <h4><i class="fas fa-eye me-2"></i> Category Details</h4>
            </div>
            <div class="card-body">
                <div class="text-center mb-3">
                    @if($category->image)
                        <img src="{{ Storage::url($category->image) }}" style="max-height: 120px;border-radius:8px;">
                    @endif
                </div>
                <table class="table table-bordered">
                    <tr><th>Name</th><td>{{ $category->name }}</td></tr>
                    <tr><th>Slug</th><td>{{ $category->slug }}</td></tr>
                    <tr><th>Description</th><td>{{ $category->description ?? '-' }}</td></tr>
                    <tr><th>Group</th><td>{{ $category->group_name ?? '-' }}</td></tr>
                    <tr><th>Status</th><td><span class="badge bg-{{ $category->status ? 'success' : 'danger' }}">{{ $category->status ? 'Active' : 'Inactive' }}</span></td></tr>
                    <tr><th>Order</th><td>{{ $category->order }}</td></tr>
                </table>
                <div class="text-end">
                    <a href="{{ route('backend.categories.edit', $category) }}" class="btn btn-warning"><i class="fas fa-edit"></i> Edit</a>
                    <a href="{{ route('backend.categories.index') }}" class="btn btn-secondary">Back</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
