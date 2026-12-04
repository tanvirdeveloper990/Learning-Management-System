@extends('admin.layouts.app')

@section('title', 'About Section')

@section('content')

<div class="container-fluid settings-page">

    <!-- Page Header -->
    <div class="page-hero mb-4">
        <div class="d-flex align-items-center gap-3">
            <div class="page-hero-icon"><i class="fa fa-circle-info"></i></div>
            <div>
                <h4 class="mb-0 fw-bold text-white">About Section</h4>
                <small class="text-white-50">Manage the "Why Choose Us" section shown on the homepage</small>
            </div>
        </div>
    </div>

    <form action="{{ route('admin.about.update', $about->id ?? 1) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <!-- ── Basic Info ─────────────────────────────── -->
        <div class="section-card mb-4">
            <div class="section-head">
                <span class="section-badge badge-indigo"><i class="fa fa-info-circle"></i></span>
                <div>
                    <h6 class="mb-0 fw-bold">Basic Info</h6>
                    <small class="text-muted">Badge text, title lines and description</small>
                </div>
            </div>
            <div class="section-body">
                <div class="row g-3">
                    <div class="col-md-12">
                        <label class="form-label">Badge Text</label>
                        <input type="text" name="badge_text" class="form-control custom-field"
                            placeholder="e.g. কেন আমাদের বেছে নেবে"
                            value="{{ old('badge_text', $about->badge_text ?? '') }}">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Title Line 1</label>
                        <input type="text" name="title_1" class="form-control custom-field"
                            placeholder="e.g. তোমার সাফল্যের পথে"
                            value="{{ old('title_1', $about->title_1 ?? '') }}">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Title Line 2</label>
                        <input type="text" name="title_2" class="form-control custom-field"
                            placeholder="e.g. বিশ্বস্ত সঙ্গী"
                            value="{{ old('title_2', $about->title_2 ?? '') }}">
                    </div>

                    <div class="col-md-12">
                        <label class="form-label">Description</label>
                        <textarea name="description" rows="4" class="form-control custom-field"
                            placeholder="Write a short description...">{{ old('description', $about->description ?? '') }}</textarea>
                    </div>
                </div>
            </div>
        </div>

        <!-- ── Main Image ─────────────────────────────── -->
        <div class="section-card mb-4">
            <div class="section-head">
                <span class="section-badge badge-pink"><i class="fa fa-image"></i></span>
                <div>
                    <h6 class="mb-0 fw-bold">Main Image</h6>
                    <small class="text-muted">The large photo shown on the left side</small>
                </div>
            </div>
            <div class="section-body">
                <div class="d-flex align-items-center gap-3 flex-wrap">
                    <div class="image-preview-box">
                        @if (!empty($about->image))
                            <img src="{{ asset('storage/' . $about->image) }}" alt="Main Image">
                        @else
                            <i class="fa fa-image text-muted"></i>
                        @endif
                    </div>
                    <div class="flex-grow-1" style="min-width:220px;">
                        <input type="file" name="image" class="form-control custom-field" accept="image/*">
                        <small class="text-muted d-block mt-1">JPEG, JPG, PNG — recommended portrait image</small>
                    </div>
                </div>
            </div>
        </div>

        <!-- ── Badge ─────────────────────────────── -->
        <div class="section-card mb-4">
            <div class="section-head">
                <span class="section-badge badge-orange"><i class="fa fa-award"></i></span>
                <div>
                    <h6 class="mb-0 fw-bold">Floating Badge</h6>
                    <small class="text-muted">The small stat card floating over the main image (e.g. "৫০,০০০+ সন্তুষ্ট শিক্ষার্থী")</small>
                </div>
            </div>
            <div class="section-body">
                <div class="row g-3 align-items-start">
                    <div class="col-md-3">
                        <label class="form-label">Badge Image</label>
                        <div class="image-preview-box small-preview mb-2">
                            @if (!empty($about->badge_image))
                                <img src="{{ asset('storage/' . $about->badge_image) }}" alt="Badge Image">
                            @else
                                <i class="fa fa-image text-muted"></i>
                            @endif
                        </div>
                        <input type="file" name="badge_image" class="form-control custom-field" accept="image/*">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Badge Title</label>
                        <input type="text" name="badge_title" class="form-control custom-field"
                            placeholder="e.g. ৫০,০০০+"
                            value="{{ old('badge_title', $about->badge_title ?? '') }}">
                    </div>
                    <div class="col-md-5">
                        <label class="form-label">Badge Subtitle</label>
                        <input type="text" name="badge_subtitle" class="form-control custom-field"
                            placeholder="e.g. সন্তুষ্ট শিক্ষার্থী"
                            value="{{ old('badge_subtitle', $about->badge_subtitle ?? '') }}">
                    </div>
                </div>
            </div>
        </div>

        <!-- ── Cards ─────────────────────────────── -->
        <div class="section-card mb-4">
            <div class="section-head">
                <span class="section-badge badge-teal"><i class="fa fa-th-large"></i></span>
                <div>
                    <h6 class="mb-0 fw-bold">Feature Cards</h6>
                    <small class="text-muted">Four feature highlights shown next to the description (e.g. Live Class, Expert Teachers)</small>
                </div>
            </div>
            <div class="section-body">
                <div class="row g-3">
                    @for ($i = 1; $i <= 4; $i++)
                        <div class="col-md-6">
                            <div class="feature-card-box">
                                <div class="feature-card-number">Card {{ $i }}</div>

                                <div class="d-flex gap-3">
                                    <div class="image-preview-box small-preview" style="width:80px;height:80px;flex-shrink:0;">
                                        @if (!empty($about->{"card{$i}_image"}))
                                            <img src="{{ asset('storage/' . $about->{"card{$i}_image"}) }}" alt="Card {{ $i }}">
                                        @else
                                            <i class="fa fa-image text-muted"></i>
                                        @endif
                                    </div>
                                    <div class="flex-grow-1">
                                        <div class="mb-2">
                                            <label class="form-label">Icon / Image</label>
                                            <input type="file" name="card{{ $i }}_image" class="form-control custom-field" accept="image/*">
                                        </div>
                                    </div>
                                </div>

                                <div class="mb-3 mt-2">
                                    <label class="form-label">Title</label>
                                    <input type="text" name="card{{ $i }}_title" class="form-control custom-field"
                                        value="{{ old("card{$i}_title", $about->{"card{$i}_title"} ?? '') }}">
                                </div>
                                <div class="mb-0">
                                    <label class="form-label">Subtitle</label>
                                    <input type="text" name="card{{ $i }}_subtitle" class="form-control custom-field"
                                        value="{{ old("card{$i}_subtitle", $about->{"card{$i}_subtitle"} ?? '') }}">
                                </div>
                            </div>
                        </div>
                    @endfor
                </div>
            </div>
        </div>

        <!-- ── Submit ─────────────────────────────── -->
        <div class="d-flex justify-content-end mb-5">
            <button type="submit" class="btn btn-gradient-submit rounded-pill px-4">
                <i class="fa fa-save me-1"></i> Update Section
            </button>
        </div>

    </form>

