@extends('user.layouts.app')

@section('title','Dashboard')

@section('content')

<div class="min-h-screen bg-gray-50">
<div class="max-w-6xl mx-auto px-4 py-8">

    {{-- ═══════════ Welcome Banner ═══════════ --}}
    <div class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-slate-900 via-slate-800 to-cyan-900 p-6 sm:p-8 mb-8">
        <div class="absolute -right-8 -top-8 w-40 h-40 rounded-full bg-cyan-500/10"></div>
        <div class="absolute right-16 bottom-0 w-24 h-24 rounded-full bg-cyan-400/10"></div>
        <div class="relative">
            <p class="text-cyan-300 text-xs font-semibold uppercase tracking-wider mb-1">স্বাগতম</p>
            <h1 class="text-white text-xl sm:text-2xl font-bold">হ্যালো, {{ Auth::user()->name }} 👋</h1>
            <p class="text-slate-300 text-sm mt-1.5">তোমার কোর্স, ইবুক আর অর্ডার এক জায়গায় ম্যানেজ করো</p>
        </div>
    </div>

    {{-- ═══════════ Stat Cards ═══════════ --}}
    <div class="grid grid-cols-3 gap-4 mb-8">

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
            <div class="w-10 h-10 rounded-xl bg-blue-50 flex items-center justify-center mb-3">
                <i class="fas fa-receipt text-blue-600 text-sm"></i>
            </div>
            <p class="text-2xl font-bold text-gray-800">{{ $orders ?? 0 }}</p>
            <p class="text-xs text-gray-400 font-medium mt-0.5">Total Orders</p>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
            <div class="w-10 h-10 rounded-xl bg-amber-50 flex items-center justify-center mb-3">
                <i class="fas fa-hourglass-half text-amber-600 text-sm"></i>
            </div>
            <p class="text-2xl font-bold text-gray-800">{{ $pending_orders ?? 0 }}</p>
            <p class="text-xs text-gray-400 font-medium mt-0.5">Pending Orders</p>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
            <div class="w-10 h-10 rounded-xl bg-green-50 flex items-center justify-center mb-3">
                <i class="fas fa-circle-check text-green-600 text-sm"></i>
            </div>
            <p class="text-2xl font-bold text-gray-800">{{ $complete_orders ?? 0 }}</p>
            <p class="text-xs text-gray-400 font-medium mt-0.5">Completed Orders</p>
        </div>

    </div>

    {{-- ═══════════ Quick Access — Course / Ebook / Shop এক সারিতে ═══════════ --}}
    <div class="flex items-center gap-2 mb-4">
        <div class="w-1.5 h-5 bg-cyan-500 rounded-full"></div>
        <h2 class="text-sm font-bold text-gray-700 uppercase tracking-wide">Quick Access</h2>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">

        <a href="{{ route('user.courses.index') }}" class="qa-card">
            <div class="qa-icon" style="background:linear-gradient(135deg,#6366f1,#4338ca);">
                <i class="fas fa-graduation-cap"></i>
            </div>
            <div>
                <p class="qa-label">My Courses</p>
                <p class="qa-desc">তোমার কেনা কোর্সগুলো দেখো</p>
            </div>
            <i class="fas fa-arrow-right qa-arrow"></i>
        </a>

        <a href="{{ route('user.ebooks.index') }}" class="qa-card">
            <div class="qa-icon" style="background:linear-gradient(135deg,#14b8a6,#0f766e);">
                <i class="fas fa-book"></i>
            </div>
            <div>
                <p class="qa-label">My Ebooks</p>
                <p class="qa-desc">ইবুক অর্ডার ও ডাউনলোড</p>
            </div>
            <i class="fas fa-arrow-right qa-arrow"></i>
        </a>

        <a href="{{ route('user.shop-orders.index') }}" class="qa-card">
            <div class="qa-icon" style="background:linear-gradient(135deg,#f97316,#ea580c);">
                <i class="fas fa-store"></i>
            </div>
            <div>
                <p class="qa-label">My Shop Orders</p>
                <p class="qa-desc">শপিং অর্ডারের অবস্থা দেখো</p>
            </div>
            <i class="fas fa-arrow-right qa-arrow"></i>
        </a>

    </div>

</div>
</div>

<style>
    .qa-card {
        display: flex;
        align-items: center;
        gap: 14px;
        background: #fff;
        border: 1px solid #f1f3f6;
        border-radius: 18px;
        padding: 18px;
        box-shadow: 0 1px 4px rgba(15,23,42,.04);
        transition: all .18s ease-in-out;
    }
    .qa-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 24px rgba(15,23,42,.08);
        border-color: #e5e7eb;
    }
    .qa-icon {
        width: 46px;
        height: 46px;
        border-radius: 13px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        font-size: 17px;
        flex-shrink: 0;
        box-shadow: 0 6px 14px rgba(0,0,0,.12);
    }
    .qa-label {
        font-size: 14px;
        font-weight: 700;
        color: #1f2937;
        margin: 0;
    }
    .qa-desc {
        font-size: 12px;
        color: #9ca3af;
        margin: 2px 0 0;
    }
    .qa-arrow {
        margin-left: auto;
        color: #d1d5db;
        font-size: 12px;
        transition: transform .18s ease-in-out, color .18s ease-in-out;
    }
    .qa-card:hover .qa-arrow {
        color: #06b6d4;
        transform: translateX(3px);
    }
</style>

@endsection