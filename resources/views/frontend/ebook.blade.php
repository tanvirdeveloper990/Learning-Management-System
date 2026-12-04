@extends('layouts.app')

@section('title', 'ই-বুক লাইব্রেরি')

@section('meta_description', 'গণিতের ফ্রি ও পেইড ই-বুক ডাউনলোড করো — HSC, SSC ও Admission প্রস্তুতির জন্য গাইড, প্র্যাকটিস বুক ও রেফারেন্স ম্যাটেরিয়াল এক জায়গায়। এখনই ব্রাউজ করো।')

@section('meta_keywords', 'গণিত ই-বুক, ম্যাথ বুক ডাউনলোড, ফ্রি গণিত বুক, HSC ম্যাথ গাইড, SSC ম্যাথ বুক, অনলাইন ই-বুক বাংলাদেশ')

@section('content')

@php
    $ebookSchemaItems = $categoryProducts
        ->flatMap(fn($cat) => $cat->products)
        ->unique('id')
        ->take(30)
        ->values();
@endphp

<script type="application/ld+json">
{
    "@@context": "https://schema.org",
    "@type": "CollectionPage",
    "name": "ই-বুক লাইব্রেরি",
    "url": {!! json_encode(url()->current()) !!},
    "isPartOf": {
        "@type": "WebSite",
        "name": {!! json_encode($setting->company_name ?? config('app.name')) !!},
        "url": {!! json_encode(url('/')) !!}
    },
    "mainEntity": {
        "@type": "ItemList",
        "itemListElement": [
            @foreach ($ebookSchemaItems as $index => $item)
            {
                "@type": "ListItem",
                "position": {{ $index + 1 }},
                "url": {!! json_encode(route('product.single', $item->slug)) !!},
                "name": {!! json_encode($item->name) !!}
            }@if(!$loop->last),@endif
            @endforeach
        ]
    }
}
</script>

<!-- ================= BANNER SLIDER ================= -->
<section class="banner-slider" id="bannerSlider">
    <div class="banner-track">
    @foreach($banner as $item)
      <div class="banner-slide active">
        <img src="{{Storage::url($item->image)}}" alt="{{$item->title}}">
      </div>
      @endforeach
    </div>

    <button class="banner-arrow banner-prev" aria-label="আগের ব্যানার"><i class="bi bi-chevron-left"></i></button>
    <button class="banner-arrow banner-next" aria-label="পরের ব্যানার"><i class="bi bi-chevron-right"></i></button>

    <div class="banner-dots"></div>
</section>


<!-- e-book category slider section -->
<section class="ebkcat-section">
    <div class="container">

      <div class="ebkcat-header">
        <div class="ebkcat-header-spacer" aria-hidden="true"></div>

        <div class="ebkcat-title-wrap">
          <div class="ebkcat-eyebrow">
            <span class="line"></span>
            <span class="ebkcat-icon-badge">
              <svg viewBox="0 0 24 24" fill="none" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                <path d="M4 5.5C4 4.7 4.7 4 5.5 4H11v16H5.5A1.5 1.5 0 0 1 4 18.5v-13Z" />
                <path d="M20 5.5c0-.8-.7-1.5-1.5-1.5H13v16h5.5a1.5 1.5 0 0 0 1.5-1.5v-13Z" />
              </svg>
            </span>
            <span class="line"></span>
          </div>
          <h2 class="ebkcat-title-main">ক্যাটাগরিসমূহ</h2>
        </div>

        <div class="ebkcat-nav">
          <button class="ebkcat-nav-btn" type="button" data-dir="prev" aria-label="আগের বই দেখুন">
            <svg viewBox="0 0 24 24" fill="none" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
              <polyline points="15 18 9 12 15 6" />
            </svg>
          </button>
          <button class="ebkcat-nav-btn" type="button" data-dir="next" aria-label="পরের বই দেখুন">
            <svg viewBox="0 0 24 24" fill="none" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
              <polyline points="9 18 15 12 9 6" />
            </svg>
          </button>
        </div>
      </div>

     <div class="ebkcat-track" id="ebookTrack" tabindex="0" aria-label="ই-বুক তালিকা, স্লাইড করে দেখুন">

        @php
            $ebkColors = ['#8b5cf6', '#0f7a4a', '#2563eb', '#e0389f', '#c2410c', '#0f9b8e'];
        @endphp

        @foreach($ebookcategories as $ebook)
        <article class="ebkcat-card ebkcat-card--navy">
            <div class="ebkcat-cover">
                    <a href="{{ route('products', ['category' => $ebook->id, 'type' => 'ebook']) }}">
                    <img class="ebkcat-mockup"
                        src="{{ Storage::url($ebook->image) }}"
                        alt="{{ $ebook->name }}" loading="lazy">
                    </a>
                </div>
                <div class="ebkcat-bottom-bar" style="background: {{ $ebkColors[$loop->index % count($ebkColors)] }};">
                    <a href="{{ route('products', ['category' => $ebook->id, 'type' => 'ebook']) }}">
                    <span>{{ $ebook->name }}</span>
                    </a>
                </div>
            </article>
        @endforeach

        </div>

    </div>
</section>

