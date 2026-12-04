@extends('layouts.app')

@section('title', 'শপ – গণিত শিক্ষা উপকরণ')

@section('meta_description', 'গণিত শেখার জন্য প্রয়োজনীয় বই, ক্যালকুলেটর, গাইড ও শিক্ষা উপকরণ কিনুন আমাদের শপ থেকে — দ্রুত ডেলিভারি ও নির্ভরযোগ্য পণ্য সরাসরি বাড়িতে পৌঁছে দিই।')

@section('meta_keywords', 'গণিত শিক্ষা উপকরণ, ম্যাথ ক্যালকুলেটর, গণিত বই কেনা, অনলাইন শপ বাংলাদেশ, শিক্ষা সামগ্রী')

@section('content')
<style>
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

@php
    $shopSchemaItems = $categoryProducts
        ->flatMap(fn($cat) => $cat->products)
        ->unique('id')
        ->take(30)
        ->values();
@endphp

<script type="application/ld+json">
{
    "@@context": "https://schema.org",
    "@type": "CollectionPage",
    "name": "শপ",
    "url": {!! json_encode(url()->current()) !!},
    "isPartOf": {
        "@type": "WebSite",
        "name": {!! json_encode($setting->company_name ?? config('app.name')) !!},
        "url": {!! json_encode(url('/')) !!}
    },
    "mainEntity": {
        "@type": "ItemList",
        "itemListElement": [
            @foreach ($shopSchemaItems as $index => $item)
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


<!-- shop category slider section -->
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
          <button class="ebkcat-nav-btn" type="button" data-dir="prev" aria-label="আগের পণ্য দেখুন">
            <svg viewBox="0 0 24 24" fill="none" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
              <polyline points="15 18 9 12 15 6" />
            </svg>
          </button>
          <button class="ebkcat-nav-btn" type="button" data-dir="next" aria-label="পরের পণ্য দেখুন">
            <svg viewBox="0 0 24 24" fill="none" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
              <polyline points="9 18 15 12 9 6" />
            </svg>
          </button>
        </div>
      </div>

     <div class="ebkcat-track" id="ebookTrack" tabindex="0" aria-label="শপ ক্যাটাগরি তালিকা, স্লাইড করে দেখুন">

        @php
            $ebkColors = ['#8b5cf6', '#0f7a4a', '#2563eb', '#e0389f', '#c2410c', '#0f9b8e'];
        @endphp

        @foreach($shopcategories as $shop)
        <article class="ebkcat-card ebkcat-card--navy">
            <div class="ebkcat-cover">
                    <a href="{{ route('products', ['category' => $shop->id, 'type' => 'shop']) }}">
                    <img class="ebkcat-mockup"
                        src="{{ Storage::url($shop->image) }}"
                        alt="{{ $shop->name }}" loading="lazy">
                    </a>
                </div>
                <div class="ebkcat-bottom-bar" style="background: {{ $ebkColors[$loop->index % count($ebkColors)] }};">
                    <a href="{{ route('products', ['category' => $shop->id, 'type' => 'shop']) }}">
                    <span>{{ $shop->name }}</span>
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
            <h2 class="deals-title mb-0">নতুন পণ্য</h2>
            <a href="{{ route('products', ['type' => 'shop', 'new' => 1]) }}" class="btn deals-btn-seeall">আরও দেখুন</a>
        </div>

        <div class="deals-slider">
            <div class="deals-track" id="dealsTrack">

                @forelse($is_new as $item)
                @php
                    $discountPercent = ($item->regular_price > $item->sale_price && $item->regular_price > 0)
                        ? round((($item->regular_price - $item->sale_price) / $item->regular_price) * 100)
                        : 0;
                @endphp
                <div class="deals-slide">
                    <div class="product-card h-100">
                        <div class="product-media">
                            <img src="{{ $item->featured_image_1 ? Storage::url($item->featured_image_1) : 'https://via.placeholder.com/500x500/e5e7eb/6b7280?text=Product' }}"
                                alt="{{ $item->name }}" class="product-img product-img--main">
                            <img src="{{ $item->featured_image_2 ? Storage::url($item->featured_image_2) : ($item->featured_image_1 ? Storage::url($item->featured_image_1) : 'https://via.placeholder.com/500x500/e5e7eb/6b7280?text=Product') }}"
                                alt="{{ $item->name }}" class="product-img product-img--hover">

                            @if($discountPercent > 0)
                            <span class="discount-badge">
                                <strong>{{ $discountPercent }}%</strong>
                                <small>ছাড়</small>
                            </span>
                            @endif
                        </div>
                        <div class="product-body">
                            <h3 class="product-title">{{ $item->name }}</h3>
                            <div class="product-price">
                                @if($item->regular_price > $item->sale_price)
                                <span class="price-old">{{ currency() }} {{ number_format($item->regular_price, 0) }}</span>
                                @endif
                                <span class="price-new">{{ currency() }} {{ number_format($item->sale_price, 0) }}</span>
                            </div>
                            <button type="button" class="btn add-to-bag-btn home-buy-now"
                                data-id="{{ $item->id }}"
                                data-name="{{ $item->name }}"
                                data-price="{{ $item->sale_price }}"
                                data-image="{{ $item->featured_image_1 ? Storage::url($item->featured_image_1) : '' }}"
                                onclick="openShopOrderModal(this)">
                                <span>অর্ডার করুন</span>
                            </button>
                        </div>
                    </div>
                </div>
                @empty
                <p class="text-muted px-3">কোনো নতুন পণ্য পাওয়া যায়নি।</p>
                @endforelse

            </div>
        </div>

    </div>
</section>


<!-- ══════════ Shop Order Modal ══════════ -->
<div class="ebk-modal-overlay" id="shopOrderOverlay">
    <div class="ebk-modal">
        <button type="button" class="ebk-modal-close" onclick="closeShopOrderModal()">
            <i class="fas fa-times"></i>
        </button>

        <div class="ebk-modal-header">
            <img id="shopModalImage" src="" alt="" class="ebk-modal-cover">
            <div>
                <h5 id="shopModalName" class="mb-1"></h5>
                <div id="shopModalPriceWrap"></div>
            </div>
        </div>

        <form id="shopOrderForm" class="ebk-modal-body">
            <input type="hidden" id="shop_product_id" name="product_id">

            <div class="ebk-field">
                <label>আপনার নাম <span class="text-danger">*</span></label>
                <input type="text" id="shop_customer_name" class="ebk-input" placeholder="আপনার পুরো নাম" required>
            </div>

            <div class="ebk-field">
                <label>মোবাইল নম্বর <span class="text-danger">*</span></label>
                <input type="tel" id="shop_phone" class="ebk-input" placeholder="01XXXXXXXXX" required>
            </div>

            <div class="ebk-field">
                <label>ঠিকানা <span class="text-danger">*</span></label>
                <input type="text" id="shop_address" class="ebk-input" placeholder="আপনার সম্পূর্ণ ঠিকানা" required>
            </div>
            
            <div class="ebk-field" id="shop_delivery_area_wrap" style="display:none;">
                <label>ডেলিভারি এরিয়া <span class="text-danger">*</span></label>
                <select id="shop_delivery_area" class="ebk-input">
                    <option value="" selected disabled>-- এরিয়া নির্বাচন করুন --</option>
                    @foreach($shiping as $area)
                    <option value="{{ $area->text }}|{{ $area->amount }}">
                        {{ $area->text }} — {{ currency() }}{{ number_format($area->amount, 0) }}
                    </option>
                    @endforeach
                </select>
            </div>

           <div class="ebk-field">
                <label>পেমেন্ট মেথড <span class="text-danger">*</span></label>
                <div class="ebk-pay-grid">
                    <div class="ebk-pay-opt sel" data-method="cod" onclick="shopSelectPayment('cod', this)">
                        <i class="fas fa-money-bill-wave"></i>
                        <span>ক্যাশ অন ডেলিভারি</span>
                    </div>
                    <div class="ebk-pay-opt" data-method="sslcommerz" onclick="shopSelectPayment('sslcommerz', this)">
                        <i class="fas fa-credit-card"></i>
                        <span>Card / Online (SSL)</span>
                    </div>
                </div>
            </div>
            
        <div class="ebk-field" style="display:flex; align-items:flex-start; gap:8px; margin-top:4px;">
            <input type="checkbox" id="shop_terms" style="margin-top:3px; width:16px; height:16px; flex-shrink:0; accent-color:#7c3aed;">
            <label for="shop_terms" style="font-size:12.5px; color:#64748b; line-height:1.6; cursor:pointer; margin:0;">
                আমি
                <a href="{{ route('warranty-policy') }}" target="_blank" style="color:#7c3aed; font-weight:600;">শর্তাবলী</a>,
                <a href="{{ route('refund-policy') }}" target="_blank" style="color:#7c3aed; font-weight:600;">রিফান্ড নীতি</a> এবং
                <a href="{{ route('privacy-policy') }}" target="_blank" style="color:#7c3aed; font-weight:600;">গোপনীয়তা নীতি</a>-তে সম্মত।
            </label>
        </div>

        <div class="ebk-summary">
            <div class="ebk-summary-row">
                <span>পণ্যের মূল্য</span>
                <span id="shop_sum_price">৳0</span>
            </div>
            <div class="ebk-summary-row" id="shop_sum_delivery_row" style="display:none;">
                <span>ডেলিভারি চার্জ</span>
                <span id="shop_sum_delivery">৳0</span>
            </div>
            <div class="ebk-summary-row total">
                <span>সর্বমোট</span>
                <span id="shop_sum_total">৳0</span>
            </div>
        </div>

            <button type="submit" id="shopSubmitBtn" class="ebk-submit-btn">
                <i class="fas fa-lock"></i> <span id="shopSubmitBtnText">অর্ডার নিশ্চিত করুন</span>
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


<!-- ══════════ Category-wise Shop Products ══════════ -->
@foreach($categoryProducts as $category)
<section class="deals-section">
    <div class="container deals-container">

        <div class="deals-header d-flex align-items-center justify-content-between mb-4">
            <h2 class="deals-title mb-0">{{ $category->name }}</h2>
            <a href="{{ route('products', ['category' => $category->id, 'type' => 'shop']) }}" class="btn deals-btn-seeall">আরও দেখুন</a>
        </div>

        <div class="row row-cols-2 row-cols-lg-4 g-2">

            @foreach($category->products as $item)
            @php
                $discountPercent = ($item->regular_price > $item->sale_price && $item->regular_price > 0)
                    ? round((($item->regular_price - $item->sale_price) / $item->regular_price) * 100)
                    : 0;
            @endphp
            <div class="col">
                <div class="product-card h-100">
                    <div class="product-media">
                        <img src="{{ $item->featured_image_1 ? Storage::url($item->featured_image_1) : 'https://via.placeholder.com/500x500/e5e7eb/6b7280?text=Product' }}"
                            alt="{{ $item->name }}" class="product-img product-img--main">
                        <img src="{{ $item->featured_image_2 ? Storage::url($item->featured_image_2) : ($item->featured_image_1 ? Storage::url($item->featured_image_1) : 'https://via.placeholder.com/500x500/e5e7eb/6b7280?text=Product') }}"
                            alt="{{ $item->name }}" class="product-img product-img--hover">

                        @if($discountPercent > 0)
                        <span class="discount-badge">
                            <strong>{{ $discountPercent }}%</strong>
                            <small>ছাড়</small>
                        </span>
                        @endif
                    </div>
                    <div class="product-body">
                        <h3 class="product-title">{{ $item->name }}</h3>
                        <div class="product-price">
                            @if($item->regular_price > $item->sale_price)
                            <span class="price-old">{{ currency() }} {{ number_format($item->regular_price, 0) }}</span>
                            @endif
                            <span class="price-new">{{ currency() }} {{ number_format($item->sale_price, 0) }}</span>
                        </div>
                        <button type="button" class="btn add-to-bag-btn home-buy-now"
                            data-id="{{ $item->id }}"
                            data-name="{{ $item->name }}"
                            data-price="{{ $item->sale_price }}"
                            data-image="{{ $item->featured_image_1 ? Storage::url($item->featured_image_1) : '' }}"
                            onclick="openShopOrderModal(this)">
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

@section('script')

@php
    $shopUserData = auth()->check() ? [
        'name'    => auth()->user()->name,
        'phone'   => auth()->user()->phone,
        'address' => auth()->user()->address,
    ] : null;
@endphp
<script>
   const shopUserData = @json($shopUserData);
let shopIsLoggedIn = @json(auth()->check());
let shopSelectedPayment = 'cod';
let shopCurrentPrice = 0;
let shopCurrentDelivery = 0;

function openShopOrderModal(btn) {
    if (!shopIsLoggedIn) {
        openLoginRequiredModal();
        return;
    }

    const id    = btn.dataset.id;
    const name  = btn.dataset.name;
    const price = parseFloat(btn.dataset.price);
    const image = btn.dataset.image;

    shopCurrentPrice = price;
    shopCurrentDelivery = 0;
    shopSelectedPayment = 'cod';

    document.getElementById('shop_product_id').value = id;
    document.getElementById('shopModalImage').src = image || 'https://via.placeholder.com/64x64/e5e7eb/6b7280?text=Product';
    document.getElementById('shopModalName').textContent = name;
    document.getElementById('shopModalPriceWrap').innerHTML = `<span style="color:#7c3aed;font-weight:800;">৳${price.toFixed(0)}</span>`;

    document.querySelectorAll('#shopOrderForm .ebk-pay-opt').forEach(o => o.classList.remove('sel'));
    document.querySelector('#shopOrderForm .ebk-pay-opt[data-method="cod"]').classList.add('sel');

    document.getElementById('shop_customer_name').value = shopUserData?.name || '';
    document.getElementById('shop_phone').value = shopUserData?.phone || '';
    document.getElementById('shop_address').value = shopUserData?.address || '';
    document.getElementById('shop_delivery_area').selectedIndex = 0;
    document.getElementById('shop_terms').checked = false;

    // COD default → delivery area field dekhabe
    document.getElementById('shop_delivery_area_wrap').style.display = 'block';
    document.getElementById('shop_delivery_area').required = true;
    

    shopUpdateSummary(price, 0);

    document.getElementById('shopOrderOverlay').classList.add('active');
    document.body.style.overflow = 'hidden';
}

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

function closeShopOrderModal() {
    document.getElementById('shopOrderOverlay').classList.remove('active');
    document.body.style.overflow = '';
}

document.getElementById('shopOrderOverlay').addEventListener('click', function (e) {
    if (e.target === this) closeShopOrderModal();
});

function shopUpdateSummary(price, delivery) {
    document.getElementById('shop_sum_price').textContent = '৳' + price.toFixed(0);
    document.getElementById('shop_sum_delivery').textContent = '৳' + delivery.toFixed(0);
    document.getElementById('shop_sum_total').textContent = '৳' + (price + delivery).toFixed(0);

    const deliveryRow = document.getElementById('shop_sum_delivery_row');
    deliveryRow.style.display = shopSelectedPayment === 'cod' ? 'flex' : 'none';
}

document.getElementById('shop_delivery_area').addEventListener('change', function () {
    shopCurrentDelivery = parseFloat(this.value.split('|')[1]) || 0;
    shopUpdateSummary(shopCurrentPrice, shopCurrentDelivery);
});

window.shopSelectPayment = function (method, el) {
    shopSelectedPayment = method;
    document.querySelectorAll('#shopOrderForm .ebk-pay-opt').forEach(o => o.classList.remove('sel'));
    el.classList.add('sel');

    const areaWrap = document.getElementById('shop_delivery_area_wrap');
    const areaSelect = document.getElementById('shop_delivery_area');

    if (method === 'cod') {
        areaWrap.style.display = 'block';
        areaSelect.required = true;
    } else {
        areaWrap.style.display = 'none';
        areaSelect.required = false;
        areaSelect.selectedIndex = 0;
        shopCurrentDelivery = 0;
    }

    shopUpdateSummary(shopCurrentPrice, shopSelectedPayment === 'cod' ? shopCurrentDelivery : 0);
};

document.getElementById('shopOrderForm').addEventListener('submit', function (e) {
    e.preventDefault();

    const productId = document.getElementById('shop_product_id').value;
    const name       = document.getElementById('shop_customer_name').value.trim();
    const phone      = document.getElementById('shop_phone').value.trim();
    const address    = document.getElementById('shop_address').value.trim();
    const areaVal    = document.getElementById('shop_delivery_area').value;

    if (!name)    { toastr.warning('আপনার নাম লিখুন'); return; }
    if (!phone)   { toastr.warning('মোবাইল নম্বর লিখুন'); return; }
    if (!address) { toastr.warning('ঠিকানা লিখুন'); return; }
    if (!document.getElementById('shop_terms').checked) {                 // 👈 নতুন ব্লক
        toastr.warning('অনুগ্রহ করে শর্তাবলীতে সম্মত হোন');
        return;
    }
    if (shopSelectedPayment === 'cod' && !areaVal) {
        toastr.warning('ডেলিভারি এরিয়া নির্বাচন করুন');
        return;
    }

    const area           = shopSelectedPayment === 'cod' ? areaVal.split('|')[0] : '';
    const deliveryCharge = shopSelectedPayment === 'cod' ? (parseFloat(areaVal.split('|')[1]) || 0) : 0;
    const total          = shopCurrentPrice + deliveryCharge;

    const submitBtn = document.getElementById('shopSubmitBtn');
    submitBtn.disabled = true;

    const items = [{
        productId: productId,
        quantity: 1,
        price: shopCurrentPrice,
    }];

    // ── Cash on Delivery ──
    if (shopSelectedPayment === 'cod') {
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> প্রসেস হচ্ছে...';

        $.post("{{ route('order.store') }}", {
            _token: '{{ csrf_token() }}',
            customer_name: name,
            phone: phone,
            address: address,
            delivery_area: area,
            delivery_charge: deliveryCharge,
            payment_method: 'cod',
            items: items,
            total: total.toFixed(2),
        }, function (res) {
            if (res.success) {
                toastr.success('আপনার অর্ডারটি সফলভাবে সম্পন্ন হয়েছে!');
                closeShopOrderModal();
                window.location.href = '/success/' + res.id;
            }
        }).fail(function (xhr) {
            toastr.error('কিছু একটা সমস্যা হয়েছে: ' + (xhr.responseJSON?.message || ''));
            submitBtn.disabled = false;
            submitBtn.innerHTML = '<i class="fas fa-lock"></i> অর্ডার নিশ্চিত করুন';
        });
        return;
    }

    // ── SSLCommerz ──
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Redirecting...';

    const formData = {
        _token: '{{ csrf_token() }}',
        customer_name: name,
        phone: phone,
        address: address,
        payment_method: 'sslcommerz',
        order_type: 'shop',
        items: JSON.stringify(items),
        total: total.toFixed(2),
    };

    const $form = $('<form>', { method: 'POST', action: '{{ route("pay") }}' });
    $.each(formData, (key, val) => { $form.append($('<input>', { type: 'hidden', name: key, value: val })); });
    $('body').append($form);
    $form.submit();
});

function trackProductClick(productId, productName, price, listName) {
    window.dataLayer = window.dataLayer || [];
    window.dataLayer.push({ ecommerce: null });
    window.dataLayer.push({
        event     : 'select_item',
        page_type : 'listing',
        ecommerce : {
            item_list_name : listName,
            currency       : 'BDT',
            items          : [{
                item_id        : String(productId),
                item_name      : productName,
                item_list_name : listName,
                price          : price,
                quantity       : 1
            }]
        }
    });
    fbq('trackCustom', 'ProductClick', {
        content_ids  : [String(productId)],
        content_name : productName,
        content_type : 'product',
        value        : price,
        currency     : 'BDT',
        list_name    : listName
    });
}
</script>
@endsection