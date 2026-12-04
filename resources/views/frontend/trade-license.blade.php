@extends('layouts.app')
@section('title') Trade License @endsection

@section('content')
<section class="trade-license-section py-5" style="margin-top: 20px;">
    <div class="container">

        <h2 class="section-title mb-4">ট্রেড লাইসেন্স</h2>

        @if($setting->trade_license)
        <div class="trade-license-img-wrap">
            <img src="{{ Storage::url($setting->trade_license) }}" alt="Trade License">
        </div>
        @else
        <div class="text-center py-5 text-muted">
            <i class="fas fa-file-image fa-3x mb-3 d-block"></i>
            ট্রেড লাইসেন্স পাওয়া যায়নি।
        </div>
        @endif

    </div>
</section>

<style>
    .trade-license-img-wrap {
        max-width: 700px;
        margin: 0 auto;
        border-radius: 18px;
        overflow: hidden;
        box-shadow: 0 6px 24px rgba(10, 22, 40, 0.08);
        border: 1px solid #eef1f7;
        background: #fff;
        padding: 10px;
    }

    .trade-license-img-wrap img {
        width: 100%;
        display: block;
        border-radius: 12px;
    }
</style>
@endsection