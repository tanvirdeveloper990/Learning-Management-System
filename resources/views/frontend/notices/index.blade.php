@extends('layouts.app')

@section('title', 'নোটিশ বোর্ড')

@section('content')
<style>
    .nbp-hero{background:linear-gradient(135deg,#5b21b6,#7c3aed 55%,#a855f7);color:#fff;padding:54px 20px 70px;text-align:center;position:relative;overflow:hidden}
    .nbp-hero:before,.nbp-hero:after{content:'';position:absolute;border-radius:50%;background:rgba(255,255,255,.08)}
    .nbp-hero:before{width:280px;height:280px;top:-120px;left:-80px}
    .nbp-hero:after{width:200px;height:200px;bottom:-90px;right:-40px}
    .nbp-hero .ic{width:64px;height:64px;border-radius:18px;background:rgba(255,255,255,.18);display:inline-flex;align-items:center;justify-content:center;font-size:28px;margin-bottom:14px}
    .nbp-hero h1{font-family:var(--font-heading);font-weight:800;font-size:38px;margin:0 0 8px;color:#fff}
    .nbp-hero p{opacity:.9;margin:0 auto;max-width:520px}
    .nbp-search{max-width:520px;margin:-30px auto 34px;position:relative;z-index:2;padding:0 20px}
    .nbp-search form{display:flex;background:#fff;border-radius:50px;box-shadow:0 14px 36px rgba(91,33,182,.18);padding:6px}
    .nbp-search input{flex:1;border:0;outline:0;padding:10px 18px;border-radius:50px;font-size:15px;min-width:0}
    .nbp-search button{border:0;border-radius:50px;padding:10px 22px;background:linear-gradient(135deg,var(--c7-purple),var(--c7-purple-dark));color:#fff;font-weight:600}
    .nbp-wrap{max-width:1200px;margin:0 auto;padding:0 20px 60px}
    .nbp-empty{text-align:center;padding:60px 20px;color:var(--c7-gray-text)}
    .nbp-empty i{font-size:54px;color:#c4b5fd;margin-bottom:14px}
    .nbp-pager{margin-top:36px;display:flex;justify-content:center}
    .nbp-pager .page-link{color:var(--c7-purple);border-radius:10px !important;margin:0 3px}
    .nbp-pager .active>.page-link{background:var(--c7-purple);border-color:var(--c7-purple);color:#fff}
</style>

<div class="nbp-hero">
    <div class="ic"><i class="fa-solid fa-bullhorn"></i></div>
    <h1>নোটিশ বোর্ড</h1>
    <p>সকল ঘোষণা, রুটিন ও গুরুত্বপূর্ণ তথ্য এক জায়গায়। যেকোনো নোটিশে ক্লিক করে পুরোটা দেখুন।</p>
</div>

<div class="nbp-search">
    <form method="GET" action="{{ route('notices.index') }}">
        <input type="text" name="q" value="{{ request('q') }}" placeholder="নোটিশ খুঁজুন...">
        <button type="submit"><i class="fa-solid fa-magnifying-glass"></i> খুঁজুন</button>
    </form>
</div>

<div class="nbp-wrap">
    @if($notices->count())
        <div class="nb-grid">
            @foreach($notices as $notice)
                @include('frontend.notices.partials.card', ['notice' => $notice])
            @endforeach
        </div>

        @if($notices->hasPages())
            <div class="nbp-pager">{{ $notices->onEachSide(1)->links('pagination::bootstrap-5') }}</div>
        @endif
    @else
        <div class="nbp-empty">
            <i class="fa-regular fa-folder-open d-block"></i>
            @if(request('q'))
                "{{ request('q') }}" — এই নামে কোনো নোটিশ পাওয়া যায়নি। <a href="{{ route('notices.index') }}">সব নোটিশ দেখুন</a>
            @else
                এখনো কোনো নোটিশ প্রকাশ করা হয়নি।
            @endif
        </div>
    @endif
</div>

@include('frontend.notices.partials.assets')
@endsection
