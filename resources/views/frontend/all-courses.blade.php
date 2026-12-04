@extends('layouts.app')

@section('title', $activeTab['name'] ?? 'সকল কোর্স')

@section('meta_description', $activeTab
    ? $activeTab['name'] . ' বিষয়ক সকল অনলাইন কোর্স — লাইভ ক্লাস, রেকর্ডেড ভিডিও ও নিয়মিত মডেল টেস্ট সহ। আজই ভর্তি হয়ে প্রস্তুতি শুরু করো।'
    : 'HSC, SSC ও Admission সহ সকল ক্লাস ও প্রস্তুতিমূলক কোর্স এক জায়গায় — লাইভ ক্লাস, রেকর্ডেড ভিডিও এবং নিয়মিত মডেল টেস্ট সহ।')

@section('meta_keywords', ($activeTab['name'] ?? 'অনলাইন কোর্স') . ', HSC কোর্স, SSC কোর্স, Admission প্রস্তুতি, লাইভ ক্লাস, রেকর্ডেড কোর্স, অনলাইন ক্লাস বাংলাদেশ')

@section('content')

<style>
    :root {
        --primary: #0b5fd8;
        --primary-dark: #073b91;
        --text-dark: #0f1f3d;
        --text-muted: #5b6b8c;
        --line: #e7eaf3;
        --transition: 0.25s ease;
        --accent: #073b91;
        --accent-dark: #073b91;
    }

    .cc-topbar { height: 4px; background: linear-gradient(90deg, #0b1e45, #123a86, #0b1e45); }

    .cc-nav {
        background: #fff; border-bottom: 1px solid var(--line);
        box-shadow: 0 2px 10px rgba(20,30,60,.03); position: sticky; top: 0; z-index: 999;
    }
    .cc-nav-inner {
        max-width: 1240px; margin: 0 auto; padding: 0 20px;
        display: flex; align-items: center; gap: 6px; overflow-x: auto; scrollbar-width: none;
    }
    .cc-nav-inner::-webkit-scrollbar { display: none; }
    .cc-tab {
        border: none; background: transparent; font-family: 'Hind Siliguri', sans-serif;
        font-size: 15px; font-weight: 600; color: var(--text-muted);
        padding: 20px 16px; white-space: nowrap; position: relative; cursor: pointer;
        transition: color var(--transition);
    }
    .cc-tab::after {
        content: ""; position: absolute; left: 16px; right: 16px; bottom: 0; height: 3px;
        border-radius: 3px 3px 0 0; background: var(--primary);
        transform: scaleX(0); transition: transform var(--transition);
    }
    .cc-tab:hover { color: var(--text-dark); }
    .cc-tab.active { color: var(--text-dark); }
    .cc-tab.active::after { transform: scaleX(1); }

    .cc-nav-group-label {
        font-size: 11px; font-weight: 700; color: #b7bfd4; padding: 0 8px;
        display: flex; align-items: center; white-space: nowrap;
    }

    .cc-wrap { max-width: 1240px; margin: 0 auto; padding: 34px 20px 70px; }
    .cc-count { color: var(--text-muted); font-size: 14px; margin-bottom: 18px; }
    .cc-count b { color: var(--text-dark); }

    .cc-card {
        background: #fff; border: 1px solid var(--line); border-radius: 14px; overflow: hidden;
        height: 100%; display: flex; flex-direction: column;
        transition: transform var(--transition), box-shadow var(--transition);
    }
    .cc-card:hover { transform: translateY(-4px); box-shadow: 0 18px 34px -16px rgba(15,30,70,.2); }

    .cc-thumb {
        position: relative; aspect-ratio: 12/9; display: flex; align-items: flex-end;
        padding: 16px; color: #fff; overflow: hidden; background: #0e1a33;
    }
    .cc-thumb img { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; z-index: 0; }
    .cc-thumb::before {
        content: ""; position: absolute; inset: 0; z-index: 1;
        background: radial-gradient(120% 90% at 15% 0%, rgba(255,255,255,.10), transparent 60%),
                    linear-gradient(180deg, rgba(0,0,0,.05) 30%, rgba(0,0,0,.65) 100%);
    }
    .cc-fee {
        position: absolute; top: 12px; right: 14px; background: rgba(255,255,255,.92); color: #0f1f3d;
        font-size: 10.5px; font-weight: 700; padding: 4px 9px; border-radius: 6px; z-index: 2; text-align: center; line-height: 1.3;
    }
    .cc-fee .old { text-decoration: line-through; color: #9aa3ba; font-size: 9px; display: block; }
    .cc-fee .new { display: block; font-size: 13px; color: var(--primary); }

    .cc-subject {
        position: relative; z-index: 2; font-family: 'Baloo Da 2', sans-serif; font-weight: 800; font-size: 19px;
        display: flex; align-items: center; gap: 8px; letter-spacing: .01em;
        text-shadow: 0 2px 10px rgba(0,0,0,.45);
    }
    .cc-paper-tag {
        position: relative; z-index: 2; font-size: 11px; font-weight: 600; background: rgba(255,255,255,.18);
        display: inline-block; padding: 3px 9px; border-radius: 5px; margin-bottom: 6px; backdrop-filter: blur(2px);
    }

    .cc-body { padding: 16px 16px 18px; display: flex; flex-direction: column; flex: 1; }
    .cc-tags { display: flex; flex-wrap: wrap; gap: 6px; margin-bottom: 10px; }
    .cc-tags span {
        font-size: 10.5px; font-weight: 600; color: var(--text-muted); background: #f2f4f9;
        border: 1px solid var(--line); padding: 3px 9px; border-radius: 5px; white-space: nowrap;
    }
    .cc-title {
        font-family: 'Baloo Da 2', sans-serif; font-weight: 700; font-size: 16.5px; color: var(--text-dark);
        line-height: 1.35; margin-bottom: 8px;
        display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;
    }
    .cc-desc {
        font-size: 13px; color: var(--text-muted); line-height: 1.6; margin-bottom: 16px;
        display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;
    }
    .cc-btn {
        margin-top: auto; display: inline-flex; align-items: center; justify-content: center; gap: 8px;
        background: var(--accent); color: #fff; font-weight: 700; font-size: 13.5px;
        padding: 10px 16px; border-radius: 8px; text-decoration: none;
        transition: background var(--transition), transform var(--transition);
    }
    .cc-btn:hover { background: var(--accent-dark); color: #fff; transform: translateY(-1px); }

    .cc-empty { text-align: center; padding: 60px 20px; color: var(--text-muted); display: none; }

    @media (max-width: 575px) {
        .cc-tab { font-size: 13.5px; padding: 16px 12px; }
        .cc-subject { font-size: 16px; }
    }
</style>

<script type="application/ld+json">
{
    "@@context": "https://schema.org",
    "@type": "CollectionPage",
    "name": {!! json_encode($activeTab['name'] ?? 'সকল কোর্স') !!},
    "url": {!! json_encode(url()->current()) !!},
    "isPartOf": {
        "@type": "WebSite",
        "name": {!! json_encode($setting->company_name ?? config('app.name')) !!},
        "url": {!! json_encode(url('/')) !!}
    },
    "mainEntity": {
        "@type": "ItemList",
        "itemListElement": [
            @foreach ($courses->take(30) as $index => $course)
            {
                "@type": "ListItem",
                "position": {{ $index + 1 }},
                "url": {!! json_encode(route('course.single', $course->slug)) !!},
                "name": {!! json_encode($course->name) !!}
            }@if(!$loop->last),@endif
            @endforeach
        ]
    }
}
</script>

<main>

    <div class="cc-topbar"></div>

    <nav class="cc-nav">
        <div class="cc-nav-inner">
            <button class="cc-tab" data-filter="all">সকল কোর্স</button>

            @if ($activeTab)
                <button class="cc-tab" data-filter="{{ $activeTab['filter'] }}">{{ $activeTab['name'] }}</button>
            @endif
        </div>
    </nav>

    <div class="cc-wrap">

        <p class="cc-count">
            <b id="ccCount">0</b>টি কোর্স পাওয়া গেছে
            @if (($priceFilter ?? null) === 'free')
                <span class="badge bg-success ms-2"><i class="bi bi-gift-fill me-1"></i> শুধু ফ্রি কোর্স</span>
            @endif
        </p>

        <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-4 g-4" id="ccGrid">

            @forelse ($courses as $course)
                @php
                    $categoryFilters = [];
                    if ($course->category) $categoryFilters[] = 'class-' . $course->category->slug;
                    if ($course->preparationCategory) $categoryFilters[] = 'prep-' . $course->preparationCategory->slug;
                @endphp

                <div class="col cc-item" data-category="{{ implode(' ', $categoryFilters) }}">
                    <div class="cc-card">
                        <div class="cc-thumb">
                            <img src="{{ $course->featured_image_1 ? Storage::url($course->featured_image_1) : 'https://images.unsplash.com/photo-1522202176988-66273c2fd55f?w=400&h=300&fit=crop&auto=format&q=80' }}"
                                alt="{{ $course->name }}">

                                @if ($course->pricing_type === 'free')
                                    <div class="cc-fee" style="background:#16a34a; color:#fff;">
                                        <span class="new" style="color:#fff;">ফ্রি</span>
                                    </div>
                                @elseif ($course->sale_price)
                                    <div class="cc-fee">
                                        <span class="old">৳{{ number_format($course->regular_price) }}</span>
                                        <span class="new">৳{{ number_format($course->sale_price) }}</span>
                                    </div>
                                @endif

                            <div>
                                @if ($course->category)
                                    <span class="cc-paper-tag">{{ $course->category->name }}</span>
                                @endif
                                <div class="cc-subject"><i class="bi bi-mortarboard-fill"></i> {{ Str::limit($course->name, 22) }}</div>
                            </div>
                        </div>
                        <div class="cc-body">
                            <div class="cc-tags">
                                @if ($course->category)<span>{{ $course->category->name }}</span>@endif
                                @if ($course->preparationCategory)<span>{{ $course->preparationCategory->name }}</span>@endif
                                @foreach ($course->years as $year)
                                    <span>{{ $year->name }}</span>
                                @endforeach
                            </div>
                            <h3 class="cc-title">{{ $course->name }}</h3>
                            <p class="cc-desc">{{ Str::limit(strip_tags($course->short_description), 90) }}</p>
                            <a href="{{ route('course.single', $course->slug) }}" class="cc-btn">
                                বিস্তারিত দেখি <i class="bi bi-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <p class="text-center text-muted">এখনো কোনো কোর্স যোগ করা হয়নি।</p>
            @endforelse

        </div>

        <div class="cc-empty" id="ccEmpty">
            <i class="bi bi-inboxes" style="font-size:34px;"></i>
            <p class="mt-2 mb-0">এই ক্যাটাগরিতে এখনো কোনো কোর্স যোগ করা হয়নি।</p>
        </div>

    </div>
</main>

<script>
    (function () {
        const tabs = document.querySelectorAll('.cc-tab');
        const items = document.querySelectorAll('.cc-item');
        const countEl = document.getElementById('ccCount');
        const emptyEl = document.getElementById('ccEmpty');

        function applyFilter(filter) {
            let visible = 0;
            items.forEach(item => {
                const categories = (item.dataset.category || '').split(' ').filter(Boolean);
                const match = filter === 'all' || categories.includes(filter);
                item.style.display = match ? '' : 'none';
                if (match) visible++;
            });
            countEl.textContent = visible;
            emptyEl.style.display = visible === 0 ? 'block' : 'none';
        }

        tabs.forEach(tab => {
            tab.addEventListener('click', () => {
                tabs.forEach(t => t.classList.remove('active'));
                tab.classList.add('active');
                applyFilter(tab.dataset.filter);
            });
        });

        const activeFilter = @json($activeFilter);
        let matchedTab = document.querySelector(`.cc-tab[data-filter="${activeFilter}"]`);
        if (!matchedTab) matchedTab = document.querySelector('.cc-tab[data-filter="all"]');

        matchedTab.classList.add('active');
        applyFilter(matchedTab.dataset.filter);
    })();
</script>

@endsection