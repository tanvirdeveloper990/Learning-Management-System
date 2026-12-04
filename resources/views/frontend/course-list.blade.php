@extends('layouts.app')

@section('title', $pageTitle)

@section('content')

<section class="course-list-section py-5" style="background:#f8f9fc;">
    <div class="container">

        <!-- Page Header -->
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-4">
            <div>
                <span class="badge {{ $filterType === 'class' ? 'bg-primary' : 'bg-warning text-dark' }} mb-2">
                    {{ $filterType === 'class' ? 'ক্লাস' : 'প্রস্তুতি' }}
                </span>
                <h2 class="fw-bold mb-1">{{ $pageTitle }} — কোর্সসমূহ</h2>
                <p class="text-muted mb-0">মোট {{ $courses->count() }} টি কোর্স পাওয়া গেছে</p>
            </div>
            <a href="{{ route('index') }}" class="btn btn-outline-secondary rounded-pill px-3">
                <i class="bi bi-arrow-left"></i> হোমে ফিরে যান
            </a>
        </div>

        @if ($courses->isEmpty())
            <div class="text-center py-5">
                <i class="bi bi-journal-x" style="font-size:48px; color:#c7c7d6;"></i>
                <p class="text-muted mt-3 mb-0">এই বিভাগে এখনো কোনো কোর্স যোগ করা হয়নি।</p>
            </div>
        @else
            <div class="row g-4">
                @foreach ($courses as $course)
                    <div class="col-lg-4 col-md-6">
                        <div class="course-list-card h-100">

                            <div class="course-list-card-img">
                                <img src="{{ $course->featured_image_1 ? Storage::url($course->featured_image_1) : 'https://images.unsplash.com/photo-1522202176988-66273c2fd55f?w=500&h=300&fit=crop&auto=format&q=80' }}"
                                    alt="{{ $course->name }}">

                                @if ($course->sale_price)
                                    <span class="course-list-badge-sale">ছাড়ে</span>
                                @endif
                            </div>

                            <div class="course-list-card-body">

                                @if ($course->years->count())
                                    <div class="d-flex flex-wrap gap-1 mb-2">
                                        @foreach ($course->years as $year)
                                            <span class="badge bg-light text-dark border">{{ $year->name }}</span>
                                        @endforeach
                                    </div>
                                @endif

                                <h5 class="course-list-card-title">{{ $course->name }}</h5>

                                <p class="course-list-card-desc">
                                    {{ Str::limit(strip_tags($course->short_description), 90) }}
                                </p>

                                @if ($course->instructor)
                                    <p class="course-list-card-instructor">
                                        <i class="bi bi-person-video3"></i>
                                        {{ $course->instructor->first_name }} {{ $course->instructor->last_name }}
                                    </p>
                                @endif

                                <div class="d-flex justify-content-between align-items-center mt-3 pt-3 border-top">
                                    <div class="course-list-price">
                                        @if ($course->sale_price)
                                            <span class="text-decoration-line-through text-muted small d-block">
                                                ৳{{ number_format($course->regular_price) }}
                                            </span>
                                            <span class="fw-bold text-success fs-5">
                                                ৳{{ number_format($course->sale_price) }}
                                            </span>
                                        @else
                                            <span class="fw-bold fs-5">
                                                ৳{{ number_format($course->regular_price) }}
                                            </span>
                                        @endif
                                    </div>
                                    <a href="{{ route('product.single', $course->slug) }}" class="btn btn-primary rounded-pill px-3">
                                        বিস্তারিত <i class="bi bi-arrow-right"></i>
                                    </a>
                                </div>

                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif

    </div>
</section>

@endsection

@section('style')
<style>
    .course-list-card {
        background: #fff;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 4px 16px rgba(17,24,39,0.06);
        border: 1px solid #f0f0f5;
        transition: transform .15s ease-in-out, box-shadow .15s ease-in-out;
    }
    .course-list-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 10px 26px rgba(17,24,39,0.1);
    }
    .course-list-card-img {
        position: relative;
        height: 180px;
        overflow: hidden;
    }
    .course-list-card-img img {
        width: 100%; height: 100%; object-fit: cover;
    }
    .course-list-badge-sale {
        position: absolute; top: 10px; right: 10px;
        background: #dc3545; color: #fff; font-size: 11px; font-weight: 700;
        padding: 4px 10px; border-radius: 20px;
    }
    .course-list-card-body { padding: 18px; }
    .course-list-card-title {
        font-weight: 700; margin-bottom: 8px; color: #111827;
        display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;
    }
    .course-list-card-desc {
        font-size: 13.5px; color: #6b7280; margin-bottom: 10px;
        display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;
    }
    .course-list-card-instructor {
        font-size: 13px; color: #7b3fe4; font-weight: 600; margin-bottom: 0;
    }
</style>
@endsection