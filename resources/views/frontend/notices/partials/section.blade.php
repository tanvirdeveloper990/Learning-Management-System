@php
    $homeNotices = \App\Models\Notice::published()->with('files')->has('files')->take(3)->get();
@endphp

@if($homeNotices->count())
<section class="nb-section" id="notice-board">
    <style>
        .nb-section{padding:30px 20px 55px;max-width:1200px;margin:0 auto}
    </style>

    <div class="faq-header">
        <div class="faq-eyebrow">
            <span class="dots"><span></span><span></span><span></span></span>
            <span class="line"></span>
            <span class="faq-icon-badge"><i class="fa-solid fa-bullhorn" style="color:#fff;font-size:18px"></i></span>
            <span class="line"></span>
            <span class="dots"><span></span><span></span><span></span></span>
        </div>
        <h2 class="faq-title">নোটিশ</h2>
        <p class="faq-subtitle">সর্বশেষ ঘোষণা, রুটিন ও গুরুত্বপূর্ণ তথ্য — ক্লিক করে বিস্তারিত দেখুন।</p>
    </div>

    <div class="nb-grid">
        @foreach($homeNotices as $notice)
            @include('frontend.notices.partials.card', ['notice' => $notice])
        @endforeach
    </div>

    <div class="nb-viewall-row">
        <a href="{{ route('notices.index') }}" class="nb-viewall">
            সব নোটিশ দেখুন <i class="fa-solid fa-arrow-right"></i>
        </a>
    </div>

    @include('frontend.notices.partials.assets')
</section>
@endif
