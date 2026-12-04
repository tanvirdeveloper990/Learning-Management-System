@extends('admin.layouts.app')
@section('title','Edit Ebook Product')

@section('content')

<div class="container-fluid py-4">
    <div class="card shadow-lg rounded-3">
        <!-- Header -->
        <div class="card-header text-white bg-gradient-purple">
            <div class="d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="fa fa-book me-2"></i>Edit Ebook Product</h5>
                <a href="{{ route('admin.ebook-products.index') }}" class="btn btn-light btn-sm">
                    <i class="fa fa-angle-left me-1"></i> Back
                </a>
            </div>
        </div>

        <!-- Body -->
        <div class="card-body p-4">
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('admin.ebook-products.update',$product->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="row g-4">

                    <!-- LEFT COLUMN -->
                    <div class="col-lg-8">

                        {{-- Basic Info --}}
                        <div class="card mb-4 border-0 shadow-sm">
                            <div class="card-header bg-light">
                                <h6 class="mb-0 fw-semibold text-secondary"><i class="fa fa-info-circle me-2 text-muted"></i>Basic Information</h6>
                            </div>
                            <div class="card-body">
                                <div class="mb-3">
                                    <label class="form-label">Product Name <span class="text-danger">*</span></label>
                                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $product->name) }}" required>
                                    @error('name')
                                      <span class="text-danger small">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="row">
                                    <div class="col-md-12 mb-3">
                                        <label class="form-label">Stock</label>
                                        <input type="number" name="stock" class="form-control" value="{{ old('stock', $product->stock) }}">
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- ✅ Pricing Type --}}
                        <div class="card mb-4 border-0 shadow-sm">
                            <div class="card-header bg-light">
                                <h6 class="mb-0 fw-semibold text-secondary"><i class="fa fa-tag me-2 text-muted"></i>Pricing</h6>
                            </div>
                            <div class="card-body">
                                <div class="mb-3">
                                    <label class="form-label d-block">Pricing Type <span class="text-danger">*</span></label>
                                    <div class="btn-group w-100" role="group">
                                        <input type="radio" class="btn-check" name="pricing_type" id="pricing_free" value="free" autocomplete="off" {{ old('pricing_type', $product->pricing_type) == 'free' ? 'checked' : '' }}>
                                        <label class="btn btn-outline-success" for="pricing_free"><i class="fa fa-gift me-1"></i> Free</label>

                                        <input type="radio" class="btn-check" name="pricing_type" id="pricing_paid" value="paid" autocomplete="off" {{ old('pricing_type', $product->pricing_type) == 'paid' ? 'checked' : '' }}>
                                        <label class="btn btn-outline-primary" for="pricing_paid"><i class="fa fa-dollar-sign me-1"></i> Paid</label>
                                    </div>
                                    @error('pricing_type')
                                      <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div id="price-fields-wrap" class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Regular Price ({{currency()}})</label>
                                        <input type="number" name="regular_price" step="0.01" class="form-control @error('regular_price') is-invalid @enderror" value="{{ old('regular_price', $product->regular_price) }}">
                                        @error('regular_price')
                                          <span class="text-danger small">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Sale Price ({{currency()}})</label>
                                        <input type="number" name="sale_price" step="0.01" class="form-control @error('sale_price') is-invalid @enderror" value="{{ old('sale_price', $product->sale_price) }}">
                                        @error('sale_price')
                                          <span class="text-danger small">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- ✅ Ebook Files — এখন যেকোনো ধরণের ফাইল (document/image/audio/video) আপলোড করা যাবে --}}
                        <div class="card mb-4 border-0 shadow-sm">
                            <div class="card-header bg-light">
                                <h6 class="mb-0 fw-semibold text-secondary"><i class="fa fa-file-arrow-up me-2 text-muted"></i>Ebook Files</h6>
                            </div>
                            <div class="card-body">

                                {{-- Full Ebook File (renamed, purchase-gated) --}}
                                <div class="mb-4 pb-4 border-bottom">
                                    <label class="form-label fw-semibold">
                                        <i class="fa fa-lock text-danger me-1"></i> Full Ebook File
                                        <span class="badge bg-danger-subtle text-danger ms-1" style="font-size:10px;">Delivered after purchase</span>
                                    </label>
                                    <small class="text-muted d-block mb-2">The complete content — customers can only access it after a successful order. Document, image, audio, or video — any file type is accepted.</small>

                                    @if($product->ebook_file)
                                    <div class="alert alert-light border d-flex align-items-center justify-content-between mb-3">
                                        <span><i class="fa fa-file me-2 text-danger"></i>{{ basename($product->ebook_file) }}</span>
                                        <a href="{{ Storage::url($product->ebook_file) }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                            <i class="fa fa-eye me-1"></i> View
                                        </a>
                                    </div>
                                    @endif

                                    <label class="form-label">Upload New File <small class="text-muted">(leave empty to keep current file)</small></label>
                                    <input type="file" name="ebook_file" class="form-control @error('ebook_file') is-invalid @enderror"
                                        accept=".pdf,.epub,.zip,.doc,.docx,.jpg,.jpeg,.png,.webp,.gif,.mp3,.wav,.m4a,.mp4,.mov,.avi,.mkv">
                                    <small class="text-muted">Document, image, audio or video — max 200MB</small>
                                    @error('ebook_file')
                                      <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- Preview / Sample File (public, visible before purchase) --}}
                                <div>
                                    <label class="form-label fw-semibold">
                                        <i class="fa fa-eye text-success me-1"></i> Preview Sample File
                                        <span class="badge bg-success-subtle text-success ms-1" style="font-size:10px;">Visible before purchase</span>
                                    </label>
                                    <small class="text-muted d-block mb-2">A short sample customers can check before buying. Document, image, audio, or video — any file type is accepted.</small>

                                    @if($product->ebook_preview_file)
                                    <div class="alert alert-light border d-flex align-items-center justify-content-between mb-3">
                                        <span><i class="fa fa-file me-2 text-success"></i>{{ basename($product->ebook_preview_file) }}</span>
                                        <a href="{{ Storage::url($product->ebook_preview_file) }}" target="_blank" class="btn btn-sm btn-outline-success">
                                            <i class="fa fa-eye me-1"></i> View
                                        </a>
                                    </div>
                                    @endif

                                    <label class="form-label">Upload New File <small class="text-muted">(leave empty to keep current file)</small></label>
                                    <input type="file" name="ebook_preview_file" class="form-control @error('ebook_preview_file') is-invalid @enderror"
                                        accept=".pdf,.epub,.zip,.doc,.docx,.jpg,.jpeg,.png,.webp,.gif,.mp3,.wav,.m4a,.mp4,.mov,.avi,.mkv">
                                    <small class="text-muted">Document, image, audio or video — max 100MB</small>
                                    @error('ebook_preview_file')
                                      <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>

                            </div>
                        </div>

                    </div>

                    <!-- RIGHT COLUMN -->
                    <div class="col-lg-4">

                        {{-- Category & Brand --}}
                        <div class="card mb-4 border-0 shadow-sm">
                            <div class="card-header bg-light">
                                <h6 class="mb-0 fw-semibold text-secondary"><i class="fa fa-tags me-2 text-muted"></i>Category & Brand</h6>
                            </div>
                            <div class="card-body">
                                <div class="mb-3">
                                    <label class="form-label">Category <span class="text-danger">*</span></label>
                                    <select name="category_id" id="category_id" class="form-select @error('category_id') is-invalid @enderror" required>
                                        <option value="">Select Category</option>
                                        @foreach($categories as $category)
                                        <option value="{{ $category->id }}" {{ $product->category_id==$category->id?'selected':'' }}>
                                            {{ $category->name }}
                                        </option>
                                        @endforeach
                                    </select>
                                    @error('category_id')
                                      <span class="text-danger small">{{ $message }}</span>
                                    @enderror
                                </div>
                                <div class="mb-0">
                                    <label class="form-label">Brand / Publisher</label>
                                    <select name="brand_id" class="form-select">
                                        <option value="">Select Brand</option>
                                        @foreach($brands as $brand)
                                        <option value="{{ $brand->id }}" {{ $product->brand_id==$brand->id?'selected':'' }}>
                                            {{ $brand->name }}
                                        </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>

                        {{-- Flags --}}
                        <div class="card mb-4 border-0 shadow-sm">
                            <div class="card-header bg-light">
                                <h6 class="mb-0 fw-semibold text-secondary"><i class="fa fa-flag me-2 text-muted"></i>Flags</h6>
                            </div>
                            <div class="card-body">
                                <div class="form-check form-switch mb-0">
                                    <input type="checkbox" name="is_new" value="1" class="form-check-input" id="is_new" {{ $product->is_new?'checked':'' }}>
                                    <label class="form-check-label" for="is_new">জনপ্রিয় বই</label>
                                </div>
                            </div>
                        </div>

                        {{-- Featured Images --}}
                        <div class="card mb-4 border-0 shadow-sm">
                            <div class="card-header bg-light">
                                <h6 class="mb-0 fw-semibold text-secondary"><i class="fa fa-image me-2 text-muted"></i>Cover Images</h6>
                            </div>
                            <div class="card-body">
                                <div class="mb-3">
                                    <label class="form-label">Cover Image One <small class="text-muted">(280px × 320px)</small></label>
                                    <input type="file" name="featured_image_1" class="form-control">
                                    @if($product->featured_image_1)
                                    <img src="{{ Storage::url($product->featured_image_1) }}" class="img-thumbnail mt-2" width="100">
                                    @endif
                                </div>
                                <div class="mb-0">
                                    <label class="form-label">Cover Image Two <small class="text-muted">(280px × 320px)</small></label>
                                    <input type="file" name="featured_image_2" class="form-control">
                                    @if($product->featured_image_2)
                                    <img src="{{ Storage::url($product->featured_image_2) }}" class="img-thumbnail mt-2" width="100">
                                    @endif
                                </div>
                            </div>
                        </div>

                        {{-- Status --}}
                        <div class="card mb-4 border-0 shadow-sm">
                            <div class="card-header bg-light">
                                <h6 class="mb-0 fw-semibold text-secondary"><i class="fa fa-toggle-on me-2 text-muted"></i>Status</h6>
                            </div>
                            <div class="card-body">
                                <select name="status" class="form-select">
                                    <option value="1" {{ $product->status==1?'selected':'' }}>Active</option>
                                    <option value="0" {{ $product->status==0?'selected':'' }}>Inactive</option>
                                </select>
                            </div>
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn text-white bg-gradient-purple py-2">
                                <i class="fa fa-save me-1"></i> Update Ebook Product
                            </button>
                        </div>
                    </div>
                </div>

            </form>
        </div>
    </div>
</div>
@endsection