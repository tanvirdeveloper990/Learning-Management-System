@extends('layouts.app')
@section('title', 'Order Success')
@section('content')

@php
    $isEbook  = $data->type === 'ebook';
    $isCourse = $data->type === 'course';

    // Dashboard URL — যে route আপনার প্রজেক্টে আছে সেটাই নেবে
    $dashboardUrl = \Illuminate\Support\Facades\Route::has('user.dashboard')
        ? route('user.dashboard')
        : (\Illuminate\Support\Facades\Route::has('dashboard') ? route('dashboard') : url('/dashboard'));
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

    .main-order-card {
        background: #fff;
        border-radius: 24px;
        overflow: hidden;
        box-shadow: 0 20px 50px rgba(99,102,241,.12);
        border: 1px solid #eef0fb;
    }

    /* ── Success Banner ── */
    .success-banner {
        background: var(--brand-gradient);
        padding: 2.2rem 1.5rem 2rem;
        text-align: center;
        position: relative;
    }
    .success-icon-wrap {
        width: 70px;
        height: 70px;
        border-radius: 50%;
        background: rgba(255,255,255,.18);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 14px;
        box-shadow: 0 0 0 6px rgba(255,255,255,.1);
    }
    .success-icon-wrap i { color: #fff; font-size: 1.7rem; }
    .success-banner h2 {
        color: #fff;
        font-size: .92rem;
        font-weight: 700;
        line-height: 1.8;
        margin: 0 auto 8px;
        max-width: 480px;
    }
    .type-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: rgba(255,255,255,.2);
        color: #fff;
        font-size: .72rem;
        font-weight: 700;
        padding: 5px 14px;
        border-radius: 999px;
        margin-top: 4px;
    }

    /* ── Section ── */
    .order-section { padding: 1.5rem; border-bottom: 1px solid #f0f0f5; }
    .order-section:last-child { border-bottom: none; }

    .section-title-row { display: flex; align-items: center; gap: 10px; margin-bottom: 1.1rem; }
    .section-title-row .icon-box {
        width: 32px; height: 32px; border-radius: 10px;
        background: var(--brand-gradient);
        display: flex; align-items: center; justify-content: center; flex-shrink: 0;
        box-shadow: 0 6px 14px rgba(37,99,235,.25);
    }
    .section-title-row .icon-box i { color: #fff; font-size: .8rem; }
    .section-title-row span {
        font-size: .82rem; font-weight: 800; letter-spacing: .04em;
        text-transform: uppercase; color: var(--brand-dark);
    }

    /* ── Info Grid ── */
    .info-grid { background: #f9fafd; border-radius: 16px; overflow: hidden; border: 1px solid #eef0fb; }
    .info-grid > div { padding: .9rem; border-right: 1px solid #eef0fb; border-bottom: 1px solid #eef0fb; }
    .info-grid > div:nth-child(even) { border-right: none; }
    @media (min-width: 768px) {
        .info-grid > div:nth-child(even) { border-right: 1px solid #eef0fb; }
        .info-grid > div:nth-child(4n) { border-right: none; }
    }
    .info-label { font-size: .68rem; color: var(--brand-muted); margin-bottom: 3px; text-transform: uppercase; letter-spacing: .03em; }
    .info-value { font-weight: 800; font-size: .92rem; color: var(--brand-dark); margin-bottom: 0; }
    .info-value.highlight { color: var(--brand-purple); font-size: 1rem; }

    /* ── Payment Method ── */
    .payment-method-row {
        display: flex; align-items: center; gap: 12px;
        background: #f4f6ff; border: 1.5px solid #dbe4ff;
        border-radius: 14px; padding: .9rem 1rem; margin-top: 1rem;
    }
    .payment-method-row.free-row { background: #f0fdf4; border-color: #bbf7d0; }
    .pay-icon-badge {
        width: 40px; height: 40px; border-radius: 50%;
        display: flex; align-items: center; justify-content: center; flex-shrink: 0;
        background: var(--brand-gradient); color: #fff; font-weight: 800; font-size: .85rem;
    }
    .pay-icon-badge.free { background: #16a34a; }
    .payment-method-row.has-trx { flex-wrap: wrap; }
    .trx-details {
        width: 100%; display: flex; gap: 1.5rem;
        margin-top: .75rem; padding-top: .75rem; border-top: 1px dashed #c7d2fe;
    }

    /* ── Order Items ── */
    .item-row {
        display: flex; align-items: flex-start; justify-content: space-between;
        gap: 12px; padding: .85rem 0; border-bottom: 1px solid #f3f3fb;
    }
    .item-row:last-of-type { border-bottom: none; }
    .item-thumb {
        width: 54px; height: 54px; border-radius: 12px; overflow: hidden;
        flex-shrink: 0; border: 1.5px solid #e5e7ff; background: #f4f6ff;
    }
    .item-thumb img { width: 100%; height: 100%; object-fit: cover; }
    .variant-badge {
        border-radius: 999px; padding: 3px 10px; font-size: .68rem;
        font-weight: 600; background: var(--brand-dark); color: #fff;
    }
    .free-tag {
        display: inline-block; background: #16a34a; color: #fff;
        font-size: .66rem; font-weight: 800; padding: 2px 9px; border-radius: 999px;
    }

    /* ── Totals ── */
    .totals-box { background: var(--brand-dark); border-radius: 16px; padding: 1rem 1.1rem; margin-top: 1rem; }
    .totals-row { display: flex; justify-content: space-between; font-size: .85rem; color: #cbd5e1; margin-bottom: .5rem; }
    .totals-row span:last-child { color: #fff; font-weight: 600; }
    .grand-total-row {
        display: flex; justify-content: space-between; align-items: center;
        padding-top: .75rem; margin-top: .25rem; border-top: 1.5px dashed #4b5563;
    }
    .grand-total-row span:first-child { color: #fff; font-weight: 700; font-size: .9rem; }
    .grand-total-amount { font-weight: 900; color: #a78bfa; font-size: 1.3rem; }

    /* ── Free order banner ── */
    .free-order-banner {
        background: #f0fdf4; border: 1.5px solid #bbf7d0; border-radius: 16px;
        padding: 1rem 1.2rem; text-align: center; margin-top: 1rem;
    }
    .free-order-banner i { color: #16a34a; font-size: 1.6rem; margin-bottom: 6px; display: block; }
    .free-order-banner p { color: #166534; font-weight: 700; font-size: .9rem; margin: 0; }

    /* ── Billing Address ── */
    .addr-row { display: flex; align-items: flex-start; gap: 12px; padding: .6rem 0; }
    .addr-row .icon-circle {
        width: 32px; height: 32px; border-radius: 50%; background: #f4f6ff;
        border: 1px solid #dbe4ff; display: flex; align-items: center; justify-content: center; flex-shrink: 0;
    }
    .addr-row .icon-circle i { color: var(--brand-blue); font-size: .72rem; }
    .addr-label { font-size: .68rem; color: var(--brand-muted); margin-bottom: 1px; text-transform: uppercase; letter-spacing: .03em; }
    .addr-value { font-size: .875rem; font-weight: 700; color: var(--brand-dark); margin-bottom: 0; }

    /* ── Go Home Button ── */
    .btn-go-home {
        display: block; width: 100%; text-align: center; font-weight: 800;
        padding: 14px; border-radius: 50px; font-size: .9rem; letter-spacing: .02em;
        background: var(--brand-gradient); color: #fff; border: none;
        box-shadow: 0 10px 24px rgba(37,99,235,.28);
        transition: transform .18s ease, box-shadow .18s ease;
        text-decoration: none;
    }
    .btn-go-home:hover {
        color: #fff; transform: translateY(-2px);
        box-shadow: 0 14px 30px rgba(37,99,235,.36);
    }

    /* ── Course: Dashboard CTA ── */
    .course-cta-wrap { margin-top: 18px; }
    .btn-go-dashboard {
        position: relative;
        display: inline-flex; align-items: center; justify-content: center; gap: 10px;
        background: #fff; color: var(--brand-blue);
        font-weight: 800; font-size: .95rem; letter-spacing: .02em;
        padding: 14px 32px; border-radius: 999px; text-decoration: none;
        box-shadow: 0 10px 28px rgba(15,23,42,.25);
        transition: transform .18s ease, box-shadow .18s ease;
        animation: ctaPulse 2s infinite;
    }
    .btn-go-dashboard i { transition: transform .18s ease; }
    .btn-go-dashboard:hover {
        color: var(--brand-purple); transform: translateY(-2px);
        box-shadow: 0 14px 34px rgba(15,23,42,.32);
    }
    .btn-go-dashboard:hover .fa-arrow-right { transform: translateX(4px); }
    @keyframes ctaPulse {
        0%   { box-shadow: 0 10px 28px rgba(15,23,42,.25), 0 0 0 0 rgba(255,255,255,.65); }
        70%  { box-shadow: 0 10px 28px rgba(15,23,42,.25), 0 0 0 14px rgba(255,255,255,0); }
        100% { box-shadow: 0 10px 28px rgba(15,23,42,.25), 0 0 0 0 rgba(255,255,255,0); }
    }
    @media (prefers-reduced-motion: reduce) { .btn-go-dashboard { animation: none; } }
    @media (max-width: 480px) { .btn-go-dashboard { width: 100%; padding: 14px 20px; } }
    .course-cta-hint { color: rgba(255,255,255,.85); font-size: .74rem; margin: 10px 0 0; }

    /* ── Reward points box ── */
    .reward-box { background: #f4f6ff; border: 1.5px solid #dbe4ff; border-radius: 16px; padding: 1rem; margin-top: 1rem; }
    
    
    
    .ebk-download-section {
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 4px 24px rgba(15,23,42,.06);
        margin-top: 24px;
    }
 
    .ebk-download-header {
        display: flex;
        align-items: flex-start;
        gap: 14px;
        padding: 22px 24px;
        background: linear-gradient(120deg, #0f766e 0%, #14b8a6 100%);
        color: #fff;
    }
    .ebk-download-icon {
        width: 46px; height: 46px; border-radius: 13px;
        background: rgba(255,255,255,.18);
        display: flex; align-items: center; justify-content: center;
        font-size: 19px; flex-shrink: 0;
    }
    .ebk-download-title { font-size: 17px; font-weight: 800; margin: 0 0 3px; color: #fff; }
    .ebk-download-subtitle { font-size: 12.5px; color: rgba(255,255,255,.85); margin: 0; }
    .ebk-download-subtitle a { color: #fff; text-decoration: underline; font-weight: 700; }
 
    .ebk-download-list { padding: 8px 20px; }
 
    .ebk-download-item {
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 16px 4px;
        border-bottom: 1px solid #f1f3f6;
    }
    .ebk-download-item:last-child { border-bottom: none; }
 
    .ebk-download-cover {
        width: 52px; height: 64px; border-radius: 8px; overflow: hidden;
        border: 1px solid #e5e7eb; flex-shrink: 0; background: #f8fafc;
    }
    .ebk-download-cover img { width: 100%; height: 100%; object-fit: cover; }
    .ebk-download-cover-empty {
        width: 100%; height: 100%; display: flex; align-items: center; justify-content: center;
        color: #cbd5e1; font-size: 18px;
    }
 
    .ebk-download-info { flex: 1; min-width: 0; }
    .ebk-download-info h4 {
        font-size: 14px; font-weight: 700; color: #1f2937; margin: 0 0 3px;
        overflow: hidden; text-overflow: ellipsis; white-space: nowrap;
    }
    .ebk-download-qty { font-size: 11.5px; color: #9ca3af; }
 
    .ebk-download-btn {
        display: inline-flex; align-items: center; gap: 8px;
        background: linear-gradient(135deg, #0f766e, #0d9488);
        color: #fff; font-size: 13px; font-weight: 700;
        padding: 10px 18px; border-radius: 10px; text-decoration: none;
        box-shadow: 0 4px 12px rgba(15,118,110,.25);
        transition: all .15s ease-in-out;
        white-space: nowrap;
    }
    .ebk-download-btn:hover {
        color: #fff; transform: translateY(-2px);
        box-shadow: 0 8px 18px rgba(15,118,110,.32);
    }
 
    .ebk-download-pending {
        display: inline-flex; align-items: center; gap: 6px;
        background: #fef3c7; color: #92400e; font-size: 12px; font-weight: 700;
        padding: 8px 14px; border-radius: 10px; white-space: nowrap;
    }
 
    .ebk-download-footer {
        display: flex; align-items: center; gap: 8px;
        font-size: 12px; color: #6b7280;
        padding: 14px 24px; border-top: 1px solid #f1f3f6; background: #fafbfc;
    }
    .ebk-download-footer i { color: #0f766e; }
    .ebk-download-footer a { color: #0f766e; font-weight: 700; text-decoration: none; }
    .ebk-download-footer a:hover { text-decoration: underline; }
 
    @media (max-width: 480px) {
        .ebk-download-item { flex-wrap: wrap; }
        .ebk-download-action { width: 100%; }
        .ebk-download-btn { width: 100%; justify-content: center; }
    }
</style>

<main style="min-height:100vh;padding:2rem 0 3rem;">
<div class="container px-3 px-md-4">
<div class="row justify-content-center">
<div class="col-12 col-md-8 col-lg-7">

    <div class="main-order-card">

        {{-- ═══ Success Banner ═══ --}}
        <div class="success-banner">
            <div class="success-icon-wrap">
                <i class="fas {{ $isEbook ? 'fa-book-open' : ($isCourse ? 'fa-graduation-cap' : 'fa-check') }}"></i>
            </div>
            <h2>
                @if($isEbook)
                   আপনার ই-বুক এর অর্ডারটি সফলভাবে সম্পন্ন হয়েছে। নিচের ডাউনলোড লিংক থেকে ই-বুকটি ডাউনলোড  করবেন।
                @elseif($isCourse)
                    আপনার পেমেন্ট গ্রহণ করা হয়েছে। ড্যাশবোর্ডে গিয়ে বা বামে থ্রি ডট থেকে আপনার প্রফাইলে গিয়ে My Courses থেকে আপনার সেবা গ্রহণ করুন।
                @else
                    আপনার অর্ডারটি আমাদের কাছে সফলভাবে পৌঁছেছে, কিছুক্ষনের মধ্যে আমাদের একজন প্রতিনিধি আপনার নাম্বারে কল করবেন
                @endif
            </h2>
            <span class="type-badge">
                <i class="fas {{ $isEbook ? 'fa-book' : ($isCourse ? 'fa-graduation-cap' : 'fa-shopping-bag') }}"></i>
                {{ $isEbook ? 'Ebook Order' : ($isCourse ? 'Course Order' : 'Shop Order') }}
            </span>

            @if($isCourse)
            <div class="course-cta-wrap">
                <a href="{{ $dashboardUrl }}" class="btn-go-dashboard">
                    <i class="fas fa-gauge-high"></i>
                    <span>Go To Dashboard</span>
                    <i class="fas fa-arrow-right"></i>
                </a>
                <p class="course-cta-hint">
                    <i class="fas fa-circle-info me-1"></i> Dashboard → My Courses থেকে কোর্স শুরু করুন
                </p>
            </div>
            @endif
        </div>

        {{-- ═══ SECTION 1: Order Details ═══ --}}
        <div class="order-section">
            <div class="section-title-row">
                <span class="icon-box"><i class="fas fa-receipt"></i></span>
                <span>Your Order Details</span>
            </div>

            <div class="row g-0 info-grid">
                <div class="col-6 col-md-3">
                    <p class="info-label">Invoice ID</p>
                    <p class="info-value">{{ $data->order_id }}</p>
                </div>
                <div class="col-6 col-md-3">
                    <p class="info-label">Date</p>
                    <p class="info-value">{{ $data->payment_date }}</p>
                </div>
                <div class="col-6 col-md-3">
                    <p class="info-label">Phone</p>
                    <p class="info-value">{{ $data->user->phone }}</p>
                </div>
                <div class="col-6 col-md-3">
                    <p class="info-label">Total</p>
                    <p class="info-value highlight">
                        @if($isEbook && $data->payment_method === 'free')
                            ফ্রি
                        @else
                            {{ currency() }}{{ number_format($data->total,2) }}
                        @endif
                    </p>
                </div>
            </div>

            {{-- Payment Method --}}
            @if($isEbook && $data->payment_method === 'free')
                <div class="payment-method-row free-row">
                    <span class="pay-icon-badge free"><i class="fas fa-gift"></i></span>
                    <div>
                        <p class="info-label mb-0">Payment Method</p>
                        <p class="addr-value">সম্পূর্ণ ফ্রি — কোনো পেমেন্ট প্রয়োজন হয়নি</p>
                    </div>
                </div>
            @elseif($data->payment_method === 'cod')
                <div class="payment-method-row">
                    <span class="pay-icon-badge"><i class="fas fa-money-bill-wave"></i></span>
                    <div>
                        <p class="info-label mb-0">Payment Method</p>
                        <p class="addr-value">Cash on Delivery</p>
                    </div>
                </div>
            @elseif($data->payment_method === 'bkash')
                <div class="payment-method-row has-trx">
                    <span class="pay-icon-badge">B</span>
                    <div>
                        <p class="info-label mb-0">Payment Method</p>
                        <p class="addr-value">bKash</p>
                    </div>
                    <div class="trx-details">
                        <div>
                            <p class="info-label mb-0">Sender Number</p>
                            <p class="addr-value">{{ $data->payment_number ?? '—' }}</p>
                        </div>
                        <div>
                            <p class="info-label mb-0">Transaction ID</p>
                            <p class="addr-value">{{ $data->transaction_id ?? '—' }}</p>
                        </div>
                    </div>
                </div>
            @elseif($data->payment_method === 'nagad')
                <div class="payment-method-row has-trx">
                    <span class="pay-icon-badge">N</span>
                    <div>
                        <p class="info-label mb-0">Payment Method</p>
                        <p class="addr-value">Nagad</p>
                    </div>
                    <div class="trx-details">
                        <div>
                            <p class="info-label mb-0">Sender Number</p>
                            <p class="addr-value">{{ $data->payment_number ?? '—' }}</p>
                        </div>
                        <div>
                            <p class="info-label mb-0">Transaction ID</p>
                            <p class="addr-value">{{ $data->transaction_id ?? '—' }}</p>
                        </div>
                    </div>
                </div>
            @else
                <div class="payment-method-row">
                    <span class="pay-icon-badge"><i class="fas fa-credit-card"></i></span>
                    <div>
                        <p class="info-label mb-0">Payment Method</p>
                        <p class="addr-value">{{ ucfirst($data->payment_method) }}</p>
                    </div>
                </div>
            @endif
        </div>

        {{-- ═══ SECTION 2: Order Items ═══ --}}
        <div class="order-section">
            <div class="section-title-row">
                <span class="icon-box"><i class="fas {{ $isEbook ? 'fa-book' : ($isCourse ? 'fa-graduation-cap' : 'fa-box-open') }}"></i></span>
                <span>{{ $isEbook ? 'Your Book(s)' : ($isCourse ? 'Your Course(s)' : 'Order Delivery') }}</span>
            </div>

            @php $net_total = 0; @endphp
            @foreach($data->orderItems as $item)
            @php
                $net_total  += $item->quantity * $item->price;
                $variantInfo = is_array($item->product_variant_id)
                                ? $item->product_variant_id
                                : json_decode($item->product_variant_id, true);
                $vColor      = $variantInfo['color'] ?? null;
                $vSize       = $variantInfo['size']  ?? null;
                $itemPoint   = ($item->product ? (int) $item->product->point : 0) * $item->quantity;
                $itemIsFree  = $isEbook && $item->product && $item->product->pricing_type === 'free';
            @endphp
            <div class="item-row">
                <div class="d-flex align-items-start gap-3">
                    @if($item->product && $item->product->featured_image_1)
                    <div class="item-thumb">
                        <img src="{{ Storage::url($item->product->featured_image_1) }}" alt="{{ $item->product->name }}" />
                    </div>
                    @endif
                    <div>
                        <p class="fw-semibold mb-1" style="font-size:.875rem;color:var(--brand-dark);">
                            {{ $item->product->name ?? 'Product' }}
                        </p>

                        @if($vColor || $vSize || $itemIsFree)
                        <div class="d-flex flex-wrap gap-1 mb-1">
                            @if($vColor)<span class="variant-badge">{{ $vColor }}</span>@endif
                            @if($vSize)<span class="variant-badge">{{ $vSize }}</span>@endif
                            @if($itemIsFree)<span class="free-tag">ফ্রি</span>@endif
                        </div>
                        @endif

                        <p class="mb-0 text-muted" style="font-size:.75rem;">
                            Qty: {{ $item->quantity }} × {{ currency() }}{{ number_format($item->price, 2) }}
                        </p>

                        @if(!$isEbook && $itemPoint > 0)
                        <p class="mb-0 mt-1" style="font-size:.72rem; color:var(--brand-purple); font-weight:700;">
                            <i class="fas fa-coins me-1"></i> +{{ $itemPoint }} pts earned
                        </p>
                        @endif
                    </div>
                </div>
                <span class="fw-bold flex-shrink-0 ms-2 text-nowrap" style="color:var(--brand-purple);font-size:.875rem;">
                    @if($itemIsFree)
                        ফ্রি
                    @else
                        {{ currency() }}{{ number_format($item->price * $item->quantity, 2) }}
                    @endif
                </span>
            </div>
            @endforeach

            {{-- ── Totals ── --}}
            @if($isEbook && $data->payment_method === 'free')
                <div class="free-order-banner">
                    <i class="fas fa-gift"></i>
                    <p>এই বইটি সম্পূর্ণ ফ্রি — কোনো চার্জ প্রযোজ্য নয়</p>
                </div>
            @else
                <div class="totals-box">
                    <div class="totals-row">
                        <span>Net Total</span>
                        <span>{{ currency() }}{{ number_format($net_total, 2) }}</span>
                    </div>

                    @unless($isCourse)
                    <div class="totals-row">
                        <span>Shipping Cost ({{ $data->delivery_area ?? 'N/A' }})</span>
                        <span>{{ currency() }}{{ number_format($data->delivery_charge, 2) }}</span>
                    </div>
                    @endunless

                    @if(!$isEbook && $data->used_point > 0)
                    <div class="totals-row mb-0" style="color:#4ade80;">
                        <span><i class="fas fa-coins me-1"></i> Points Used ({{ $data->used_point }} pts)</span>
                        <span style="color:#4ade80;">− {{ currency() }}{{ number_format($data->used_point, 2) }}</span>
                    </div>
                    @endif

                    <div class="grand-total-row">
                        <span>Grand Total</span>
                        <span class="grand-total-amount">{{ currency() }}{{ number_format($data->total, 2) }}</span>
                    </div>
                </div>
            @endif

            {{-- ✅ Reward Points Summary — শুধু shop order-এর জন্য --}}
            @if(!$isEbook && ($data->total_point > 0 || $data->used_point > 0))
            <div class="reward-box">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <i class="fas fa-coins" style="color:var(--brand-purple);"></i>
                    <span class="fw-bold" style="font-size:.8rem; color:var(--brand-dark); text-transform:uppercase; letter-spacing:.03em;">
                        Reward Points Summary
                    </span>
                </div>

                <div class="d-flex flex-column gap-1">
                    @if($data->used_point > 0)
                    <div class="d-flex justify-content-between" style="font-size:.85rem;">
                        <span class="text-muted">Points Redeemed</span>
                        <span class="fw-bold" style="color:var(--brand-dark);">
                            {{ $data->used_point }} pts (− {{ currency() }}{{ number_format($data->used_point, 2) }})
                        </span>
                    </div>
                    @endif

                    @if($data->total_point > 0)
                    <div class="d-flex justify-content-between" style="font-size:.85rem;">
                        <span class="text-muted">Points to Earn</span>
                        <span class="fw-bold" style="color:var(--brand-purple);">
                            +{{ $data->total_point }} pts
                        </span>
                    </div>
                    <p class="mb-0 mt-1" style="font-size:.7rem; color:#9ca3af;">
                        <i class="fas fa-info-circle me-1"></i>
                        অর্ডার সম্পন্ন (complete) হলে এই পয়েন্ট আপনার অ্যাকাউন্টে যোগ হবে
                    </p>
                    @endif
                </div>
            </div>
            @endif
        </div>
        
        
        @if($data->type === 'ebook')
        <div class="ebk-download-section">
            <div class="ebk-download-header">
                <div class="ebk-download-icon">
                    <i class="fas fa-book"></i>
                </div>
                <div>
                    <h3 class="ebk-download-title">তোমার ইবুক প্রস্তুত!</h3>
                    <p class="ebk-download-subtitle">
                        @if($data->payment_status === 'paid')
                            নিচ থেকে সরাসরি ডাউনলোড করো, অথবা পরে
                            <a href="{{ route('user.ebooks.index') }}">তোমার ড্যাশবোর্ড</a>
                            থেকেও ডাউনলোড করতে পারবে।
                        @else
                            পেমেন্ট নিশ্চিত হলেই ডাউনলোড বাটন সক্রিয় হয়ে যাবে।
                        @endif
                    </p>
                </div>
            </div>
         
            <div class="ebk-download-list">
                @foreach($data->orderItems as $item)
                @php $product = $item->product; @endphp
                @if($product)
                <div class="ebk-download-item">
                    <div class="ebk-download-cover">
                        @if($product->featured_image_1)
                            <img src="{{ Storage::url($product->featured_image_1) }}" alt="{{ $product->name }}">
                        @else
                            <div class="ebk-download-cover-empty"><i class="fas fa-book"></i></div>
                        @endif
                    </div>
         
                    <div class="ebk-download-info">
                        <h4>{{ $product->name }}</h4>
                        <span class="ebk-download-qty">পরিমাণ: {{ $item->quantity }}</span>
                    </div>
         
                    <div class="ebk-download-action">
                        @if($data->payment_status === 'paid')
                            <a href="{{ route('ebook.success.download', [$data->order_id, $product->id]) }}"
                                class="ebk-download-btn">
                                <i class="fas fa-download"></i>
                                <span>ডাউনলোড করো</span>
                            </a>
                        @else
                            <span class="ebk-download-pending">
                                <i class="fas fa-clock"></i> পেমেন্ট অপেক্ষমাণ
                            </span>
                        @endif
                    </div>
                </div>
                @endif
                @endforeach
            </div>
         
            @auth
            <div class="ebk-download-footer">
                <i class="fas fa-circle-info"></i>
                যেকোনো সময় <a href="{{ route('user.ebooks.index') }}">আমার ইবুক</a> পেজ থেকেও এই বইগুলো আবার ডাউনলোড করা যাবে।
            </div>
            @endauth
        </div>
        @endif

        {{-- ═══ SECTION 3: Billing / Delivery Address ═══ --}}
        <div class="order-section">
            <div class="section-title-row">
                <span class="icon-box"><i class="fas fa-map-marker-alt"></i></span>
                <span>{{ ($isEbook || $isCourse) ? 'Contact Information' : 'Billing Address' }}</span>
            </div>

            <div class="addr-row">
                <span class="icon-circle"><i class="fas fa-user"></i></span>
                <div>
                    <p class="addr-label">Name</p>
                    <p class="addr-value">{{ $data->user->name }}</p>
                </div>
            </div>
            <div class="addr-row">
                <span class="icon-circle"><i class="fas fa-phone"></i></span>
                <div>
                    <p class="addr-label">Phone</p>
                    <p class="addr-value">{{ $data->user->phone }}</p>
                </div>
            </div>

            @if(!$isEbook && !$isCourse && $data->district)
            <div class="addr-row">
                <span class="icon-circle"><i class="fas fa-city"></i></span>
                <div>
                    <p class="addr-label">District</p>
                    <p class="addr-value">{{ $data->district->name }}</p>
                </div>
            </div>
            @endif

            @if(!$isEbook && !$isCourse && $data->thana)
            <div class="addr-row">
                <span class="icon-circle"><i class="fas fa-location-dot"></i></span>
                <div>
                    <p class="addr-label">Thana / Upazila</p>
                    <p class="addr-value">{{ $data->thana->name }}</p>
                </div>
            </div>
            @endif

            @if($data->address)
            <div class="addr-row">
                <span class="icon-circle"><i class="fas fa-home"></i></span>
                <div>
                    <p class="addr-label">{{ $isEbook ? 'Address' : 'House / Road / Area' }}</p>
                    <p class="addr-value">{{ $data->address }}</p>
                </div>
            </div>
            @endif

            @if(!$isCourse && $data->delivery_area)
            <div class="addr-row">
                <span class="icon-circle"><i class="fas fa-truck"></i></span>
                <div>
                    <p class="addr-label">Delivery Area</p>
                    <p class="addr-value">{{ $data->delivery_area }}</p>
                </div>
            </div>
            @endif
        </div>

        {{-- ═══ SECTION 4: Go Home Button ═══ --}}
        <div class="order-section">
            @if($isCourse)
                <a href="{{ $dashboardUrl }}" class="btn-go-home">
                    <i class="fas fa-gauge-high me-2"></i> Go To Dashboard
                </a>
                <a href="/" class="d-block text-center mt-3 fw-semibold" style="font-size:.85rem;color:var(--brand-muted);text-decoration:none;">
                    <i class="fas fa-home me-1"></i> Go To Home
                </a>
            @else
                <a href="/" class="btn-go-home">
                    <i class="fas fa-home me-2"></i> Go To Home
                </a>
            @endif
        </div>

    </div>

</div>
</div>
</div>
</main>

@endsection


@section('script')
<script>
document.addEventListener('DOMContentLoaded', function () {

    window.dataLayer = window.dataLayer || [];
    window.dataLayer.push({ ecommerce: null });
    window.dataLayer.push({
        event     : 'purchase',
        page_type : 'order_success',
        ecommerce : {
            transaction_id : '{{ $data->order_id }}',
            currency       : 'BDT',
            value          : {{ $data->total }},
            shipping       : {{ $data->delivery_charge ?? 0 }},
            items          : [
                @foreach($data->orderItems as $item)
                @php
                    $variantInfo = is_array($item->product_variant_id)
                        ? $item->product_variant_id
                        : json_decode($item->product_variant_id, true);
                    $vColor = $variantInfo['color'] ?? '';
                    $vSize  = $variantInfo['size']  ?? '';
                @endphp
                {
                    item_id      : '{{ $item->product_id }}',
                    item_name    : '{{ addslashes($item->product->name ?? "") }}',
                    price        : {{ $item->price }},
                    quantity     : {{ $item->quantity }},
                    item_variant : '{{ $vColor }}{{ $vSize ? " / ".$vSize : "" }}'
                }{{ !$loop->last ? ',' : '' }}
                @endforeach
            ]
        }
    });

    fbq('track', 'Purchase', {
        content_type : 'product',
        currency     : 'BDT',
        value        : {{ $data->total }},
        content_ids  : [
            @foreach($data->orderItems as $item)
            '{{ $item->product_id }}'{{ !$loop->last ? ',' : '' }}
            @endforeach
        ]
    });
});
</script>
@endsection