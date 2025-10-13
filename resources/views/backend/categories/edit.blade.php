@extends("backend.layouts.app")

@section("title", "Edit Category")

@section("breadcrumbs")
    <x-backend.breadcrumbs />
@endsection

@section("content")
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card shadow-sm">
            <div class="card-header bg-warning text-dark">
                <h4><i class="fas fa-edit me-2"></i> Edit Category</h4>
            </div>
            <div class="card-body">
                <form action="{{ route('backend.categories.update', $category) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label">Name *</label>
                        <input type="text" name="name" value="{{ old('name', $category->name) }}" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control">{{ old('description', $category->description) }}</textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Group Name</label>
                        <input type="text" name="group_name" value="{{ old('group_name', $category->group_name) }}" class="form-control">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Current Image</label><br>
                        @if($category->image)
                            <img src="{{ Storage::url($category->image) }}" style="max-width: 120px; border-radius:8px;">
                        @else
                            <span class="text-muted">No image</span>
                        @endif
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Change Image</label>
                        <input type="file" name="image" class="form-control">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Order</label>
                        <input type="number" name="order" value="{{ old('order', $category->order) }}" class="form-control">
                    </div>

                    <div class="form-check form-switch mb-3">
                        <input type="checkbox" name="status" value="1" {{ $category->status ? 'checked' : '' }} class="form-check-input">
                        <label class="form-check-label">Active</label>
                    </div>

                    <div class="text-end">
                        <button class="btn btn-warning"><i class="fas fa-save me-1"></i> Update</button>
                        <a href="{{ route('backend.categories.index') }}" class="btn btn-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