</div>

@endsection

@section('style')
<style>
    .settings-page { padding-bottom: 10px; }

    .page-hero {
        background: linear-gradient(120deg, #7b3fe4 0%, #a855f7 55%, #ec4899 100%);
        border-radius: 18px;
        padding: 22px 26px;
        box-shadow: 0 10px 25px rgba(123,63,228,0.25);
    }
    .page-hero-icon {
        width: 48px; height: 48px; border-radius: 14px;
        background: rgba(255,255,255,0.18);
        display: flex; align-items: center; justify-content: center;
        color: #fff; font-size: 20px;
    }

    .section-card {
        background: #fff;
        border-radius: 16px;
        box-shadow: 0 4px 18px rgba(17,24,39,0.06);
        overflow: hidden;
        border: 1px solid #f0f0f5;
    }
    .section-head {
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 18px 22px;
        border-bottom: 1px solid #f2f2f8;
        background: linear-gradient(90deg, #fbfaff, #ffffff);
    }
    .section-body { padding: 22px; }
    .section-badge {
        width: 42px; height: 42px; border-radius: 12px;
        display: flex; align-items: center; justify-content: center;
        color: #fff; font-size: 17px; flex-shrink: 0;
        box-shadow: 0 6px 14px rgba(0,0,0,0.12);
    }
    .badge-indigo { background: linear-gradient(135deg, #6366f1, #4338ca); }
    .badge-pink   { background: linear-gradient(135deg, #ec4899, #be185d); }
    .badge-orange { background: linear-gradient(135deg, #fb923c, #ea580c); }
    .badge-teal   { background: linear-gradient(135deg, #2dd4bf, #0f766e); }

    .form-label {
        font-weight: 600;
        font-size: 13.5px;
        color: #374151;
        margin-bottom: 6px;
    }
    .custom-field {
        border: 1.5px solid #e5e7eb;
        border-radius: 10px;
        padding: 10px 14px;
        font-size: 14.5px;
        background: #fafafc;
        transition: all .15s ease-in-out;
    }
    .custom-field:focus {
        border-color: #a855f7;
        box-shadow: 0 0 0 3px rgba(168,85,247,0.15);
        background: #fff;
    }

    .btn-gradient-submit {
        background: linear-gradient(135deg, #7b3fe4, #ec4899);
        color: #fff;
        border: none;
        font-weight: 600;
        box-shadow: 0 6px 16px rgba(123,63,228,0.3);
        transition: all .15s ease-in-out;
    }
    .btn-gradient-submit:hover {
        transform: translateY(-1px);
        box-shadow: 0 8px 20px rgba(123,63,228,0.4);
        color: #fff;
    }

    .image-preview-box {
        width: 110px;
        height: 110px;
        border-radius: 14px;
        border: 1.5px dashed #e0d9f7;
        background: linear-gradient(135deg, #f8f5ff, #fdf2f8);
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        flex-shrink: 0;
        font-size: 24px;
    }
    .image-preview-box img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    .image-preview-box.small-preview {
        border-radius: 10px;
    }

    .feature-card-box {
        border: 1.5px solid #f0f0f5;
        border-radius: 14px;
        padding: 16px;
        background: #fcfcfe;
        height: 100%;
        position: relative;
    }
    .feature-card-number {
        display: inline-block;
        background: linear-gradient(135deg, #7b3fe4, #ec4899);
        color: #fff;
        font-size: 11px;
        font-weight: 700;
        padding: 3px 10px;
        border-radius: 20px;
        margin-bottom: 12px;
    }
</style>
@endsection