@extends("backend.layouts.app")

@section("title")
    @lang("Edit Book") - {{ $book->title }}
@endsection

@section("breadcrumbs")
    <x-backend.breadcrumbs />
@endsection

@section("content")
    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-header bg-warning text-dark d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">
                        <i class="fas fa-edit me-2"></i>@lang("Edit Book")
                    </h4>
                    <a href="{{ route('backend.books.index') }}" class="btn btn-light btn-sm">
                        <i class="fas fa-arrow-left me-1"></i> Back to List
                    </a>
                </div>
                <div class="card-body">
                    <form action="{{ route('backend.books.update', $book) }}" method="POST" enctype="multipart/form-data" id="bookForm">
                        @csrf
                        @method('PUT')

                        <div class="row">
                            <!-- LEFT COLUMN -->
                            <div class="col-md-6">
                                <div class="card mb-4 border">
                                    <div class="card-header bg-light">
                                        <h6 class="mb-0"><i class="fas fa-info-circle me-2"></i>Book Details</h6>
                                    </div>
                                    <div class="card-body">
                                        <!-- Title -->
                                        <div class="mb-3">
                                            <label class="form-label fw-semibold">Title <span class="text-danger">*</span></label>
                                            <input type="text" name="title" class="form-control @error('title') is-invalid @enderror"
                                                value="{{ old('title', $book->title) }}" required>
                                            @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                        </div>

                                        <!-- Author -->
                                        <div class="mb-3">
                                            <label class="form-label fw-semibold">Author <span class="text-danger">*</span></label>
                                            <input type="text" name="author" class="form-control @error('author') is-invalid @enderror"
                                                value="{{ old('author', $book->author) }}" required>
                                            @error('author') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                        </div>

                                        <!-- Category -->
                                        <div class="mb-3">
                                            <label class="form-label fw-semibold">Category</label>
                                            <select name="category_id" class="form-select @error('category_id') is-invalid @enderror">
                                                <option value="">-- No Category --</option>
                                                @foreach($categories as $category)
                                                    <option value="{{ $category->id }}"
                                                        {{ old('category_id', $book->category_id) == $category->id ? 'selected' : '' }}>
                                                        {{ $category->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            @error('category_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                        </div>

                                        <!-- Quantity -->
                                        <div class="mb-3">
                                            <label class="form-label fw-semibold">Quantity <span class="text-danger">*</span></label>
                                            <input type="number" name="quantity" min="0" class="form-control @error('quantity') is-invalid @enderror"
                                                value="{{ old('quantity', $book->quantity) }}" required>
                                            @error('quantity') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                        </div>

                                        <!-- Availability -->
                                        <div class="form-check form-switch mb-3">
                                            <input class="form-check-input" type="checkbox" name="available" id="available" value="1"
                                                {{ old('available', $book->available) ? 'checked' : '' }}>
                                            <label class="form-check-label fw-semibold" for="available">Available for Borrowing</label>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- RIGHT COLUMN -->
                            <div class="col-md-6">
                                <div class="card mb-4 border">
                                    <div class="card-header bg-light">
                                        <h6 class="mb-0"><i class="fas fa-file me-2"></i>Media Files</h6>
                                    </div>
                                    <div class="card-body">
                                        <!-- Cover -->
                                        <div class="mb-3">
                                            <label class="form-label fw-semibold">Cover Image</label>
                                            <input type="file" name="cover_image" accept="image/*"
                                                class="form-control @error('cover_image') is-invalid @enderror">
                                            @error('cover_image') <div class="invalid-feedback">{{ $message }}</div> @enderror

                                            @if($book->cover_image)
                                                <div class="mt-2">
                                                    <img src="{{ Storage::url($book->cover_image) }}" class="img-thumbnail" style="max-width: 150px;">
                                                    <div class="form-check mt-2">
                                                        <input class="form-check-input" type="checkbox" name="remove_cover" id="remove_cover" value="1">
                                                        <label for="remove_cover" class="form-check-label text-danger small">
                                                            Remove current cover image
                                                        </label>
                                                    </div>
                                                </div>
                                            @endif
                                        </div>

                                        <!-- PDF -->
                                        <div class="mb-3">
                                            <label class="form-label fw-semibold">PDF File</label>
                                            <input type="file" name="pdf_file" accept=".pdf"
                                                class="form-control @error('pdf_file') is-invalid @enderror">
                                            @error('pdf_file') <div class="invalid-feedback">{{ $message }}</div> @enderror

                                            @if($book->pdf_file)
                                                <div class="mt-2">
                                                    <a href="{{ Storage::url($book->pdf_file) }}" target="_blank" class="btn btn-outline-primary btn-sm">
                                                        <i class="fas fa-file-pdf me-1"></i> View Current PDF
                                                    </a>
                                                    <div class="form-check mt-2">
                                                        <input class="form-check-input" type="checkbox" name="remove_pdf" id="remove_pdf" value="1">
                                                        <label for="remove_pdf" class="form-check-label text-danger small">
                                                            Remove current PDF
                                                        </label>
                                                    </div>
                                                </div>
                                            @endif
                                        </div>

                                        <!-- Video URL -->
                                        <div class="mb-3">
                                            <label class="form-label fw-semibold">Video URL</label>
                                            <input type="url" name="video_url" class="form-control @error('video_url') is-invalid @enderror"
                                                value="{{ old('video_url', $book->video_url) }}">
                                            @error('video_url') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- DESCRIPTION -->
                        <div class="card mb-4 border">
                            <div class="card-header bg-light">
                                <h6 class="mb-0"><i class="fas fa-align-left me-2"></i>Content</h6>
                            </div>
                            <div class="card-body">
                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Description</label>
                                    <textarea name="description" rows="4" class="form-control @error('description') is-invalid @enderror">{{ old('description', $book->description) }}</textarea>
                                    @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Moral / Lesson</label>
                                    <textarea name="moral" rows="3" class="form-control @error('moral') is-invalid @enderror">{{ old('moral', $book->moral) }}</textarea>
                                    @error('moral') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                            </div>
                        </div>

                        <!-- ACTION BUTTONS -->
                        <div class="d-flex justify-content-between">
                            <a href="{{ route('backend.books.show', $book) }}" class="btn btn-outline-secondary">
                                <i class="fas fa-times me-2"></i>Cancel
                            </a>
                            <div>
                                <button type="reset" class="btn btn-warning me-2">
                                    <i class="fas fa-undo me-2"></i>Reset
                                </button>
                                <button type="submit" class="btn btn-primary" id="submitBtn">
                                    <i class="fas fa-save me-2"></i>Update Book
                                </button>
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
    const cover = document.getElementById('cover_image');
    const pdf = document.getElementById('pdf_file');

    cover.addEventListener('change', e => {
        if (e.target.files[0] && e.target.files[0].size > 2 * 1024 * 1024) {
            alert('Image must be smaller than 2MB');
            e.target.value = '';
        }
    });

    pdf.addEventListener('change', e => {
        if (e.target.files[0] && e.target.files[0].size > 10 * 1024 * 1024) {
            alert('PDF must be smaller than 10MB');
            e.target.value = '';
        }
    });

    const submitBtn = document.getElementById('submitBtn');
    const form = document.getElementById('bookForm');

    form.addEventListener('submit', function() {
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Updating...';
    });
});
</script>
@endpush