<!-- Special Deals Slider Section (New Arrivals) -->
<section class="deals-section">
    <div class="container deals-container">

        <div class="deals-header d-flex align-items-center justify-content-between mb-4">
            <h2 class="deals-title mb-0">জনপ্রিয় বই</h2>
            <a href="{{ route('products', ['type' => 'ebook', 'new' => 1]) }}" class="btn deals-btn-seeall">আরও দেখুন</a>
        </div>

        <div class="deals-slider">
            <div class="deals-track" id="dealsTrack">

                @forelse($is_new as $item)
                @php
                    $discountPercent = ($item->regular_price > $item->sale_price && $item->regular_price > 0)
                        ? round((($item->regular_price - $item->sale_price) / $item->regular_price) * 100)
                        : 0;
                    $hasPreview = !empty($item->ebook_preview_file);
                @endphp
                <div class="deals-slide">
                    <div class="product-card h-100">
                        <a class="product-media" href="javascript:void(0)"
                            onclick="openEbookPreviewModal('{{ $item->name }}', '{{ $hasPreview ? route('ebook.preview.stream', $item->slug) : '' }}')"
                            title="{{ $hasPreview ? 'প্রিভিউ দেখুন' : '' }}">
                            <img src="{{ $item->featured_image_1 ? Storage::url($item->featured_image_1) : 'https://via.placeholder.com/500x500/e5e7eb/6b7280?text=Book' }}"
                                alt="{{ $item->name }}" class="product-img product-img--main">
                            <img src="{{ $item->featured_image_2 ? Storage::url($item->featured_image_2) : ($item->featured_image_1 ? Storage::url($item->featured_image_1) : 'https://via.placeholder.com/500x500/e5e7eb/6b7280?text=Book') }}"
                                alt="{{ $item->name }}" class="product-img product-img--hover">

                            @if($item->pricing_type === 'free')
                            <span class="discount-badge" style="background:#16a34a;">
                                <strong>ফ্রি</strong>
                            </span>
                            @elseif($discountPercent > 0)
                            <span class="discount-badge">
                                <strong>{{ $discountPercent }}%</strong>
                                <small>ছাড়</small>
                            </span>
                            @endif

                            @if($hasPreview)
                            <span class="preview-badge"><i class="fas fa-eye"></i> প্রিভিউ</span>
                            @endif
                        </a>
                        <div class="product-body">
                            <h3 class="product-title">{{ $item->name }}</h3>
                            <div class="product-price">
                                @if($item->regular_price)
                                <span class="price-old">{{ currency() }} {{ number_format($item->regular_price, 0) }}</span>
                                @endif
                                @if($item->sale_price)
                                <span class="price-new">{{ currency() }} {{ number_format($item->sale_price, 0) }}</span>
                                @endif
                            </div>
                            <button type="button" class="btn add-to-bag-btn home-buy-now"
                                data-id="{{ $item->id }}"
                                data-name="{{ $item->name }}"
                                data-price="{{ $item->sale_price }}"
                                data-image="{{ $item->featured_image_1 ? Storage::url($item->featured_image_1) : '' }}"
                                data-slug="{{ $item->slug }}"
                                data-pricing-type="{{ $item->pricing_type }}"
                                onclick="openEbookOrderModal(this)">
                                <span>অর্ডার করুন</span>
                            </button>
                        </div>
                    </div>
                </div>
                @empty
                <p class="text-muted px-3">কোনো নতুন বই পাওয়া যায়নি।</p>
                @endforelse

            </div>
        </div>

    </div>
</section>

<!-- ══════════ Ebook Preview Modal (ডাউনলোড/প্রিন্ট ছাড়া, শুধু দেখার জন্য) ══════════ -->
<div class="ebk-modal-overlay" id="ebookPreviewOverlay">
    <div class="ebk-modal ebk-preview-modal">
        <button type="button" class="ebk-modal-close" onclick="closeEbookPreviewModal()">
            <i class="fas fa-times"></i>
        </button>

        <div class="ebk-preview-header">
            <h5 id="ebkPreviewTitle" class="mb-0"><i class="fas fa-book-open me-2"></i>প্রিভিউ</h5>
            <span class="ebk-preview-lock-note"><i class="fas fa-lock"></i> শুধু দেখা যাবে — ডাউনলোড বা প্রিন্ট করা যাবে না</span>
        </div>

        <div class="ebk-preview-body" id="ebkPreviewBody">
            <div class="ebk-preview-loading">
                <i class="fas fa-spinner fa-spin"></i> লোড হচ্ছে...
            </div>
        </div>
    </div>
</div>


