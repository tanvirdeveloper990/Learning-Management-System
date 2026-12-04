@extends('layouts.app')

@section('title', $course->name)


@section('style')
<style>
    /* ===== Stats Row Fix (equal height, handles longer dynamic text) ===== */
    .stats-row {
        display: grid !important;
        grid-template-columns: repeat(4, 1fr);
        gap: 10px;
    }
    .stat-item {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        text-align: center;
        padding: 14px 6px;
        min-height: 108px;
    }
    .stat-item .num {
        font-size: 15px;
        line-height: 1.25;
        margin: 4px 0 2px;
        word-break: break-word;
    }
    .stat-item .lbl {
        font-size: 12px;
    }
    @media (max-width: 480px) {
        .stats-row { grid-template-columns: repeat(2, 1fr); }
    }

    /* ===== Description Collapse / Expand ===== */
    .course-details-content.desc-collapsed {
        max-height: 130px;
        overflow: hidden;
        position: relative;
        transition: max-height .3s ease;
    }
    .course-details-content.desc-collapsed::after {
        content: '';
        position: absolute;
        left: 0; right: 0; bottom: 0;
        height: 40px;
        background: linear-gradient(to bottom, rgba(255,255,255,0), #fff);
    }
    .course-details-content.desc-expanded {
        max-height: none;
        overflow: visible;
    }
    .course-details-content img, .course-overview-content img { max-width: 100%; height: auto; }
    .course-details-content, .course-overview-content {
        font-size: 14px; color: #4b5563; line-height: 1.8;
    }

    /* ===== Lesson & Module Accordion (redesigned) ===== */
    .lesson-accordion-item {
        border: 1px solid #eef0f5;
        border-radius: 12px;
        margin-bottom: 12px;
        overflow: hidden;
        background: #fff;
        box-shadow: 0 2px 8px rgba(17,24,39,0.04);
    }
    .lesson-accordion-header {
        width: 100%;
        display: flex;
        justify-content: space-between;
        align-items: center;
        background: linear-gradient(90deg, #f7f5ff, #ffffff);
        border: none;
        padding: 14px 16px;
        font-weight: 700;
        font-size: 14.5px;
        color: #1f2333;
        text-align: left;
        cursor: pointer;
    }
    .lesson-accordion-header .lesson-name-part {
        display: flex; align-items: center; gap: 8px;
    }
    .lesson-accordion-header .lesson-name-part i {
        color: #7b3fe4; font-size: 17px;
    }
    .lesson-accordion-header .lesson-meta {
        display: flex; align-items: center; gap: 6px;
        font-size: 12.5px; color: #7c7c92; font-weight: 600;
    }
    .lesson-accordion-header .bi-chevron-down {
        transition: transform .25s ease;
    }
    .lesson-accordion-header[aria-expanded="true"] .bi-chevron-down,
    .lesson-accordion-header.is-open .bi-chevron-down {
        transform: rotate(180deg);
    }

    .lesson-modules-list {
        padding: 10px 12px 14px;
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    .module-item {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 10px 12px;
        border: 1px solid #f0f0f5;
        border-radius: 10px;
        cursor: pointer;
        transition: background .15s ease, border-color .15s ease;
    }
    .module-item:hover {
        background: #f8f7ff;
        border-color: #e6dffa;
    }
    .module-item.is-locked {
        background: #fafafa;
    }
    .module-item.is-locked:hover {
        background: #f3f3f5;
    }

    .module-thumb {
        position: relative;
        width: 46px;
        height: 46px;
        flex-shrink: 0;
        border-radius: 10px;
        background: linear-gradient(135deg, #efe8ff, #fbe9f2);
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .module-thumb .module-type-ic {
        font-size: 20px;
        color: #7b3fe4;
    }
    .module-item.is-locked .module-thumb {
        background: #eee;
    }
    .module-item.is-locked .module-thumb .module-type-ic {
        color: #9ca3af;
    }
    .module-thumb .lock-badge {
        position: absolute;
        bottom: -4px; right: -4px;
        width: 18px; height: 18px;
        border-radius: 50%;
        background: #6b7280;
        color: #fff;
        display: flex; align-items: center; justify-content: center;
        font-size: 9px;
        border: 2px solid #fff;
    }
    .module-thumb .play-badge {
        position: absolute;
        bottom: -4px; right: -4px;
        width: 18px; height: 18px;
        border-radius: 50%;
        background: #16a34a;
        color: #fff;
        display: flex; align-items: center; justify-content: center;
        font-size: 9px;
        border: 2px solid #fff;
    }

    .module-info {
        flex-grow: 1;
        min-width: 0;
    }
    .module-info .module-title {
        font-size: 13.5px;
        font-weight: 600;
        color: #1f2333;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .module-info .module-sub {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-top: 3px;
        font-size: 11.5px;
    }
    .module-duration-tag {
        color: #7c7c92;
        display: inline-flex; align-items: center; gap: 3px;
    }
    .module-access-tag {
        padding: 2px 8px;
        border-radius: 20px;
        font-weight: 700;
        font-size: 10.5px;
    }
    .module-access-tag.free { background: #e6f9ed; color: #16a34a; }
    .module-access-tag.paid { background: #fdf2e6; color: #d98c1f; }
</style>
@endsection

@section('content')

<main>
    <div class="container py-3 py-lg-4">

        <div class="breadcrumb-row mb-3">
            <a href="{{ route('index') }}">হোম</a>
            <i class="bi bi-chevron-right"></i>
            @if ($course->category)
                <a href="{{ route('courses.by-class', $course->category->slug) }}">{{ $course->category->name }}</a>
                <i class="bi bi-chevron-right"></i>
            @endif
            <span class="current">{{ $course->name }}</span>
        </div>

        <div class="row g-4">

            <!-- ========================= LEFT COLUMN ========================= -->
            <div class="col-lg-5">

                <!-- Banner -->
                <div class="banner-wrap">
                    <img src="{{ $course->featured_image_1 ? Storage::url($course->featured_image_1) : 'https://images.unsplash.com/photo-1522202176988-66273c2fd55f?w=700&h=500&fit=crop&auto=format&q=80' }}"
                        alt="{{ $course->name }}">
                    <div class="banner-overlay">
                        @if ($course->category)
                            <span class="class-badge"><i class="bi bi-stars"></i> {{ strtoupper($course->category->name) }}</span>
                        @endif
                        <h2>{{ $course->name }}</h2>
                    </div>
                </div>

                <!-- Stats -->
                <div class="stats-row">
                    <div class="stat-item">
                        <i class="bi bi-camera-video"></i>
                        <div class="num">{{ $totalModules }}+</div>
                        <div class="lbl">মোট ক্লাস</div>
                    </div>
                    <div class="stat-item">
                        <i class="bi bi-clock-history"></i>
                        <div class="num">{{ $totalHours }} ঘন্টা {{ $totalMinutes }} মিনিট</div>
                        <div class="lbl">মোট সময়</div>
                    </div>
                    <div class="stat-item">
                        <i class="bi bi-file-earmark-check"></i>
                        <div class="num">{{ $totalQuizzes }}+</div>
                        <div class="lbl">পরীক্ষা</div>
                    </div>
                    <div class="stat-item">
                        <i class="bi bi-calendar2-check"></i>
                        <div class="num">Unlimited</div>
                        <div class="lbl">মেয়াদ</div>
                    </div>
                </div>

                <!-- Course Details (full description) -->
                <div class="desc-card">
                    <h6><i class="bi bi-info-circle"></i> কোর্স সম্পর্কে</h6>
                    <div class="course-details-content desc-collapsed" id="courseDescContent">
                        {!! $course->description !!}
                    </div>
                    <button class="show-more-btn" id="toggleDesc" type="button">
                        <span id="toggleText">আরও দেখুন</span> <i class="bi bi-chevron-down" id="toggleIcon"></i>
                    </button>
                </div>

                <!-- ===== Lessons & Modules ===== -->
                <div class="video-card">
                    <div class="head">
                        <h6>লেসন ও ক্লাসসমূহ</h6>
                    </div>

                    @forelse ($course->lessons as $lesson)
                        <div class="lesson-accordion-item">
                            <button class="lesson-accordion-header" type="button" data-bs-toggle="collapse"
                                data-bs-target="#lessonCollapse{{ $lesson->id }}">
                                <span class="lesson-name-part"><i class="bi bi-journal-bookmark-fill"></i> {{ $lesson->name }}</span>
                                <span class="lesson-meta">{{ $lesson->modules->count() }} টি ক্লাস <i class="bi bi-chevron-down"></i></span>
                            </button>

                            <div class="collapse" id="lessonCollapse{{ $lesson->id }}">
                                <div class="lesson-modules-list">
                                    @forelse ($lesson->modules as $module)
                                        @php
                                            $isFree = $module->access_status === 'free';
                                        @endphp
                                        <div class="module-item {{ $isFree ? '' : 'is-locked' }}"
                                            @if ($isFree)
                                                onclick='openModulePlayer(@json($module))'
                                            @else
                                                onclick="showLockedMessage()"
                                            @endif
                                        >
                                            <div class="module-thumb">
                                                @if ($module->type === 'video')
                                                    <i class="bi bi-play-btn-fill module-type-ic"></i>
                                                @elseif ($module->type === 'audio')
                                                    <i class="bi bi-music-note-beamed module-type-ic"></i>
                                                @else
                                                    <i class="bi bi-file-earmark-text-fill module-type-ic"></i>
                                                @endif

                                                @if ($isFree)
                                                    <span class="play-badge"><i class="bi bi-play-fill"></i></span>
                                                @else
                                                    <span class="lock-badge"><i class="bi bi-lock-fill"></i></span>
                                                @endif
                                            </div>
                                            <div class="module-info">
                                                <div class="module-title">{{ $module->name }}</div>
                                                <div class="module-sub">
                                                    @if ($module->duration)
                                                        <span class="module-duration-tag"><i class="bi bi-clock"></i> {{ $module->duration }}</span>
                                                    @endif
                                                    <span class="module-access-tag {{ $isFree ? 'free' : 'paid' }}">
                                                        {{ $isFree ? 'ফ্রি' : 'Paid' }}
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                    @empty
                                        <p class="text-muted small px-2 mb-0">এই লেসনে এখনো কোনো ক্লাস যোগ করা হয়নি।</p>
                                    @endforelse
                                </div>
                            </div>
                        </div>
                    @empty
                        <p class="text-muted text-center py-3">এই কোর্সে এখনো কোনো লেসন যোগ করা হয়নি।</p>
                    @endforelse
                </div>

            </div>

            <!-- ========================= RIGHT COLUMN ========================= -->
            <div class="col-lg-7">
                <div class="right-col-wrap">

                    <h1 class="course-title">{{ $course->name }}</h1>

                    <!-- Course Overview (short_description) -->
                    <div class="feature-card">
                        <h6><i class="bi bi-box-seam"></i> কোর্স ওভারভিউ</h6>
                        <div class="course-overview-content">
                            {!! $course->short_description !!}
                        </div>
                    </div>

                    <!-- Contact Info (from Settings) -->
                    <div class="contact-card">
                        <h6>যোগাযোগ করুন</h6>
                        <div class="sub-text">যে কোনো প্রশ্ন থাকলে আমাদের সাথে যোগাযোগ করুন</div>
                        <div class="row g-2">
                            @php
                                // Facebook URL থেকে username/page-id বের করে m.me (Messenger) লিংক বানানো হচ্ছে
                                $messengerLink = null;

                                if (!empty($setting->facebook)) {
                                    $fbUrl = rtrim(trim($setting->facebook), '/');
                                    // query string থাকলে বাদ দেওয়া হচ্ছে (যেমন ?ref=... বা ?mibextid=...)
                                    $fbUrl = strtok($fbUrl, '?');
                                    // শেষ অংশটা username/page-id হিসেবে নেওয়া হচ্ছে
                                    $segments = explode('/', $fbUrl);
                                    $fbUsername = end($segments);

                                    if (!empty($fbUsername)) {
                                        $messengerLink = 'https://m.me/' . $fbUsername;
                                    }
                                }
                            @endphp

                            @if ($messengerLink)
                                <div class="col-4">
                                    <a href="{{ $messengerLink }}" target="_blank" class="contact-btn">
                                        <div class="icon-circle icon-messenger"><i class="bi bi-messenger"></i></div>
                                        <span>মেসেঞ্জার</span>
                                    </a>
                                </div>
                            @endif

                            @if (!empty($setting->phone_two))
                                <div class="col-4">
                                    <a href="https://wa.me/{{ preg_replace('/\D/', '', $setting->phone_two) }}" target="_blank" class="contact-btn">
                                        <div class="icon-circle icon-whatsapp"><i class="bi bi-whatsapp"></i></div>
                                        <span>হোয়াটসঅ্যাপ</span>
                                    </a>
                                </div>
                            @endif

                            @if (!empty($setting->phone_one))
                                <div class="col-4">
                                    <a href="tel:{{ $setting->phone_one }}" class="contact-btn">
                                        <div class="icon-circle icon-call"><i class="bi bi-telephone-fill"></i></div>
                                        <span>কল করুন</span>
                                    </a>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Price / Buy -->
                    <div class="price-bar">
                        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                            <div>
                                <div class="p-label">কোর্স মূল্য</div>
                                <div>
                                    @if ($course->sale_price)
                                        <span class="p-value">৳ {{ number_format($course->sale_price) }}</span>
                                        <span class="p-old">৳{{ number_format($course->regular_price) }}</span>
                                        @php
                                            $discountPercent = $course->regular_price > 0
                                                ? round((($course->regular_price - $course->sale_price) / $course->regular_price) * 100)
                                                : 0;
                                        @endphp
                                        @if ($discountPercent > 0)
                                            <span class="p-off">{{ $discountPercent }}% ছাড়</span>
                                        @endif
                                    @else
                                        <span class="p-value">৳ {{ number_format($course->regular_price) }}</span>
                                    @endif
                                </div>
                            </div>
                          @if ($alreadyPurchased)
                                <a href="{{ route('user.courses.show', $course->slug) }}" class="buy-btn" style="background:linear-gradient(135deg,#16a34a,#15803d);">
                                    <i class="bi bi-play-circle-fill"></i> আমার কোর্সে যান
                                </a>
                            @elseif (!Auth::check())
                                <a href="{{ route('login') }}" class="buy-btn">
                                    <i class="bi bi-box-arrow-in-right"></i> লগইন করে কিনুন
                                </a>
                            @else
                                <button type="button" class="buy-btn" data-bs-toggle="modal" data-bs-target="#courseOrderModal">
                                    <i class="bi bi-cart-check-fill"></i> এখনই কিনুন
                                </button>
                            @endif
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</main>

<!-- ============ ORDER MODAL ============ -->
<div class="modal fade" id="courseOrderModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border:none;border-radius:20px;overflow:hidden;box-shadow:0 24px 60px rgba(0,0,0,.2);">

            <div class="modal-header border-0 pb-0" style="background:linear-gradient(135deg,#2563eb,#7c3aed);padding:22px 24px 18px;">
                <div class="d-flex align-items-center gap-3 w-100">
                    <div style="width:48px;height:48px;border-radius:14px;background:rgba(255,255,255,.18);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                        <i class="bi bi-mortarboard-fill text-white fs-5"></i>
                    </div>
                    <div class="flex-grow-1">
                        <h5 class="modal-title text-white mb-0" style="font-weight:700;">কোর্স অর্ডার করুন</h5>
                        <p class="text-white mb-0 small" style="opacity:.85;">{{ $course->name }}</p>
                    </div>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
            </div>

            <form id="crsOrderForm">
                <div class="modal-body" style="padding:22px 24px;">

                    <input type="hidden" id="crs_product_id" value="{{ $course->id }}">
                    <input type="hidden" id="crs_price" value="{{ $course->sale_price ?: $course->regular_price }}">
                    <input type="hidden" id="crs_name" value="{{ addslashes($course->name) }}">
                    <input type="hidden" id="crs_is_free" value="{{ $course->pricing_type === 'free' ? '1' : '0' }}">

                    <div class="mb-3">
                        <label class="form-label fw-semibold small">আপনার নাম <span class="text-danger">*</span></label>
                        <input type="text" id="crs_customer_name" class="form-control" style="border-radius:10px;padding:10px 14px;" placeholder="আপনার পুরো নাম" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold small">ফোন নম্বর <span class="text-danger">*</span></label>
                        <input type="text" id="crs_phone" class="form-control" style="border-radius:10px;padding:10px 14px;" placeholder="01XXXXXXXXX" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold small">ঠিকানা <span class="text-danger">*</span></label>
                        <input type="text" id="crs_address" class="form-control" style="border-radius:10px;padding:10px 14px;" placeholder="আপনার ঠিকানা" required>
                    </div>

                  @php
                        $isCourseFree = $course->pricing_type === 'free';
                    @endphp

                    @if($isCourseFree)
                    <div class="d-flex align-items-center gap-2" style="background:#f0fdf4;border:1px solid #bbf7d0;border-radius:12px;padding:12px 14px;">
                        <i class="bi bi-gift-fill text-success"></i>
                        <span class="small text-success fw-semibold">এই কোর্সটি সম্পূর্ণ ফ্রি — কোনো পেমেন্ট প্রয়োজন হবে না।</span>
                    </div>
                    @else
                    <div style="background:#f8fafc;border:1px solid #eef0f5;border-radius:12px;padding:14px;">
                        <div class="d-flex justify-content-between small text-muted mb-2">
                            <span>পরিশোধযোগ্য মূল্য</span>
                            <strong class="text-dark">৳ {{ number_format($course->sale_price ?: $course->regular_price) }}</strong>
                        </div>
                        <div class="small text-muted mb-0 d-flex align-items-center gap-1">
                            <i class="bi bi-shield-lock-fill text-primary"></i> SSL Commerz-এর মাধ্যমে নিরাপদে পেমেন্ট সম্পন্ন করুন
                        </div>
                    </div>
                    @endif
                    
                    <div class="d-flex align-items-start gap-2 mt-3">
                        <input type="checkbox" id="crs_terms" class="mt-1" style="width:16px;height:16px;flex-shrink:0;accent-color:#7c3aed;">
                        <label for="crs_terms" class="small text-muted mb-0" style="cursor:pointer;line-height:1.6;">
                            আমি
                            <a href="{{ url('warranty-policy') }}" target="_blank" style="color:#7c3aed;font-weight:600;">শর্তাবলী</a>,
                            <a href="{{ route('refund-policy') }}" target="_blank" style="color:#7c3aed;font-weight:600;">রিফান্ড নীতি</a> এবং
                            <a href="{{ route('privacy-policy') }}" target="_blank" style="color:#7c3aed;font-weight:600;">গোপনীয়তা নীতি</a>-তে সম্মত।
                        </label>
                    </div>

                    <div id="crsFormError" class="text-danger small mt-2"></div>
                </div>

                <div class="modal-footer border-0" style="padding:0 24px 22px;">
                    <button type="button" class="btn btn-light w-auto" data-bs-dismiss="modal" style="border-radius:50px;padding:10px 22px;font-weight:600;">বাতিল</button>
                    <button type="submit" id="crsSubmitBtn" class="btn text-white w-100" style="background:linear-gradient(135deg,#2563eb,#7c3aed);border-radius:50px;padding:12px;font-weight:700;border:none;display:flex;align-items:center;justify-content:center;gap:8px;">
                        <i class="bi bi-cart-check-fill"></i>
                        <span id="crsSubmitBtnText">{{ $isCourseFree ? 'ফ্রি সংগ্রহ করুন' : 'পেমেন্ট করুন' }}</span>
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>

<!-- ============ VIDEO / MODULE PLAYER MODAL ============ -->
<div class="modal fade" id="modulePlayerModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modulePlayerTitle">ক্লাস দেখুন</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="modulePlayerBody">
                <!-- video iframe / audio player / file link inject হবে JS দিয়ে -->
            </div>
        </div>
    </div>
</div>

@endsection


@section('script')

<script>
document.addEventListener('DOMContentLoaded', function () {

    const csrfToken        = '{{ csrf_token() }}';
    const courseOrderRoute = '{{ route("course.order.store") }}';
    const payRoute         = '{{ route("pay") }}';

    const form = document.getElementById('crsOrderForm');
    if (!form) return;
    
      // ✅ Modal প্রতিবার খোলার সময় checkbox unchecked করে দেওয়া হচ্ছে
    const courseOrderModalEl = document.getElementById('courseOrderModal');
    if (courseOrderModalEl) {
        courseOrderModalEl.addEventListener('show.bs.modal', function () {
            const termsBox = document.getElementById('crs_terms');
            if (termsBox) termsBox.checked = false;
        });
    }

    form.addEventListener('submit', function (e) {
        e.preventDefault();
        e.stopPropagation();

        const errorBox = document.getElementById('crsFormError');
        errorBox.innerText = '';

        const productId  = document.getElementById('crs_product_id').value;
        const name       = document.getElementById('crs_customer_name').value.trim();
        const phone      = document.getElementById('crs_phone').value.trim();
        const address    = document.getElementById('crs_address').value.trim();
        const price      = parseFloat(document.getElementById('crs_price').value) || 0;
        const courseName = document.getElementById('crs_name').value;
        const isFree     = document.getElementById('crs_is_free').value === '1';

        if (!name)    { errorBox.innerText = 'আপনার নাম লিখুন।'; return; }
        if (!phone)   { errorBox.innerText = 'ফোন নম্বর লিখুন।'; return; }
        if (!address) { errorBox.innerText = 'ঠিকানা লিখুন।'; return; }
        if (!document.getElementById('crs_terms').checked) {          // 👈 নতুন
            errorBox.innerText = 'অনুগ্রহ করে শর্তাবলীতে সম্মত হোন।';
            return;
        }

        const btn     = document.getElementById('crsSubmitBtn');
        const btnText = document.getElementById('crsSubmitBtnText');
        btn.disabled  = true;

        // ── FREE COURSE: সরাসরি অর্ডার তৈরি ──
        if (isFree) {
            btnText.innerText = 'প্রসেস হচ্ছে...';

            fetch(courseOrderRoute, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json',
                },
                body: JSON.stringify({
                    product_id: productId,
                    customer_name: name,
                    phone: phone,
                    address: address,
                    payment_method: 'free',
                }),
            })
            .then(async res => {
                let data = {};
                try { data = await res.json(); } catch (err) {}

                if (res.status === 401 && data.need_login) {
                    window.location.href = '{{ route("login") }}';
                    return;
                }

                if (!res.ok) {
                    const firstError = data.errors ? Object.values(data.errors)[0][0] : (data.message || 'কিছু একটা সমস্যা হয়েছে।');
                    errorBox.innerText = firstError;
                    btn.disabled = false;
                    btnText.innerText = 'ফ্রি সংগ্রহ করুন';
                    return;
                }
                window.location.href = `/success/${data.id}`;
            })
            .catch(() => {
                errorBox.innerText = 'কিছু একটা সমস্যা হয়েছে, আবার চেষ্টা করুন।';
                btn.disabled = false;
                btnText.innerText = 'ফ্রি সংগ্রহ করুন';
            });

            return;
        }

        // ── PAID COURSE → সরাসরি SSL Commerz-এ redirect ──
        btnText.innerText = 'রিডাইরেক্ট হচ্ছে...';

        const sslForm = document.createElement('form');
        sslForm.method = 'POST';
        sslForm.action = payRoute;
        sslForm.style.display = 'none';

        const payload = {
            _token: csrfToken,
            customer_name: name,
            phone: phone,
            address: address,
            payment_method: 'sslcommerz',
            order_type: 'course',
            items: JSON.stringify([{ productId: productId, quantity: 1, price: price, name: courseName }]),
            total: price.toFixed(2),
        };

        Object.keys(payload).forEach(function (key) {
            const input = document.createElement('input');
            input.type  = 'hidden';
            input.name  = key;
            input.value = payload[key];
            sslForm.appendChild(input);
        });

        document.body.appendChild(sslForm);

        if (typeof sslForm.requestSubmit === 'function') {
            sslForm.requestSubmit();
        } else {
            sslForm.submit();
        }
    });

});
</script>
<script>


    // ================= DESCRIPTION SHOW MORE / LESS =================
    (function () {
        const content = document.getElementById('courseDescContent');
        const btn = document.getElementById('toggleDesc');
        const btnText = document.getElementById('toggleText');
        const btnIcon = document.getElementById('toggleIcon');

        if (!content || !btn) return;

        // যদি কনটেন্টটাই ছোট হয় (৫ লাইনের কম), তাহলে বাটন লুকিয়ে ফেলা হবে
        if (content.scrollHeight <= content.clientHeight + 10) {
            btn.style.display = 'none';
        }

        btn.addEventListener('click', () => {
            const isExpanded = content.classList.contains('desc-expanded');

            if (isExpanded) {
                content.classList.remove('desc-expanded');
                content.classList.add('desc-collapsed');
                btnText.innerText = 'আরও দেখুন';
                btnIcon.className = 'bi bi-chevron-down';
            } else {
                content.classList.remove('desc-collapsed');
                content.classList.add('desc-expanded');
                btnText.innerText = 'কম দেখুন';
                btnIcon.className = 'bi bi-chevron-up';
            }
        });
    })();

    // ================= LESSON ACCORDION CHEVRON ROTATE =================
    document.querySelectorAll('.lesson-accordion-item .collapse').forEach(function (collapseEl) {
        const header = collapseEl.previousElementSibling;
        collapseEl.addEventListener('show.bs.collapse', function () {
            header.classList.add('is-open');
        });
        collapseEl.addEventListener('hide.bs.collapse', function () {
            header.classList.remove('is-open');
        });
    });

    // ================= LOCKED MODULE MESSAGE =================
    function showLockedMessage() {
        alert('এই ক্লাসটি Paid। সম্পূর্ণ কোর্সটি একসেস করতে আগে কোর্সটি কিনুন।');
    }

    // ================= FREE MODULE PLAYER =================
    function youtubeEmbedUrl(url) {
        if (!url) return null;
        const match = url.match(/(?:youtu\.be\/|youtube\.com\/(?:watch\?v=|embed\/))([a-zA-Z0-9_-]{6,})/);
        return match ? `https://www.youtube.com/embed/${match[1]}` : null;
    }

    function openModulePlayer(module) {
        document.getElementById('modulePlayerTitle').innerText = module.name;
        const body = document.getElementById('modulePlayerBody');
        body.innerHTML = '';

        if (module.type === 'video' && module.video_link) {
            const embedUrl = youtubeEmbedUrl(module.video_link);
            if (embedUrl) {
                body.innerHTML = `
                    <div class="ratio ratio-16x9">
                        <iframe src="${embedUrl}" allowfullscreen></iframe>
                    </div>
                `;
            } else {
                body.innerHTML = `<a href="${module.video_link}" target="_blank" class="btn btn-primary">ভিডিও দেখুন</a>`;
            }
        } else if (module.files && module.files.length > 0) {
            let filesHtml = '<div class="list-group">';
            module.files.forEach(file => {
                filesHtml += `
                    <a href="/storage/${file.file_path}" target="_blank" class="list-group-item list-group-item-action">
                        <i class="bi bi-download me-2"></i> ${file.original_name || 'ফাইল ডাউনলোড করুন'}
                    </a>
                `;
            });
            filesHtml += '</div>';
            body.innerHTML = filesHtml;
        } else {
            body.innerHTML = `<p class="text-muted text-center">এই ক্লাসের জন্য কোনো কনটেন্ট পাওয়া যায়নি।</p>`;
        }

        new bootstrap.Modal(document.getElementById('modulePlayerModal')).show();
    }

</script>
@endsection