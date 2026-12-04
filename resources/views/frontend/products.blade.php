@extends('layouts.app')
@section('title', \App\Helpers\TranslateHelper::translate('Products'))
@section('content')

@php
    $maxPrice  = \App\Models\Product::where('status', 1)->max('regular_price') ?? 1000;
    $filterMin = request('price_min', 0);
    $filterMax = request('price_max', $maxPrice);
@endphp

<style>
    :root {
        --brand-blue: #2563eb;
        --brand-purple: #7c3aed;
        --brand-gradient: linear-gradient(135deg, #2563eb 0%, #7c3aed 100%);
        --brand-dark: #1f2937;
        --brand-muted: #6b7280;
    }

    body { background: linear-gradient(160deg, #f3f6ff 0%, #f8f5ff 45%, #fdf6fa 100%); }

    * { font-family: 'Hind Siliguri', 'Noto Sans Bengali', sans-serif; }

    /* ── Sidebar ─────────────────────────────────────── */
    .sidebar-section {
        background: #fff;
        border-radius: 20px;
        box-shadow: 0 4px 16px rgba(99,102,241,.06);
        padding: 18px;
        margin-bottom: 16px;
        border: 1px solid #eef0fb;
    }
    .sidebar-section__title {
        font-size: .85rem;
        font-weight: 800;
        color: var(--brand-dark);
        display: flex;
        align-items: center;
        justify-content: space-between;
        cursor: pointer;
        padding-bottom: 10px;
        border-bottom: 1px dashed #e5e7ff;
        margin-bottom: 12px;
        user-select: none;
    }
    .sidebar-section__title i {
        color: #9ca3af;
        font-size: .75rem;
        transition: transform .2s ease;
    }
    .sidebar-section__title i.rotate-180 { transform: rotate(180deg); }

    .form-check-input:checked {
        background-color: var(--brand-blue);
        border-color: var(--brand-blue);
    }
    .form-check-input:focus {
        box-shadow: 0 0 0 .2rem rgba(37,99,235,.15);
        border-color: var(--brand-blue);
    }
    .form-check-label { font-size: .875rem; color: #4b5563; cursor: pointer; }
    .form-check:hover .form-check-label { color: var(--brand-blue); }

    .btn-brand {
        background: var(--brand-gradient);
        color: #fff;
        border: none;
        font-weight: 700;
        font-size: .82rem;
        box-shadow: 0 8px 20px rgba(37,99,235,.25);
        transition: transform .18s ease, box-shadow .18s ease;
    }
    .btn-brand:hover {
        color: #fff;
        transform: translateY(-2px);
        box-shadow: 0 12px 26px rgba(37,99,235,.32);
    }

    .price-box {
        background: #f4f6ff;
        border: 1px solid #e5e7ff;
        font-size: .78rem;
        color: var(--brand-blue);
        padding: 4px 10px;
        border-radius: 8px;
        font-weight: 700;
    }

    #sliderTrack { position: relative; height: 6px; background: #eee; border-radius: 50px; margin: 10px 0 18px; }
    #sliderRange { position: absolute; height: 6px; background: var(--brand-gradient); border-radius: 50px; }
    #sliderTrack input[type="range"] { position: absolute; width: 100%; height: 6px; top: 0; opacity: 0; cursor: pointer; }

    .cat-link {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 9px 6px;
        font-size: .875rem;
        color: #4b5563;
        text-decoration: none;
        flex: 1;
        border-radius: 12px;
        transition: all .2s ease;
    }
    .cat-link:hover { color: var(--brand-blue); background: #f4f6ff; }
    .cat-link.active { color: var(--brand-blue); font-weight: 700; background: #eef2ff; }

    .cat-icon-wrap {
        width: 24px;
        height: 24px;
        border-radius: 50%;
        background: linear-gradient(135deg, #dbeafe, #ede9fe);
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    .cat-icon-wrap i { font-size: 9px; color: var(--brand-blue); }

    .subcat-toggle-btn {
        border: none;
        background: transparent;
        color: #9ca3af;
        padding: 6px;
        transition: color .2s ease, transform .2s ease;
    }
    .subcat-toggle-btn:hover { color: var(--brand-blue); }
    .subcat-toggle-btn i.rotate-90 { transform: rotate(90deg); }

    .subcat-list {
        margin-left: 26px;
        padding-left: 12px;
        border-left: 2px dashed #e5e7ff;
    }
    .subcat-list a {
        display: block;
        padding: 6px 8px;
        font-size: .8rem;
        color: #6b7280;
        text-decoration: none;
        border-radius: 8px;
        transition: color .2s ease;
    }
    .subcat-list a:hover { color: var(--brand-blue); background: #f4f6ff; }
    .subcat-list a.active { color: var(--brand-blue); font-weight: 700; }

    /* ── Breadcrumb ──────────────────────────────────── */
    .breadcrumb-box {
        background: #fff;
        border-radius: 18px;
        padding: 14px 18px;
        margin-bottom: 22px;
        box-shadow: 0 4px 16px rgba(99,102,241,.06);
        border: 1px solid #eef0fb;
    }
    .breadcrumb-box a { color: #6b7280; text-decoration: none; font-weight: 600; font-size: .8rem; }
    .breadcrumb-box a:hover { color: var(--brand-blue); }
    .breadcrumb-box .current { color: var(--brand-blue); font-weight: 700; font-size: .8rem; }
    .breadcrumb-box .sep { font-size: 9px; color: #d1d5db; }
    .item-count-badge {
        background: var(--brand-gradient);
        color: #fff;
        font-size: .68rem;
        font-weight: 700;
        padding: 3px 11px;
        border-radius: 50px;
    }

    .empty-state {
        background: #fff;
        border-radius: 20px;
        padding: 70px 20px;
        text-align: center;
        border: 1px solid #eef0fb;
        box-shadow: 0 4px 16px rgba(99,102,241,.06);
    }
    .empty-state i { font-size: 3.4rem; color: #dbeafe; margin-bottom: 14px; }
    .empty-state a { color: var(--brand-blue); font-weight: 700; text-decoration: none; }
    .empty-state a:hover { text-decoration: underline; }

    .page-heading-icon {
        width: 42px;
        height: 42px;
        border-radius: 14px;
        background: var(--brand-gradient);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.15rem;
        flex-shrink: 0;
        box-shadow: 0 8px 18px rgba(37,99,235,.25);
    }

    #mobileFilterToggle {
        background: var(--brand-gradient) !important;
        border-radius: 50px !important;
        box-shadow: 0 8px 18px rgba(37,99,235,.25);
    }

    /* ── Ebook Order Modal ── */
    .ebk-modal-overlay {
        position: fixed; inset: 0; background: rgba(15,15,20,.55);
        display: none; align-items: center; justify-content: center;
        z-index: 2000; padding: 16px; backdrop-filter: blur(2px);
    }
    .ebk-modal-overlay.active { display: flex; }
    .ebk-modal {
        background: #fff; border-radius: 20px; width: 100%; max-width: 460px;
        max-height: 90vh; overflow-y: auto; position: relative;
        box-shadow: 0 24px 60px rgba(0,0,0,.25);
    }
    .ebk-modal-close {
        position: absolute; top: 14px; right: 14px; width: 34px; height: 34px;
        border-radius: 50%; border: none; background: #f3f4f6; color: #374151;
        display: flex; align-items: center; justify-content: center; cursor: pointer; z-index: 5;
    }
    .ebk-modal-close:hover { background: #e5e7eb; }
    .ebk-modal-header {
        display: flex; gap: 14px; align-items: center; padding: 22px 22px 16px;
        border-bottom: 1px solid #f0f0f0;
    }
    .ebk-modal-cover { width: 64px; height: 64px; object-fit: cover; border-radius: 12px; flex-shrink: 0; background: #f3f4f6; }
    .ebk-modal-header h5 { font-weight: 700; font-size: 1rem; color: #111827; }
    .ebk-modal-body { padding: 18px 22px 24px; }
    .ebk-field { margin-bottom: 14px; }
    .ebk-field label { display: block; font-size: .82rem; font-weight: 700; color: #374151; margin-bottom: 5px; }
    .ebk-input {
        width: 100%; padding: 10px 13px; border: 1.5px solid #e5e7eb; border-radius: 10px;
        font-size: .9rem; outline: none; transition: all .15s ease;
    }
    .ebk-input:focus { border-color: #2563eb; box-shadow: 0 0 0 3px rgba(37,99,235,.1); }
    .ebk-pay-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 8px; }
    .ebk-pay-grid.single { grid-template-columns: 1fr; }
    .ebk-pay-opt {
        border: 1.5px solid #e5e7eb; border-radius: 10px; padding: 10px; text-align: center;
        cursor: pointer; font-size: .8rem; font-weight: 600; color: #374151;
        display: flex; flex-direction: column; align-items: center; gap: 4px; transition: all .15s ease;
    }
    .ebk-pay-opt.sel { border-color: #2563eb; background: #eff6ff; color: #2563eb; }
    .ebk-summary { background: #f9fafb; border-radius: 12px; padding: 14px; margin: 14px 0; }
    .ebk-summary-row { display: flex; justify-content: space-between; font-size: .85rem; color: #6b7280; margin-bottom: 6px; }
    .ebk-summary-row.total { border-top: 1px dashed #e5e7eb; padding-top: 8px; margin-top: 4px; font-weight: 800; color: #111827; font-size: .95rem; }
    .ebk-free-note {
        display: flex; align-items: center; gap: 10px; background: #f0fdf4; border: 1px solid #bbf7d0;
        color: #166534; border-radius: 12px; padding: 12px 14px; font-size: .85rem; margin: 14px 0;
    }
    .ebk-submit-btn {
        width: 100%; background: linear-gradient(135deg, #2563eb, #7c3aed); color: #fff; border: none;
        padding: 13px; border-radius: 50px; font-weight: 700; font-size: .95rem; cursor: pointer;
        display: flex; align-items: center; justify-content: center; gap: 8px;
        box-shadow: 0 10px 24px rgba(37,99,235,.28); transition: transform .15s ease;
    }
    .ebk-submit-btn:hover { transform: translateY(-2px); }
    .ebk-submit-btn:disabled { opacity: .6; cursor: not-allowed; transform: none; }
    .ebk-terms {
        display: flex; align-items: flex-start; gap: 9px; font-size: .82rem; color: #4b5563;
        line-height: 1.55; margin: 4px 0 14px; cursor: pointer;
    }
    .ebk-terms input {
        width: 17px; height: 17px; margin-top: 2px; flex-shrink: 0;
        accent-color: #2563eb; cursor: pointer;
    }
    .ebk-terms a { color: #2563eb; font-weight: 700; text-decoration: none; }
    .ebk-terms a:hover { text-decoration: underline; }
    .ebk-terms.error { color: #dc2626; }
</style>

<section>
  <div class="container py-4">

    {{-- ── Breadcrumb ──────────────────────────────── --}}
    <nav class="breadcrumb-box">
      <ol class="d-flex align-items-center flex-wrap gap-2 mb-0" style="list-style:none;padding:0;">
        <li>
          <a href="/" class="d-flex align-items-center gap-1">
            <i class="fas fa-home" style="font-size:10px;"></i>
            হোম
          </a>
        </li>
        <li><i class="fas fa-chevron-right sep"></i></li>
        <li>
          <a href="{{ route('products') }}">সকল পণ্য</a>
        </li>
        @if(!empty($breadcrumbs))
          @foreach($breadcrumbs as $crumb)
            <li><i class="fas fa-chevron-right sep"></i></li>
            @if(!$loop->last)
              <li>
                <a href="{{ route('products', [$crumb['type'] === 'category' ? 'category' : 'sub_category' => $crumb['id']]) }}">
                  {{ \App\Helpers\TranslateHelper::translate($crumb['name']) }}
                </a>
              </li>
            @else
              <li class="d-flex align-items-center gap-2">
                <span class="current">{{ \App\Helpers\TranslateHelper::translate($crumb['name']) }}</span>
                <span class="item-count-badge">{{ $products->count() }} টি আইটেম</span>
              </li>
            @endif
          @endforeach
        @elseif($categoryName != 'All Products')
          <li><i class="fas fa-chevron-right sep"></i></li>
          <li class="d-flex align-items-center gap-2">
            <span class="current">{{ \App\Helpers\TranslateHelper::translate($categoryName) }}</span>
            <span class="item-count-badge">{{ $products->count() }} টি আইটেম</span>
          </li>
        @endif
      </ol>
    </nav>

    <div class="row g-4">

      {{-- ══ LEFT SIDEBAR ════════════════════════════ --}}
      <aside class="col-lg-3 d-none d-lg-block">
        <form method="GET" action="{{ route('products') }}" id="filterForm">

          @if(request('category'))
            <input type="hidden" name="category" value="{{ request('category') }}">
          @endif
          @if(request('sub_category'))
            <input type="hidden" name="sub_category" value="{{ request('sub_category') }}">
          @endif
          @if(request('type'))
            <input type="hidden" name="type" value="{{ request('type') }}">
          @endif

          {{-- Availability --}}
          <div class="sidebar-section">
            <h3 class="sidebar-section__title" onclick="toggleSection('availSection')">
              স্টক অবস্থা
              <i class="fas fa-chevron-up" id="availSectionIcon"></i>
            </h3>
            <div id="availSection">
              <div class="form-check mb-2">
                <input class="form-check-input" type="checkbox" name="availability[]" value="in_stock"
                  id="inStockCheck"
                  {{ in_array('in_stock', request('availability', [])) ? 'checked' : '' }}
                  onchange="document.getElementById('filterForm').submit()">
                <label class="form-check-label" for="inStockCheck">স্টকে আছে</label>
              </div>
              <div class="form-check">
                <input class="form-check-input" type="checkbox" name="availability[]" value="out_of_stock"
                  id="outStockCheck"
                  {{ in_array('out_of_stock', request('availability', [])) ? 'checked' : '' }}
                  onchange="document.getElementById('filterForm').submit()">
                <label class="form-check-label" for="outStockCheck">স্টক নেই</label>
              </div>
            </div>
          </div>

          {{-- Price Filter --}}
          <div class="sidebar-section">
            <h3 class="sidebar-section__title" onclick="toggleSection('priceSection')">
              মূল্য অনুযায়ী ফিল্টার
              <i class="fas fa-chevron-up" id="priceSectionIcon"></i>
            </h3>
            <div id="priceSection">
              <div id="sliderTrack">
                <div id="sliderRange"></div>
                <input type="range" id="priceMinSlider" name="price_min"
                  min="0" max="{{ $maxPrice }}" value="{{ $filterMin }}" step="1" style="z-index:3">
                <input type="range" id="priceMaxSlider" name="price_max"
                  min="0" max="{{ $maxPrice }}" value="{{ $filterMax }}" step="1" style="z-index:4">
              </div>
              <div class="d-flex align-items-center justify-content-between mb-3">
                <span class="price-box">{{ currency() }}<span id="minPriceDisplay">{{ $filterMin }}</span></span>
                <span class="text-muted">—</span>
                <span class="price-box">{{ currency() }}<span id="maxPriceDisplay">{{ $filterMax }}</span></span>
              </div>
              <button type="submit" class="btn btn-brand w-100 py-2 rounded-pill d-flex align-items-center justify-content-center gap-2">
                ফিল্টার প্রয়োগ করো <i class="fas fa-arrow-right"></i>
              </button>
            </div>
          </div>

          {{-- Categories --}}
          <div class="sidebar-section">
              <h3 class="sidebar-section__title" onclick="toggleSection('catSection')">
              ক্যাটাগরিসমূহ
              <i class="fas fa-chevron-up" id="catSectionIcon"></i>
              </h3>
              <div id="catSection">
              @foreach($allCategories as $cat)
              <div>
                  <div class="d-flex align-items-center justify-content-between">
                  <a href="{{ route('products', ['category' => $cat->id] + (request('type') ? ['type' => request('type')] : [])) }}"
                      class="cat-link {{ request('category') == $cat->id ? 'active' : '' }}"
                      onclick="trackCategoryView('{{ $cat->id }}', '{{ addslashes($cat->name) }}')">
                      @if($cat->image)
                      <img src="{{ Storage::url($cat->image) }}" style="width:24px;height:24px;border-radius:50%;object-fit:cover;flex-shrink:0;">
                      @else
                      <span class="cat-icon-wrap"><i class="fas fa-tag"></i></span>
                      @endif
                      <span class="text-truncate">{{ \App\Helpers\TranslateHelper::translate($cat->name) }}</span>
                  </a>
                  @if($cat->subCategories->count() > 0)
                      <button type="button" class="subcat-toggle-btn" onclick="toggleSubCat('sub-{{ $cat->id }}')">
                      <i class="fas fa-chevron-right sub-icon-{{ $cat->id }} {{ request('category') == $cat->id ? 'rotate-90' : '' }}"></i>
                      </button>
                  @endif
                  </div>

              @if($cat->subCategories->count() > 0)
                  <div id="sub-{{ $cat->id }}"
                  class="subcat-list {{ request('category') == $cat->id || (request()->sub_category && $cat->subCategories->pluck('id')->contains(request('sub_category'))) ? 'd-block' : 'd-none' }}">
                  @foreach($cat->subCategories as $sub)
                      <a href="{{ route('products', ['sub_category' => $sub->id] + (request('type') ? ['type' => request('type')] : [])) }}"
                      class="text-truncate {{ request('sub_category') == $sub->id ? 'active' : '' }}"
                      onclick="trackCategoryView('{{ $sub->id }}', '{{ addslashes($sub->name) }}')">
                      {{ \App\Helpers\TranslateHelper::translate($sub->name) }}
                      </a>
                  @endforeach
                  </div>
                  @endif
              </div>
              @endforeach
              </div>
          </div>

        </form>
      </aside>

      {{-- ══ MOBILE FILTER PANEL ══ --}}
  <div class="d-lg-none mb-4">
      <p class="text-muted small mb-2">তোমার পছন্দের পণ্য খুঁজে নাও..</p>

      <button type="button" class="btn w-100 d-flex align-items-center justify-content-center gap-2 fw-bold text-white"
          id="mobileFilterToggle"
          style="padding:12px;">
          <span id="mobileFilterToggleText">ফিল্টার দেখাও</span>
          <i class="fas fa-chevron-down" id="mobileFilterToggleIcon" style="transition:transform .2s ease;"></i>
      </button>

      <div id="mobileFilterPanel" class="d-none mt-3">
          <form method="GET" action="{{ route('products') }}" id="mobileFilterForm" class="sidebar-section">
            @if(request('type'))
            <input type="hidden" name="type" value="{{ request('type') }}">
            @endif

              {{-- Search --}}
              <div class="mb-3">
                  <label class="form-label fw-bold small">খুঁজুন</label>
                  <input type="text" name="search" class="form-control" placeholder="পণ্যের নাম লিখো..."
                      value="{{ request('search') }}">
              </div>

              {{-- Price --}}
              <div class="mb-3">
                  <label class="form-label fw-bold small">মূল্য</label>
                  <div class="d-flex gap-2">
                      <input type="number" name="price_min" class="form-control" placeholder="সর্বনিম্ন"
                          value="{{ request('price_min') }}">
                      <input type="number" name="price_max" class="form-control" placeholder="সর্বোচ্চ"
                          value="{{ request('price_max') }}">
                  </div>
              </div>

              {{-- Main Category --}}
              <div class="mb-3">
                  <label class="form-label fw-bold small">প্রধান ক্যাটাগরি</label>
                  <select name="category" id="mobileCategorySelect" class="form-select">
                      <option value="">সব প্রধান ক্যাটাগরি</option>
                      @foreach($allCategories as $cat)
                      <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>
                          {{ \App\Helpers\TranslateHelper::translate($cat->name) }}
                      </option>
                      @endforeach
                  </select>
              </div>

              {{-- Sub Category --}}
              <div class="mb-3">
                  <label class="form-label fw-bold small">সাব ক্যাটাগরি</label>
                  <select name="sub_category" id="mobileSubCategorySelect" class="form-select">
                      <option value="">সব সাব ক্যাটাগরি</option>
                      @foreach($allCategories as $cat)
                          @foreach($cat->subCategories as $sub)
                          <option value="{{ $sub->id }}"
                              data-parent="{{ $cat->id }}"
                              {{ request('sub_category') == $sub->id ? 'selected' : '' }}
                              style="{{ request('category') && request('category') != $cat->id ? 'display:none;' : '' }}">
                              {{ $sub->name }}
                          </option>
                          @endforeach
                      @endforeach
                  </select>
              </div>

              {{-- Sort --}}
              <div class="mb-3">
                  <label class="form-label fw-bold small">সাজাও</label>
                  <select name="sort" class="form-select">
                      <option value="relevance" {{ request('sort', 'relevance') == 'relevance' ? 'selected' : '' }}>প্রাসঙ্গিকতা</option>
                      <option value="newest" {{ request('sort') == 'newest' ? 'selected' : '' }}>নতুন প্রথমে</option>
                      <option value="price_low" {{ request('sort') == 'price_low' ? 'selected' : '' }}>মূল্য: কম থেকে বেশি</option>
                      <option value="price_high" {{ request('sort') == 'price_high' ? 'selected' : '' }}>মূল্য: বেশি থেকে কম</option>
                  </select>
              </div>

              {{-- Apply / Clear --}}
              <div class="d-flex gap-2">
                  <button type="submit" class="btn btn-brand flex-fill py-2 rounded-pill fw-bold">প্রয়োগ করো</button>
                  <a href="{{ route('products', request('type') ? ['type' => request('type')] : []) }}" class="btn btn-outline-secondary flex-fill py-2 rounded-pill fw-bold text-center">মুছে ফেলো</a>
              </div>

          </form>
      </div>
  </div>

        {{-- ══ PRODUCTS GRID (Ebook-style, hubohu একই markup) ════════════════════════════ --}}
        <div class="col-lg-9">

            {{-- Header --}}
            <div class="d-flex align-items-center gap-3 mb-4">
                <div class="page-heading-icon">🛍️</div>
                <div>
                    <h1 class="fw-black h4 mb-1" style="color:var(--brand-dark);font-weight:800;">
                        {{ \App\Helpers\TranslateHelper::translate($categoryName) }}
                    </h1>
                    <p class="text-muted small mb-0">
                        {{ $products->count() }} টি {{ $products->count() == 1 ? 'পণ্য' : 'পণ্য' }} পাওয়া গেছে
                    </p>
                </div>
            </div>

            @if($products->isEmpty())
                <div class="empty-state">
                    <i class="fas fa-box-open"></i>
                    <p class="text-muted fw-medium small mb-0">কোনো পণ্য পাওয়া যায়নি।</p>
                    <a href="{{ route('products', request('type') ? ['type' => request('type')] : []) }}" class="d-inline-block mt-3">ফিল্টার মুছে ফেলো</a>
                </div>
            @else
                <div class="row row-cols-2 row-cols-lg-3 g-3">
                    @foreach ($products as $item)
                    @php
                        $discountPercent = ($item->regular_price > $item->sale_price && $item->regular_price > 0)
                            ? round((($item->regular_price - $item->sale_price) / $item->regular_price) * 100)
                            : 0;
                        $isEbookItem = $item->type === 'ebook';
                    @endphp
                    <div class="col">
                        <div class="product-card h-100">
                            <a class="product-media">
                                <img src="{{ $item->featured_image_1 ? Storage::url($item->featured_image_1) : 'https://via.placeholder.com/500x500/e5e7eb/6b7280?text=Product' }}"
                                    alt="{{ $item->name }}" class="product-img product-img--main">
                                <img src="{{ $item->featured_image_2 ? Storage::url($item->featured_image_2) : ($item->featured_image_1 ? Storage::url($item->featured_image_1) : 'https://via.placeholder.com/500x500/e5e7eb/6b7280?text=Product') }}"
                                    alt="{{ $item->name }}" class="product-img product-img--hover">

                                @if($isEbookItem && $item->pricing_type === 'free')
                                <span class="discount-badge" style="background:#16a34a;">
                                    <strong>ফ্রি</strong>
                                </span>
                                @elseif($discountPercent > 0)
                                <span class="discount-badge">
                                    <strong>{{ $discountPercent }}%</strong>
                                    <small>ছাড়</small>
                                </span>
                                @endif
                            </a>
                            <div class="product-body">
                                <h3 class="product-title">{{ \App\Helpers\TranslateHelper::translate($item->name) }}</h3>
                                <div class="product-price">
                                    @if($item->regular_price)
                                    <span class="price-old">{{ currency() }} {{ number_format($item->regular_price, 0) }}</span>
                                    @endif
                                    @if($item->sale_price)
                                    <span class="price-new">{{ currency() }} {{ number_format($item->sale_price, 0) }}</span>
                                    @endif
                                </div>

                                @if(in_array($item->type, ['ebook', 'shop']))
                                <button type="button" class="btn add-to-bag-btn home-buy-now"
                                    data-id="{{ $item->id }}"
                                    data-name="{{ $item->name }}"
                                    data-price="{{ $item->sale_price }}"
                                    data-image="{{ $item->featured_image_1 ? Storage::url($item->featured_image_1) : '' }}"
                                    data-slug="{{ $item->slug }}"
                                    data-pricing-type="{{ $item->pricing_type }}"
                                    data-type="{{ $item->type }}"
                                    onclick="trackProductClick('{{ $item->id }}', '{{ addslashes($item->name) }}', {{ $item->sale_price ?? 0 }}, '{{ addslashes($categoryName) }}'); openEbookOrderModal(this)">
                                    <span>অর্ডার করুন</span>
                                </button>
                                @else
                                <button type="button" class="btn add-to-bag-btn home-buy-now"
                                    onclick="trackProductClick('{{ $item->id }}', '{{ addslashes($item->name) }}', {{ $item->sale_price }}, '{{ addslashes($categoryName) }}'); window.location.href='{{ route('product.single', $item->slug) }}';">
                                    <span>অর্ডার করুন</span>
                                </button>
                                @endif
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            @endif

        </div>
    </div>
  </div>
</section>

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

            <div class="ebk-field" id="ebkAddressField">
                <label>ঠিকানা <span class="text-danger">*</span></label>
                <input type="text" id="ebk_address" name="address" class="ebk-input" placeholder="আপনার সম্পূর্ণ ঠিকানা" required>
            </div>

            <div id="ebk-paid-section" class="d-none">

                <div class="ebk-field" id="ebkDeliveryAreaField">
                    <label>ডেলিভারি এরিয়া <span class="text-danger">*</span></label>
                    <select id="ebk_delivery_area" name="delivery_area" class="ebk-input">
                        <option value="" selected disabled>-- এরিয়া নির্বাচন করুন --</option>
                        @php $shipingAreas = \App\Models\Shiping::where('status', 1)->get(); @endphp
                        @foreach($shipingAreas as $area)
                        <option value="{{ $area->text }}|{{ $area->amount }}">
                            {{ $area->text }} — {{ currency() }}{{ number_format($area->amount, 0) }}
                        </option>
                        @endforeach
                    </select>
                </div>

                <div class="ebk-field">
                    <label>পেমেন্ট মেথড <span class="text-danger">*</span></label>
                    <div class="ebk-pay-grid" id="ebkPayGrid">
                        <div class="ebk-pay-opt" id="ebkCodOption" onclick="ebkSelectPayment('cod', this)">
                            <i class="fas fa-money-bill-wave"></i>
                            <span>Cash on Delivery</span>
                        </div>
                        <div class="ebk-pay-opt sel" id="ebkSslOption" onclick="ebkSelectPayment('sslcommerz', this)">
                            <i class="fas fa-credit-card"></i>
                            <span>Card / Online (SSL)</span>
                        </div>
                    </div>
                </div>

                <div class="ebk-summary">
                    <div class="ebk-summary-row">
                        <span id="ebkSumPriceLabel">বইয়ের মূল্য</span>
                        <span id="ebk_sum_price">৳0</span>
                    </div>
                    <div class="ebk-summary-row" id="ebkSumDeliveryRow">
                        <span>ডেলিভারি চার্জ</span>
                        <span id="ebk_sum_delivery">৳0</span>
                    </div>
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

            <label class="ebk-terms" for="ebk_terms">
                <input type="checkbox" id="ebk_terms">
                <span>
                    আমি <a href="https://www.ronimathcare.com/warranty-policy" target="_blank">শর্তাবলী</a>,
                    <a href="https://www.ronimathcare.com/refund-policy" target="_blank">রিফান্ড নীতি</a> এবং
                    <a href="https://www.ronimathcare.com/privacy-policy" target="_blank">গোপনীয়তা নীতি</a>-তে সম্মত।
                </span>
            </label>

            <button type="submit" id="ebkSubmitBtn" class="ebk-submit-btn">
                <i class="fas fa-lock"></i> <span id="ebkSubmitBtnText">অর্ডার নিশ্চিত করুন</span>
            </button>
        </form>
    </div>
</div>

<script>
// ── Price Range Slider ──────────────────────────────
(function () {
    const minSlider  = document.getElementById('priceMinSlider');
    const maxSlider  = document.getElementById('priceMaxSlider');
    const minDisplay = document.getElementById('minPriceDisplay');
    const maxDisplay = document.getElementById('maxPriceDisplay');
    const range      = document.getElementById('sliderRange');
    if (!minSlider) return;

    function updateSlider() {
        const min   = parseInt(minSlider.value);
        const max   = parseInt(maxSlider.value);
        const total = parseInt(minSlider.max);
        if (min > max) { minSlider.value = max; return; }
        minDisplay.textContent = min;
        maxDisplay.textContent = max;
        const l = (min / total) * 100;
        const r = (max / total) * 100;
        range.style.left  = l + '%';
        range.style.width = (r - l) + '%';
    }

    minSlider.addEventListener('input', updateSlider);
    maxSlider.addEventListener('input', updateSlider);
    updateSlider();
})();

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

function trackCategoryView(categoryId, categoryName) {
    window.dataLayer = window.dataLayer || [];
    window.dataLayer.push({ ecommerce: null });
    window.dataLayer.push({
        event     : 'view_item_list',
        page_type : 'listing',
        ecommerce : {
            item_list_name : categoryName,
            item_list_id   : String(categoryId)
        }
    });
    fbq('trackCustom', 'CategoryView', {
        content_category : categoryName,
        content_ids      : [String(categoryId)]
    });
}

function toggleSection(id) {
    const el   = document.getElementById(id);
    const icon = document.getElementById(id + 'Icon');
    if (!el) return;
    el.classList.toggle('d-none');
    if (icon) icon.classList.toggle('rotate-180');
}

function toggleSubCat(id) {
    const el = document.getElementById(id);
    if (!el) return;
    el.classList.toggle('d-none');
    el.classList.toggle('d-block');
    const catId = id.replace('sub-', '');
    document.querySelectorAll('.sub-icon-' + catId).forEach(i => i.classList.toggle('rotate-90'));
}
</script>

<script>
    document.addEventListener('DOMContentLoaded', function () {
    window.dataLayer = window.dataLayer || [];
    window.dataLayer.push({ ecommerce: null });
    window.dataLayer.push({
        event     : 'view_item_list',
        page_type : 'listing',
        ecommerce : {
            item_list_name : '{{ addslashes($categoryName) }}',
            currency       : 'BDT',
            items          : [
                @foreach($products as $item)
                {
                    item_id       : '{{ $item->id }}',
                    item_name     : '{{ addslashes($item->name) }}',
                    item_category : '{{ optional($item->category)->name }}',
                    price         : {{ $item->sale_price ?? 0 }},
                    quantity      : 1
                }{{ !$loop->last ? ',' : '' }}
                @endforeach
            ]
        }
    });

    fbq('trackCustom', 'ViewCategory', {
        content_category : '{{ addslashes($categoryName) }}',
        currency         : 'BDT'
    });
});
</script>

<script>
(function () {
    const toggleBtn  = document.getElementById('mobileFilterToggle');
    const panel      = document.getElementById('mobileFilterPanel');
    const toggleText = document.getElementById('mobileFilterToggleText');
    const toggleIcon = document.getElementById('mobileFilterToggleIcon');
    if (!toggleBtn) return;

    toggleBtn.addEventListener('click', function () {
        const isHidden = panel.classList.contains('d-none');
        if (isHidden) {
            panel.classList.remove('d-none');
            toggleText.textContent = 'ফিল্টার লুকাও';
            toggleIcon.style.transform = 'rotate(180deg)';
        } else {
            panel.classList.add('d-none');
            toggleText.textContent = 'ফিল্টার দেখাও';
            toggleIcon.style.transform = 'rotate(0deg)';
        }
    });
})();

(function () {
    const catSelect    = document.getElementById('mobileCategorySelect');
    const subSelect    = document.getElementById('mobileSubCategorySelect');
    if (!catSelect || !subSelect) return;

    const allSubOptions = Array.from(subSelect.querySelectorAll('option[data-parent]'));

    function filterSubOptions() {
        const selectedCat = catSelect.value;
        allSubOptions.forEach(opt => {
            if (!selectedCat || opt.dataset.parent === selectedCat) {
                opt.style.display = '';
            } else {
                opt.style.display = 'none';
                if (opt.selected) opt.selected = false;
            }
        });
        if (!selectedCat) subSelect.value = '';
    }

    catSelect.addEventListener('change', filterSubOptions);
})();
</script>

<script>
  let ebkSelectedPayment = 'sslcommerz';
  let ebkIsFree          = false;
  let ebkIsEbookType     = false;
  let ebkProductType     = '';
  let ebkProductName     = '';
  let ebkCurrentPrice    = 0;

  // Thikana + Delivery Area shudhu shop product-e COD select korle lagbe
  function ebkNeedsAddress() {
      return !ebkIsEbookType && ebkSelectedPayment === 'cod';
  }

  // ── Payment method onujayi Thikana o Delivery Area show/hide ──
  function ebkToggleAddressFields() {
      const show         = ebkNeedsAddress();
      const addressInput = document.getElementById('ebk_address');
      const areaSelect   = document.getElementById('ebk_delivery_area');

      document.getElementById('ebkAddressField').style.display      = show ? '' : 'none';
      document.getElementById('ebkDeliveryAreaField').style.display = show ? '' : 'none';
      document.getElementById('ebkSumDeliveryRow').style.display    = show ? '' : 'none';
      addressInput.required = show;

      if (!show) {
          // Lukano hole delivery charge 0
          areaSelect.value = '';
          ebkUpdateSummary(ebkCurrentPrice, 0);
      } else {
          const delivery = parseFloat((areaSelect.value || '').split('|')[1]) || 0;
          ebkUpdateSummary(ebkCurrentPrice, delivery);
      }
  }

  // ── Payment option gulo product type onujayi set kora ──
  function ebkSetupPaymentOptions() {
      const codOpt  = document.getElementById('ebkCodOption');
      const sslOpt  = document.getElementById('ebkSslOption');
      const payGrid = document.getElementById('ebkPayGrid');

      // Ebook hole Cash on Delivery lukano thakbe
      codOpt.style.display = ebkIsEbookType ? 'none' : '';
      payGrid.classList.toggle('single', ebkIsEbookType);

      // Default: Shop hole COD, Ebook hole SSL
      ebkSelectedPayment = ebkIsEbookType ? 'sslcommerz' : 'cod';
      document.querySelectorAll('.ebk-pay-opt').forEach(o => o.classList.remove('sel'));
      (ebkIsEbookType ? sslOpt : codOpt).classList.add('sel');
  }

  function openEbookOrderModal(btn) {
    const id      = btn.dataset.id;
    const name    = btn.dataset.name;
    const price   = parseFloat(btn.dataset.price) || 0;
    const image   = btn.dataset.image;
    const pricing = btn.dataset.pricingType;
    const type    = btn.dataset.type;

    ebkIsEbookType  = type === 'ebook';
    ebkIsFree       = ebkIsEbookType && pricing === 'free';
    ebkProductType  = type;
    ebkProductName  = name;

    document.getElementById('ebkSumPriceLabel').textContent = ebkIsEbookType ? 'বইয়ের মূল্য' : 'পণ্যের মূল্য';

    document.getElementById('ebk_product_id').value = id;
    document.getElementById('ebk_pricing_type').value = pricing;
    document.getElementById('ebkModalImage').src = image || 'https://via.placeholder.com/64x64/e5e7eb/6b7280?text=Book';
    document.getElementById('ebkModalName').textContent = name;

    const priceWrap = document.getElementById('ebkModalPriceWrap');
    priceWrap.innerHTML = ebkIsFree
        ? '<span style="color:#16a34a;font-weight:800;">সম্পূর্ণ ফ্রি</span>'
        : `<span style="color:#7c3aed;font-weight:800;">৳${price.toFixed(0)}</span>`;

    ebkCurrentPrice = price;

    ebkSetupPaymentOptions();

    // Delivery area reset, tarpor payment onujayi field show/hide
    document.getElementById('ebk_delivery_area').value = '';
    if (ebkIsEbookType) document.getElementById('ebk_address').value = '';
    ebkToggleAddressFields();

    // Terms checkbox reset
    document.getElementById('ebk_terms').checked = false;
    document.querySelector('.ebk-terms').classList.remove('error');

    document.getElementById('ebk-paid-section').classList.toggle('d-none', ebkIsFree);
    document.getElementById('ebk-free-note').classList.toggle('d-none', !ebkIsFree);
    document.getElementById('ebkSubmitBtnText').textContent = ebkIsFree ? 'ফ্রি সংগ্রহ করুন' : 'অর্ডার নিশ্চিত করুন';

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

  function ebkUpdateSummary(price, delivery) {
      document.getElementById('ebk_sum_price').textContent = '৳' + price.toFixed(0);
      document.getElementById('ebk_sum_delivery').textContent = delivery > 0 ? '৳' + delivery.toFixed(0) : 'Free';
      document.getElementById('ebk_sum_total').textContent = '৳' + (price + delivery).toFixed(0);
  }

  document.getElementById('ebk_delivery_area').addEventListener('change', function () {
      const delivery = parseFloat(this.value.split('|')[1]) || 0;
      ebkUpdateSummary(ebkCurrentPrice, delivery);
  });

  window.ebkSelectPayment = function (method, el) {
      // Ebook hole COD select kora jabe na
      if (ebkIsEbookType && method === 'cod') return;

      ebkSelectedPayment = method;
      document.querySelectorAll('.ebk-pay-opt').forEach(o => o.classList.remove('sel'));
      el.classList.add('sel');

      // SSL → Thikana/Area hide, COD → show
      ebkToggleAddressFields();
  };

  document.getElementById('ebk_terms').addEventListener('change', function () {
      if (this.checked) document.querySelector('.ebk-terms').classList.remove('error');
  });

  document.getElementById('ebookOrderForm').addEventListener('submit', function (e) {
      e.preventDefault();

      const productId = document.getElementById('ebk_product_id').value;
      const name       = document.getElementById('ebk_customer_name').value.trim();
      const phone      = document.getElementById('ebk_phone').value.trim();
      const address    = document.getElementById('ebk_address').value.trim();

      if (!name)    { toastr.warning('আপনার নাম লিখুন'); return; }
      if (!phone)   { toastr.warning('মোবাইল নম্বর লিখুন'); return; }
      if (ebkNeedsAddress() && !address) { toastr.warning('ঠিকানা লিখুন'); return; }

      if (!document.getElementById('ebk_terms').checked) {
          document.querySelector('.ebk-terms').classList.add('error');
          toastr.warning('শর্তাবলী, রিফান্ড নীতি ও গোপনীয়তা নীতিতে সম্মতি দিন');
          return;
      }

      const submitBtn = document.getElementById('ebkSubmitBtn');
      submitBtn.disabled = true;

      if (ebkIsFree) {
          submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> প্রসেস হচ্ছে...';

          $.post("{{ route('ebook.order.store') }}", {
              _token: '{{ csrf_token() }}',
              product_id: productId,
              customer_name: name,
              phone: phone,
              address: address,
              payment_method: 'free',
          }, function (res) {
              if (res.success) {
                  toastr.success('আপনার বইটি সফলভাবে সংগ্রহ হয়েছে!');
                  closeEbookOrderModal();
                  window.location.href = '/success/' + res.id;
              }
          }).fail(function (xhr) {
              toastr.error('কিছু একটা সমস্যা হয়েছে: ' + (xhr.responseJSON?.message || ''));
              submitBtn.disabled = false;
              submitBtn.innerHTML = '<i class="fas fa-lock"></i> ফ্রি সংগ্রহ করুন';
          });
          return;
      }

      const areaSelect = document.getElementById('ebk_delivery_area');
      const areaVal     = areaSelect.value;

      // Delivery area shudhu shop + COD hole lagbe
      const needAddress = ebkNeedsAddress();
      if (needAddress && !areaVal) { toastr.warning('ডেলিভারি এরিয়া নির্বাচন করুন'); submitBtn.disabled = false; return; }

      const area           = needAddress ? areaVal.split('|')[0] : '';
      const deliveryCharge = needAddress ? (parseFloat(areaVal.split('|')[1]) || 0) : 0;
      const price          = ebkCurrentPrice;
      const total          = price + deliveryCharge;

      // ── Ebook hole kono vabei COD jabe na ──
      if (ebkIsEbookType && ebkSelectedPayment === 'cod') {
          ebkSelectedPayment = 'sslcommerz';
      }

      if (ebkSelectedPayment === 'sslcommerz') {
          submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Redirecting...';

          const formData = {
              _token: '{{ csrf_token() }}',
              customer_name: name,
              phone: phone,
              address: address,
              delivery_area: area,
              delivery_charge: deliveryCharge,
              payment_method: 'sslcommerz',
              order_type: ebkProductType,
              items: JSON.stringify([{ productId: productId, quantity: 1, price: price, name: ebkProductName }]),
              total: total.toFixed(2),
          };

          const $form = $('<form>', { method: 'POST', action: '{{ route("pay") }}' });
          $.each(formData, (key, val) => { $form.append($('<input>', { type: 'hidden', name: key, value: val })); });
          $('body').append($form);
          $form.submit();
          return;
      }

      // Ei porjonto shudhu non-ebook product COD niye ashte parbe
      submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> প্রসেস হচ্ছে...';

      $.post("{{ route('ebook.order.store') }}", {
          _token: '{{ csrf_token() }}',
          product_id: productId,
          customer_name: name,
          phone: phone,
          address: address,
          delivery_area: area,
          delivery_charge: deliveryCharge,
          payment_method: ebkSelectedPayment,
          order_type: ebkProductType,
      }, function (res) {
          if (res.success) {
              toastr.success('অর্ডার সফলভাবে সম্পন্ন হয়েছে!');
              closeEbookOrderModal();
              window.location.href = '/success/' + res.id;
          }
      }).fail(function (xhr) {
          toastr.error('অর্ডার ব্যর্থ হয়েছে: ' + (xhr.responseJSON?.message || ''));
          submitBtn.disabled = false;
          submitBtn.innerHTML = '<i class="fas fa-lock"></i> অর্ডার নিশ্চিত করুন';
      });
  });
</script>

@endsection