<!-- ══════════ Ebook Order Modal ══════════ -->
<div class="ebk-modal-overlay" id="ebookOrderOverlay">
    <div class="ebk-modal">
        <button type="button" class="ebk-modal-close" onclick="closeEbookOrderModal()">
            <i class="fas fa-times"></i>
        </button>

        <div class="ebk-modal-header">
            <img id="ebkModalImage" src="" alt="" class="ebk-modal-cover">
            <div>
                <h5 id="ebkModalName" class="mb-1"></h5>
                <div id="ebkModalPriceWrap"></div>
            </div>
        </div>

        <form id="ebookOrderForm" class="ebk-modal-body">
            <input type="hidden" id="ebk_product_id" name="product_id">
            <input type="hidden" id="ebk_pricing_type">

            <div class="ebk-field">
                <label>আপনার নাম <span class="text-danger">*</span></label>
                <input type="text" id="ebk_customer_name" name="customer_name" class="ebk-input" placeholder="আপনার পুরো নাম" required>
            </div>

            <div class="ebk-field">
                <label>মোবাইল নম্বর <span class="text-danger">*</span></label>
                <input type="tel" id="ebk_phone" name="phone" class="ebk-input" placeholder="01XXXXXXXXX" required>
            </div>


            {{-- শুধু Paid বই-এর জন্য দেখাবে --}}
            <div id="ebk-paid-section" class="d-none">

                <div class="ebk-field">
                    <label>পেমেন্ট মেথড <span class="text-danger">*</span></label>
                    <div class="ebk-pay-grid">
                        <div class="ebk-pay-opt sel" onclick="ebkSelectPayment('sslcommerz', this)">
                            <i class="fas fa-credit-card"></i>
                            <span>Card / Online (SSL)</span>
                        </div>
                    </div>
                </div>

                <div class="ebk-summary">
                    <div class="ebk-summary-row total">
                        <span>সর্বমোট</span>
                        <span id="ebk_sum_total">৳0</span>
                    </div>
                </div>
            </div>

            <div id="ebk-free-note" class="ebk-free-note">
                <i class="fas fa-gift"></i>
                <span>এই বইটি সম্পূর্ণ ফ্রি — কোনো ডেলিভারি চার্জ বা পেমেন্ট লাগবে না।</span>
            </div>
            
            <div class="ebk-field" style="display:flex; align-items:flex-start; gap:8px; margin-top:4px;">
                <input type="checkbox" id="ebk_terms" style="margin-top:3px; width:16px; height:16px; flex-shrink:0; accent-color:#7c3aed;">
                <label for="ebk_terms" style="font-size:12.5px; color:#64748b; line-height:1.6; cursor:pointer; margin:0;">
                    আমি
                    <a href="{{ url('warranty-policy') }}" target="_blank" style="color:#7c3aed; font-weight:600;">শর্তাবলী</a>,
                    <a href="{{ route('refund-policy') }}" target="_blank" style="color:#7c3aed; font-weight:600;">রিফান্ড নীতি</a> এবং
                    <a href="{{ route('privacy-policy') }}" target="_blank" style="color:#7c3aed; font-weight:600;">গোপনীয়তা নীতি</a>-তে সম্মত।
                </label>
            </div>

            <button type="submit" id="ebkSubmitBtn" class="ebk-submit-btn">
                <i class="fas fa-lock"></i> <span id="ebkSubmitBtnText">অর্ডার নিশ্চিত করুন</span>
            </button>
        </form>
    </div>
</div>

<!-- ══════════ Login Required Modal ══════════ -->
<div class="ebk-modal-overlay" id="loginRequiredOverlay">
    <div class="ebk-modal ebk-login-modal">
        <button type="button" class="ebk-modal-close" onclick="closeLoginRequiredModal()">
            <i class="fas fa-times"></i>
        </button>

        <div class="ebk-login-icon">
            <i class="fas fa-user-lock"></i>
        </div>

        <h5 class="ebk-login-title">অর্ডার করতে লগইন করুন</h5>
        <p class="ebk-login-text">অর্ডার করতে হলে আপনাকে আগে লগইন অথবা রেজিস্ট্রেশন করতে হবে।</p>

        <div class="ebk-login-actions">
            <a id="loginRequiredLoginBtn" href="#" class="ebk-login-btn ebk-login-btn--primary">
                <i class="fas fa-right-to-bracket"></i> লগইন করুন
            </a>
            <a id="loginRequiredRegisterBtn" href="#" class="ebk-login-btn ebk-login-btn--outline">
                <i class="fas fa-user-plus"></i> রেজিস্ট্রেশন করুন
            </a>
        </div>
    </div>
</div>


<!-- ══════════ Category-wise Ebook Products ══════════ -->
@foreach($categoryProducts as $category)
<section class="deals-section">
    <div class="container deals-container">

        <div class="deals-header d-flex align-items-center justify-content-between mb-4">
            <h2 class="deals-title mb-0">{{ $category->name }}</h2>
            <a href="{{ route('products', ['category' => $category->id, 'type' => 'ebook']) }}" class="btn deals-btn-seeall">আরও দেখুন</a>
        </div>

        <div class="row row-cols-2 row-cols-lg-4 g-2">

            @foreach($category->products as $item)
            @php
                $discountPercent = ($item->regular_price > $item->sale_price && $item->regular_price > 0)
                    ? round((($item->regular_price - $item->sale_price) / $item->regular_price) * 100)
                    : 0;
                $hasPreview = !empty($item->ebook_preview_file);
            @endphp
            <div class="col">
                <div class="product-card h-100">
                    <a class="product-media" href="javascript:void(0)"
                        onclick="openEbookPreviewModal('{{ $item->name }}', '{{ $hasPreview ? route('ebook.preview.stream', $item->slug) : '' }}')"
                        title="{{ $hasPreview ? 'প্রিভিউ দেখুন' : '' }}">
                        <img src="{{ $item->featured_image_1 ? Storage::url($item->featured_image_1) : 'https://via.placeholder.com/500x500/e5e7eb/6b7280?text=Book' }}"
                            alt="{{ $item->name }}" class="product-img product-img--main">
                        <img src="{{ $item->featured_image_2 ? Storage::url($item->featured_image_2) : ($item->featured_image_1 ? Storage::url($item->featured_image_1) : 'https://via.placeholder.com/500x500/e5e7eb/6b7280?text=Book') }}"
                            alt="{{ $item->name }}" class="product-img product-img--hover">

                        @if($item->pricing_type === 'free')
                        <span class="discount-badge" style="background:#16a34a;">
                            <strong>ফ্রি</strong>
                        </span>
                        @elseif($discountPercent > 0)
                        <span class="discount-badge">
                            <strong>{{ $discountPercent }}%</strong>
                            <small>ছাড়</small>
                        </span>
                        @endif

                        @if($hasPreview)
                        <span class="preview-badge"><i class="fas fa-eye"></i> প্রিভিউ</span>
                        @endif
                    </a>
                    <div class="product-body">
                        <h3 class="product-title">{{ $item->name }}</h3>
                        <div class="product-price">
                            @if($item->regular_price)
                            <span class="price-old">{{ currency() }} {{ number_format($item->regular_price, 0) }}</span>
                            @endif
                            @if($item->sale_price)
                            <span class="price-new">{{ currency() }} {{ number_format($item->sale_price, 0) }}</span>
                            @endif
                        </div>
                        <button type="button" class="btn add-to-bag-btn home-buy-now"
                            data-id="{{ $item->id }}"
                            data-name="{{ $item->name }}"
                            data-price="{{ $item->sale_price }}"
                            data-image="{{ $item->featured_image_1 ? Storage::url($item->featured_image_1) : '' }}"
                            data-slug="{{ $item->slug }}"
                            data-pricing-type="{{ $item->pricing_type }}"
                            onclick="openEbookOrderModal(this)">
                            <span>অর্ডার করুন</span>
                        </button>
                    </div>
                </div>
            </div>
            @endforeach

        </div>
    </div>
