@extends('admin.layouts.app')

@section('title', 'Edit FAQ')

@section('content')
<div class="container py-5">
    <div class="card shadow-lg border-0 rounded-4 mx-auto" style="max-width: 700px; overflow: hidden;">

        <!-- Card Header -->
        <div class="card-header text-white bg-gradient-purple">
            <div class="d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Edit FAQ</h5>
                <a href="{{ route('admin.faqs.index') }}" class="btn btn-light btn-sm">
                    <i class="fa fa-angle-left me-1"></i> Back
                </a>
            </div>
        </div>

        <!-- Card Body -->
        <div class="card-body">
            <form action="{{ route('admin.faqs.update', $faq->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <!-- Question (Title) -->
                <div class="mb-3">
                    <label for="title" class="form-label">Question (Title) <span class="text-danger">*</span></label>
                    <input type="text" name="title" id="title" value="{{ old('title', $faq->title) }}"
                        class="form-control @error('title') is-invalid @enderror" required>
                    @error('title')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Answer (Description) -->
                <div class="mb-3">
                    <label for="description" class="form-label">Answer (Description) <span class="text-danger">*</span></label>
                    <textarea name="description" id="description" rows="5"
                        class="form-control @error('description') is-invalid @enderror">{{ old('description', $faq->description) }}</textarea>
                    @error('description')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Icon / Image -->
                <div class="mb-3">
                    <label for="image" class="form-label">Icon / Image <small class="text-muted">(optional)</small></label>
                    <div class="d-flex align-items-center gap-3">
                        <div id="imagePreviewWrap" class="rounded-circle bg-light border d-flex align-items-center justify-content-center overflow-hidden"
                            style="width:64px;height:64px;flex-shrink:0;">
                            @if($faq->image)
                                <img id="imagePreview" src="{{ asset('storage/'.$faq->image) }}" alt="" class="w-100 h-100" style="object-fit: cover;">
                                <i class="fas fa-image text-muted d-none" id="previewIcon"></i>
                            @else
                                <i class="fas fa-image text-muted" id="previewIcon"></i>
                                <img id="imagePreview" src="" alt="" class="w-100 h-100 d-none" style="object-fit: cover;">
                            @endif
                        </div>
                        <input type="file" name="image" id="image" accept="image/*"
                            class="form-control @error('image') is-invalid @enderror">
                    </div>
                    <small class="text-muted">Leave empty to keep the current image.</small>
                    @error('image')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Status -->
                <div class="mb-4">
                    <label for="status" class="form-label">Status</label>
                    <select name="status" id="status" class="form-select @error('status') is-invalid @enderror">
                        <option value="1" {{ old('status', $faq->status) == 1 ? 'selected' : '' }}>Active</option>
                        <option value="0" {{ old('status', $faq->status) == 0 ? 'selected' : '' }}>Inactive</option>
                    </select>
                    @error('status')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Submit Button -->
                <div class="text-end">
                    <button type="submit" class="btn text-white bg-gradient-purple">
                        <i class="fa fa-save me-1"></i> Update
                    </button>
                </div>

            </form>
        </div>
    </div>
</div>
@endsection

@section('script')
<script>
    document.getElementById('image').addEventListener('change', function (e) {
        const file = e.target.files[0];
        const preview = document.getElementById('imagePreview');
        const icon = document.getElementById('previewIcon');
        if (file) {
            const reader = new FileReader();
            reader.onload = function (ev) {
                preview.src = ev.target.result;
                preview.classList.remove('d-none');
                if (icon) icon.classList.add('d-none');
            };
            reader.readAsDataURL(file);
        }
    });
</script>
@endsection