</section>
@endforeach

@endsection

@section('style')
<style>
    /* ── Preview badge on product card ── */
    .preview-badge {
        position: absolute;
        bottom: 8px;
        left: 8px;
        background: rgba(15, 23, 42, 0.75);
        color: #fff;
        font-size: 10.5px;
        font-weight: 700;
        padding: 4px 9px;
        border-radius: 20px;
        display: inline-flex;
        align-items: center;
        gap: 4px;
        z-index: 2;
    }

    /* ── Preview Modal ── */
    .ebk-preview-modal {
        max-width: 820px;
        width: 95%;
        padding: 0;
        overflow: hidden;
    }
    .ebk-preview-header {
        padding: 14px 20px;
        background: linear-gradient(135deg, #1e293b, #0f172a);
        color: #fff;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 8px;
    }
    .ebk-preview-lock-note {
        font-size: 11.5px;
        color: #fca5a5;
        display: inline-flex;
        align-items: center;
        gap: 5px;
        background: rgba(220,38,38,.15);
        padding: 4px 10px;
        border-radius: 20px;
    }
    .ebk-preview-body {
        position: relative;
        height: 78vh;
        background: #eef1f6;
        display: flex;
        flex-direction: column;
    }

    /* ── PDF Toolbar ── */
    .ebk-pdf-toolbar {
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 8px 16px;
        background: #f8fafc;
        border-bottom: 1px solid #e2e8f0;
        gap: 10px;
        user-select: none;
    }
    .ebk-pdf-toolbar-left,
    .ebk-pdf-toolbar-right {
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .ebk-pdf-btn {
        width: 30px;
        height: 30px;
        border-radius: 8px;
        border: 1px solid #e2e8f0;
        background: #fff;
        color: #334155;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        font-size: 12.5px;
        transition: background .15s ease;
    }
    .ebk-pdf-btn:hover { background: #f1f5f9; }
    .ebk-pdf-zoom-level {
        font-size: 12px;
        font-weight: 700;
        color: #475569;
        min-width: 42px;
        text-align: center;
    }
    .ebk-pdf-page-indicator {
        font-size: 12px;
        font-weight: 600;
        color: #64748b;
    }

    /* ── Page-by-page viewer (NEW) ── */
    .ebk-pdf-viewer {
        position: relative;
        flex: 1;
        overflow: hidden;
        background: #eef1f6;
        display: flex;
    }
    .ebk-pdf-page-stage {
        width: 100%;
        height: 100%;
        overflow: auto;
        display: flex;
        align-items: flex-start;
        justify-content: center;
        padding: 20px 14px 40px;
        -webkit-overflow-scrolling: touch;
    }
    .ebk-pdf-page {
        position: relative;
        background: #fff;
        box-shadow: 0 4px 18px rgba(15,23,42,.14);
        border-radius: 4px;
        overflow: hidden;
        line-height: 0;
        display: none; /* শুধু active page-ই দেখা যাবে */
    }
    .ebk-pdf-page.active {
        display: block;
        animation: ebkPageFade .18s ease;
    }
    @keyframes ebkPageFade {
        from { opacity: 0; transform: scale(.98); }
        to   { opacity: 1; transform: scale(1); }
    }
    .ebk-pdf-page canvas {
        display: block;
        user-select: none;
        -webkit-user-drag: none;
    }
    .ebk-pdf-page-num {
        position: absolute;
        bottom: 8px;
        right: 10px;
        background: rgba(15,23,42,.65);
        color: #fff;
        font-size: 10.5px;
        font-weight: 700;
        padding: 2px 9px;
        border-radius: 20px;
        line-height: normal;
    }

    /* Prev/Next arrow buttons */
    .ebk-pdf-nav-arrow {
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        width: 42px;
        height: 42px;
        border-radius: 50%;
        border: none;
        background: rgba(15,23,42,.55);
        color: #fff;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        font-size: 15px;
        z-index: 5;
        transition: background .15s ease, opacity .15s ease;
    }
    .ebk-pdf-nav-arrow:hover { background: rgba(15,23,42,.8); }
    .ebk-pdf-nav-arrow:disabled { opacity: .25; cursor: default; pointer-events: none; }
    .ebk-pdf-nav-prev { left: 12px; }
    .ebk-pdf-nav-next { right: 12px; }

    .ebk-preview-image {
        max-width: 100%;
        display: block;
        user-select: none;
        -webkit-user-drag: none;
        pointer-events: none;
    }
    .ebk-pdf-fallback-iframe {
        width: 100%;
        height: 100%;
        border: none;
        background: #fff;
    }
    .ebk-preview-loading {
        color: #64748b;
        font-size: 14px;
        margin: auto;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .ebk-preview-empty {
        color: #94a3b8;
        text-align: center;
        padding: 30px;
        font-size: 14px;
        margin: auto;
    }

    @media (max-width: 576px) {
        .ebk-preview-modal { width: 100%; max-width: 100%; }
        .ebk-preview-body { height: 82vh; }
        .ebk-pdf-toolbar { padding: 6px 10px; }
        .ebk-pdf-nav-arrow { width: 36px; height: 36px; font-size: 13px; }
        .ebk-pdf-nav-prev { left: 6px; }
        .ebk-pdf-nav-next { right: 6px; }
    }
    
    
    /* ── Login Required Modal ── */
    .ebk-login-modal {
        max-width: 380px;
        width: 92%;
        padding: 32px 28px 28px;
        text-align: center;
    }
    .ebk-login-icon {
        width: 64px;
        height: 64px;
        margin: 0 auto 16px;
        border-radius: 50%;
        background: linear-gradient(135deg, #ede9fe, #ddd6fe);
        color: #7c3aed;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 26px;
    }
    .ebk-login-title {
        font-size: 18px;
        font-weight: 800;
        color: #1e293b;
        margin-bottom: 8px;
    }
    .ebk-login-text {
        font-size: 13.5px;
        color: #64748b;
        line-height: 1.6;
        margin-bottom: 22px;
    }
    .ebk-login-actions {
        display: flex;
        flex-direction: column;
        gap: 10px;
    }
    .ebk-login-btn {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 12px 16px;
        border-radius: 10px;
        font-size: 14px;
        font-weight: 700;
        text-decoration: none;
        cursor: pointer;
        transition: all .15s ease;
        border: 1.5px solid transparent;
    }
    .ebk-login-btn--primary {
        background: linear-gradient(135deg, #7c3aed, #6d28d9);
        color: #fff;
        box-shadow: 0 4px 12px rgba(124,58,237,.28);
    }
    .ebk-login-btn--primary:hover {
        opacity: .92;
        color: #fff;
    }
    .ebk-login-btn--outline {
        background: #fff;
        color: #7c3aed;
        border-color: #ddd6fe;
    }
    .ebk-login-btn--outline:hover {
        background: #f5f3ff;
        color: #7c3aed;
    }
</style>
@endsection


@section('script')
<!-- ✅ PDF.js — ই-বুক প্রিভিউ পেজ-বাই-পেজ ক্যানভাসে রেন্ডার করার জন্য -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.min.js"></script>

@php
    $ebkUserData = auth()->check() ? [
        'name'    => auth()->user()->name,
        'phone'   => auth()->user()->phone,
    ] : null;
@endphp
<script>
 const ebkIsLoggedIn = @json(auth()->check());
  const ebkUserData = @json($ebkUserData);

  let ebkSelectedPayment = 'sslcommerz';
  let ebkIsFree = false;

  function openEbookOrderModal(btn) {
    // ── Login না থাকলে সুন্দর popup দেখানো হবে ──
    if (!ebkIsLoggedIn) {
        openLoginRequiredModal();
        return;
    }

    const id      = btn.dataset.id;
    const name    = btn.dataset.name;
    const price   = parseFloat(btn.dataset.price);
    const image   = btn.dataset.image;
    const pricing = btn.dataset.pricingType;

    ebkIsFree = pricing === 'free';

    document.getElementById('ebk_product_id').value = id;
    document.getElementById('ebk_pricing_type').value = pricing;
    document.getElementById('ebkModalImage').src = image || 'https://via.placeholder.com/64x64/e5e7eb/6b7280?text=Book';
    document.getElementById('ebkModalName').textContent = name;

    const priceWrap = document.getElementById('ebkModalPriceWrap');
    priceWrap.innerHTML = ebkIsFree
        ? '<span style="color:#16a34a;font-weight:800;">সম্পূর্ণ ফ্রি</span>'
        : `<span style="color:#7c3aed;font-weight:800;">৳${price.toFixed(0)}</span>`;

    document.getElementById('ebk-paid-section').classList.toggle('d-none', ebkIsFree);
    document.getElementById('ebk-free-note').classList.toggle('d-none', !ebkIsFree);
    document.getElementById('ebkSubmitBtnText').textContent = ebkIsFree ? 'ফ্রি সংগ্রহ করুন' : 'অর্ডার নিশ্চিত করুন';

    // ── Logged-in user-এর নাম/ফোন অটো-ফিল ──
    document.getElementById('ebk_customer_name').value = ebkUserData?.name || '';
    document.getElementById('ebk_phone').value = ebkUserData?.phone || '';
    document.getElementById('ebk_terms').checked = false;

    ebkUpdateSummary(price);

    document.getElementById('ebookOrderOverlay').classList.add('active');
    document.body.style.overflow = 'hidden';
}

  function closeEbookOrderModal() {
    document.getElementById('ebookOrderOverlay').classList.remove('active');
    document.body.style.overflow = '';
  }

  document.getElementById('ebookOrderOverlay').addEventListener('click', function (e) {
      if (e.target === this) closeEbookOrderModal();
  });

  // ── Login Required Modal helpers ──
  function openLoginRequiredModal() {
      const redirectUrl = encodeURIComponent(window.location.href);
      document.getElementById('loginRequiredLoginBtn').href = "{{ route('login') }}?redirect=" + redirectUrl;
      document.getElementById('loginRequiredRegisterBtn').href = "{{ route('register') }}?redirect=" + redirectUrl;
      document.getElementById('loginRequiredOverlay').classList.add('active');
      document.body.style.overflow = 'hidden';
  }

  function closeLoginRequiredModal() {
      document.getElementById('loginRequiredOverlay').classList.remove('active');
      document.body.style.overflow = '';
  }

  document.getElementById('loginRequiredOverlay').addEventListener('click', function (e) {
      if (e.target === this) closeLoginRequiredModal();
  });

  function ebkUpdateSummary(price) {
      document.getElementById('ebk_sum_total').textContent = '৳' + price.toFixed(0);
  }

  window.ebkSelectPayment = function (method, el) {
      ebkSelectedPayment = method;
      document.querySelectorAll('.ebk-pay-opt').forEach(o => o.classList.remove('sel'));
      el.classList.add('sel');
  };

function getFreshCsrfToken() {
    return fetch("{{ route('refresh.csrf') }}", { credentials: 'same-origin' })
        .then(res => res.json())
        .then(data => data.token)
        .catch(() => document.querySelector('meta[name="csrf-token"]')?.content || '{{ csrf_token() }}');
}


document.getElementById('ebookOrderForm').addEventListener('submit', function (e) {
    e.preventDefault();

    const productId = document.getElementById('ebk_product_id').value;
    const name       = document.getElementById('ebk_customer_name').value.trim();
    const phone      = document.getElementById('ebk_phone').value.trim();

    if (!name)    { toastr.warning('আপনার নাম লিখুন'); return; }
    if (!phone)   { toastr.warning('মোবাইল নম্বর লিখুন'); return; }
    if (!document.getElementById('ebk_terms').checked) {              // 👈 নতুন ব্লক
        toastr.warning('অনুগ্রহ করে শর্তাবলীতে সম্মত হোন');
        return;
    }

    const submitBtn = document.getElementById('ebkSubmitBtn');
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> প্রসেস হচ্ছে...';

    getFreshCsrfToken().then(function (freshToken) {

        if (ebkIsFree) {
            $.post("{{ route('ebook.order.store') }}", {
                _token: freshToken,
                product_id: productId,
                customer_name: name,
                phone: phone,
                payment_method: 'free',
            }, function (res) {
                if (res.success) {
                    toastr.success('আপনার বইটি সফলভাবে সংগ্রহ হয়েছে! ডাউনলোড শুরু হচ্ছে...');
                    closeEbookOrderModal();

                    if (res.download_url) {
                        const downloadFrame = document.createElement('iframe');
                        downloadFrame.style.display = 'none';
                        downloadFrame.src = res.download_url;
                        document.body.appendChild(downloadFrame);
                    }

                    setTimeout(function () {
                        window.location.href = '/success/' + res.id;
                    }, 800);
                }
            }).fail(function (xhr) {
                if (xhr.status === 419) {
                    toastr.error('সেশনের মেয়াদ শেষ হয়ে গেছে। পেজটি রিফ্রেশ করে আবার চেষ্টা করুন।');
                } else {
                    toastr.error('কিছু একটা সমস্যা হয়েছে: ' + (xhr.responseJSON?.message || ''));
                }
                submitBtn.disabled = false;
                submitBtn.innerHTML = '<i class="fas fa-lock"></i> ফ্রি সংগ্রহ করুন';
            });
            return;
        }

        // ── PAID ebook (SSL Commerz) — ডেলিভারি নেই, শুধু বইয়ের মূল্য ──
        const price = parseFloat(document.querySelector('.home-buy-now[data-id="' + productId + '"]')?.dataset.price || 0);
        const total = price;

        const formData = {
            _token: freshToken,
            customer_name: name,
            phone: phone,
            payment_method: 'sslcommerz',
            order_type: 'ebook',
            items: JSON.stringify([{ productId: productId, quantity: 1, price: price, name: name }]),
            total: total.toFixed(2),
        };

        const $form = $('<form>', { method: 'POST', action: '{{ route("pay") }}' });
        $.each(formData, (key, val) => { $form.append($('<input>', { type: 'hidden', name: key, value: val })); });
        $('body').append($form);
        $form.submit();
    });
});

/* ══════════════════════════════════════════════════
   ✅ Ebook Preview Modal — এবার page-by-page navigation সহ
   (একটার পর একটা ঠাসাঠাসি scroll না — একবারে একটা page,
   Prev/Next arrow, keyboard arrow key, আর swipe দিয়েও পেজ বদলানো যাবে)
   ══════════════════════════════════════════════════ */

let ebkZoomLevel = 1;
let ebkActiveBlobUrl = null;
let ebkPdfRenderToken = 0; // পুরনো preview এর মাঝপথে render চলাকালীন নতুন preview খুললে পুরনোটা বাতিল করার জন্য
let ebkCurrentPageIndex = 0;
let ebkTotalPages = 0;

function ebkDrawWatermark(ctx, width, height, label) {
    ctx.save();
    ctx.globalAlpha = 0.07;
    ctx.fillStyle = '#0b5fd8';
    ctx.font = 'bold ' + Math.max(18, Math.round(width / 22)) + 'px Arial';
    ctx.textAlign = 'center';
    ctx.translate(width / 2, height / 2);
    ctx.rotate(-Math.PI / 6);
    const stepY = Math.max(90, height / 6);
    const stepX = Math.max(180, width / 3);
    for (let y = -height; y < height; y += stepY) {
        for (let x = -width; x < width; x += stepX) {
            ctx.fillText(label, x, y);
        }
    }
    ctx.restore();
}

function ebkInitPager(total) {
    ebkTotalPages = total;
    ebkCurrentPageIndex = 0;

    const prevBtn = document.getElementById('ebkPagePrev');
    const nextBtn = document.getElementById('ebkPageNext');

    if (prevBtn) prevBtn.style.display = total > 1 ? 'inline-flex' : 'none';
    if (nextBtn) nextBtn.style.display = total > 1 ? 'inline-flex' : 'none';

    ebkShowPage(0);
}

function ebkShowPage(index) {
    if (ebkTotalPages === 0) return;
    ebkCurrentPageIndex = Math.min(Math.max(index, 0), ebkTotalPages - 1);

    const stage = document.getElementById('ebkPageStage');
    if (!stage) return;

    const pages = stage.querySelectorAll('.ebk-pdf-page');
    pages.forEach((el, i) => el.classList.toggle('active', i === ebkCurrentPageIndex));

    const indicator = document.getElementById('ebkPageIndicator');
    if (indicator) indicator.textContent = (ebkCurrentPageIndex + 1) + ' / ' + ebkTotalPages;

    const prevBtn = document.getElementById('ebkPagePrev');
    const nextBtn = document.getElementById('ebkPageNext');
    if (prevBtn) prevBtn.disabled = ebkCurrentPageIndex === 0;
    if (nextBtn) nextBtn.disabled = ebkCurrentPageIndex === ebkTotalPages - 1;

    stage.scrollTop = 0;
}

function ebkNextPage() { ebkShowPage(ebkCurrentPageIndex + 1); }
function ebkPrevPage() { ebkShowPage(ebkCurrentPageIndex - 1); }

async function ebkRenderPdf(arrayBuffer, container, myToken) {
    if (typeof pdfjsLib === 'undefined') {
        throw new Error('pdfjs-not-available');
    }
    pdfjsLib.GlobalWorkerOptions.workerSrc = 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.worker.min.js';

    const pdf = await pdfjsLib.getDocument({ data: arrayBuffer }).promise;
    if (myToken !== ebkPdfRenderToken) return; // ততক্ষণে মোডাল বন্ধ হয়ে গেছে বা অন্য ফাইল খোলা হয়েছে

    container.innerHTML = '';

    const containerWidth = Math.min(container.clientWidth - 24, 760);
    const dpr = Math.max(window.devicePixelRatio || 1, 1.5); // sharp render, zoom করলেও ঝাপসা কম হবে

    for (let pageNum = 1; pageNum <= pdf.numPages; pageNum++) {
        if (myToken !== ebkPdfRenderToken) return;

        const page = await pdf.getPage(pageNum);
        const unscaled = page.getViewport({ scale: 1 });
        const fitScale = containerWidth / unscaled.width;
        const viewport = page.getViewport({ scale: fitScale });

        const pageWrap = document.createElement('div');
        pageWrap.className = 'ebk-pdf-page';

        const canvas = document.createElement('canvas');
        canvas.width = viewport.width * dpr;
        canvas.height = viewport.height * dpr;
        canvas.style.width = viewport.width + 'px';
        canvas.style.height = viewport.height + 'px';
        canvas.dataset.baseWidth = viewport.width;
        canvas.dataset.baseHeight = viewport.height;

        const ctx = canvas.getContext('2d');
        ctx.scale(dpr, dpr);

        pageWrap.appendChild(canvas);
        container.appendChild(pageWrap);

        await page.render({ canvasContext: ctx, viewport }).promise;
        if (myToken !== ebkPdfRenderToken) return;

        ebkDrawWatermark(ctx, viewport.width, viewport.height, 'PREVIEW ONLY');

        const pageLabel = document.createElement('div');
        pageLabel.className = 'ebk-pdf-page-num';
        pageLabel.textContent = pageNum + ' / ' + pdf.numPages;
        pageWrap.appendChild(pageLabel);
    }

    if (myToken !== ebkPdfRenderToken) return;
    ebkInitPager(pdf.numPages);
}

function ebkRenderImage(blob, container, name) {
    const url = URL.createObjectURL(blob);
    ebkActiveBlobUrl = url;

    const pageWrap = document.createElement('div');
    pageWrap.className = 'ebk-pdf-page';

    const img = document.createElement('img');
    img.src = url;
    img.alt = name;
    img.className = 'ebk-preview-image';
    img.draggable = false;

    pageWrap.appendChild(img);
    container.innerHTML = '';
    container.appendChild(pageWrap);

    ebkInitPager(1);
}

function ebkApplyZoom(delta) {
    ebkZoomLevel = Math.min(2, Math.max(0.6, +(ebkZoomLevel + delta).toFixed(2)));
    const zoomLabel = document.getElementById('ebkZoomLevel');
    if (zoomLabel) zoomLabel.textContent = Math.round(ebkZoomLevel * 100) + '%';

    document.querySelectorAll('#ebkPageStage canvas').forEach(function (canvas) {
        const baseWidth = parseFloat(canvas.dataset.baseWidth);
        const baseHeight = parseFloat(canvas.dataset.baseHeight);
        if (baseWidth && baseHeight) {
            canvas.style.width = (baseWidth * ebkZoomLevel) + 'px';
            canvas.style.height = (baseHeight * ebkZoomLevel) + 'px';
        }
    });
}

async function openEbookPreviewModal(name, previewUrl) {
    const overlay = document.getElementById('ebookPreviewOverlay');
    const body = document.getElementById('ebkPreviewBody');
    document.getElementById('ebkPreviewTitle').innerHTML = '<i class="fas fa-book-open me-2"></i>' + name;

    // আগের কোনো blob URL থাকলে মেমরি থেকে ছেড়ে দেওয়া হচ্ছে
    if (ebkActiveBlobUrl) {
        URL.revokeObjectURL(ebkActiveBlobUrl);
        ebkActiveBlobUrl = null;
    }
    ebkZoomLevel = 1;
    ebkCurrentPageIndex = 0;
    ebkTotalPages = 0;
    const myToken = ++ebkPdfRenderToken;

    if (!previewUrl) {
        body.innerHTML = `
            <div class="ebk-preview-empty">
                <i class="fas fa-circle-info fa-2x mb-2 d-block"></i>
                এই বইয়ের জন্য কোনো প্রিভিউ যোগ করা হয়নি।
            </div>`;
        overlay.classList.add('active');
        document.body.style.overflow = 'hidden';
        return;
    }

    // toolbar + page-viewer বসানো হচ্ছে
    body.innerHTML = `
        <div class="ebk-pdf-toolbar">
            <div class="ebk-pdf-toolbar-left">
                <button type="button" class="ebk-pdf-btn" id="ebkZoomOut" title="ছোট করুন"><i class="fas fa-minus"></i></button>
                <span id="ebkZoomLevel" class="ebk-pdf-zoom-level">100%</span>
                <button type="button" class="ebk-pdf-btn" id="ebkZoomIn" title="বড় করুন"><i class="fas fa-plus"></i></button>
            </div>
            <div class="ebk-pdf-toolbar-right">
                <span id="ebkPageIndicator" class="ebk-pdf-page-indicator"></span>
            </div>
        </div>
        <div class="ebk-pdf-viewer" id="ebkPdfViewer" oncontextmenu="return false;">
            <button type="button" class="ebk-pdf-nav-arrow ebk-pdf-nav-prev" id="ebkPagePrev" aria-label="আগের পৃষ্ঠা" style="display:none;">
                <i class="fas fa-chevron-left"></i>
            </button>
            <div class="ebk-pdf-page-stage" id="ebkPageStage">
                <div class="ebk-preview-loading">
                    <i class="fas fa-spinner fa-spin"></i> লোড হচ্ছে...
                </div>
            </div>
            <button type="button" class="ebk-pdf-nav-arrow ebk-pdf-nav-next" id="ebkPageNext" aria-label="পরের পৃষ্ঠা" style="display:none;">
                <i class="fas fa-chevron-right"></i>
            </button>
        </div>
    `;

    overlay.classList.add('active');
    document.body.style.overflow = 'hidden';

    document.getElementById('ebkZoomIn').addEventListener('click', () => ebkApplyZoom(0.15));
    document.getElementById('ebkZoomOut').addEventListener('click', () => ebkApplyZoom(-0.15));
    document.getElementById('ebkPagePrev').addEventListener('click', ebkPrevPage);
    document.getElementById('ebkPageNext').addEventListener('click', ebkNextPage);

    // ── swipe দিয়ে পেজ বদলানো (মোবাইলের জন্য) ──
    const viewerEl = document.getElementById('ebkPdfViewer');
    let ebkTouchStartX = 0;
    viewerEl.addEventListener('touchstart', function (e) {
        ebkTouchStartX = e.touches[0].clientX;
    }, { passive: true });
    viewerEl.addEventListener('touchend', function (e) {
        const deltaX = e.changedTouches[0].clientX - ebkTouchStartX;
        if (Math.abs(deltaX) < 50) return; // ছোট swipe ignore
        if (deltaX < 0) ebkNextPage(); else ebkPrevPage();
    }, { passive: true });

    const stageEl = document.getElementById('ebkPageStage');

    try {
        const res = await fetch(previewUrl, { credentials: 'same-origin' });
        if (!res.ok) throw new Error('fetch-failed');

        const contentType = (res.headers.get('Content-Type') || '').toLowerCase();
        const blob = await res.blob();

        if (myToken !== ebkPdfRenderToken) return; // ততক্ষণে অন্য preview খোলা হয়ে গেছে

        if (contentType.includes('pdf')) {
            const arrayBuffer = await blob.arrayBuffer();
            await ebkRenderPdf(arrayBuffer, stageEl, myToken);
        } else if (contentType.startsWith('image/')) {
            ebkRenderImage(blob, stageEl, name);
        } else {
            // অজানা ফাইল টাইপ — শেষ ভরসা হিসেবে সরাসরি ব্রাউজারের viewer দেখানো হচ্ছে
            const blobUrl = URL.createObjectURL(blob);
            ebkActiveBlobUrl = blobUrl;
            stageEl.innerHTML = `<iframe src="${blobUrl}" class="ebk-pdf-fallback-iframe" title="Preview"></iframe>`;
        }
    } catch (err) {
        console.error('Ebook preview error:', err);
        if (myToken === ebkPdfRenderToken) {
            stageEl.innerHTML = `
                <div class="ebk-preview-empty">
                    <i class="fas fa-triangle-exclamation fa-2x mb-2 d-block"></i>
                    প্রিভিউ লোড করা যায়নি। একটু পর আবার চেষ্টা করো।
                </div>`;
        }
    }
}

function closeEbookPreviewModal() {
    const overlay = document.getElementById('ebookPreviewOverlay');
    overlay.classList.remove('active');
    document.body.style.overflow = '';

    // render চলাকালীন বন্ধ করলে বাকি pages আর render হবে না
    ebkPdfRenderToken++;
    ebkCurrentPageIndex = 0;
    ebkTotalPages = 0;

    if (ebkActiveBlobUrl) {
        URL.revokeObjectURL(ebkActiveBlobUrl);
        ebkActiveBlobUrl = null;
    }

    document.getElementById('ebkPreviewBody').innerHTML = '';
}

document.getElementById('ebookPreviewOverlay').addEventListener('click', function (e) {
    if (e.target === this) closeEbookPreviewModal();
});

document.addEventListener('contextmenu', function (e) {
    if (document.getElementById('ebookPreviewOverlay').classList.contains('active')) {
        e.preventDefault();
    }
});
document.addEventListener('keydown', function (e) {
    if (!document.getElementById('ebookPreviewOverlay').classList.contains('active')) return;
    if (e.key === 'F12') e.preventDefault();
    if (e.ctrlKey && ['s', 'p', 'u'].includes(e.key.toLowerCase())) e.preventDefault();
    if (e.ctrlKey && e.shiftKey && ['I', 'J', 'C'].includes(e.key)) e.preventDefault();
    if (e.key === 'Escape') closeEbookPreviewModal();
    if (e.key === 'ArrowRight') ebkNextPage();
    if (e.key === 'ArrowLeft') ebkPrevPage();
});
</script>
@endsection