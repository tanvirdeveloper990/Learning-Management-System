@extends('layouts.app')

@section('title', 'ফ্রি কোর্স')

@section('content')

<main>

    <section class="fc-section">

        <div class="fc-header">
            <span class="fc-eyebrow"><i class="bi bi-mortarboard-fill"></i> সকল শ্রেণীর জন্য</span>
            <h2 class="fc-heading">ফ্রি ক্লাস<span class="dot"> .</span></h2>
            <p class="fc-sub">বিভিন্ন শ্রেণী থেকে ফ্রি ক্লাস থেকে আপনার পছন্দমত ক্লাসটি বেছে নিন।</p>
            <div class="fc-rule"></div>
        </div>

        <div class="row row-cols-2 row-cols-md-4 g-3 g-md-4 justify-content-center">

            @php
                // ডিজাইনে ৫টা accent color variable (--c6 থেকে --c10) সংজ্ঞায়িত আছে,
                // classes এর সংখ্যা যাই হোক না কেন এই ৫টা রঙ ঘুরিয়ে ঘুরিয়ে ব্যবহার হবে
                $accentColors = ['c6', 'c7', 'c8', 'c9', 'c10'];
            @endphp

            @forelse ($classesWithFreeCourses as $index => $class)
                @php
                    $accent = $accentColors[$index % count($accentColors)];
                    $freeCount = $class->courses_under_class_count ?? 0;
                @endphp

                <div class="col">
                    <div class="fc-card" style="--accent:var(--{{ $accent }}); --accent-soft:var(--{{ $accent }}-soft);">

                        @if ($freeCount > 0)
                            <span class="fc-badge">ফ্রি</span>
                        @endif

                        <div class="fc-icon"><i class="bi bi-journal-bookmark-fill"></i></div>
                        <h3 class="fc-title">{{ $class->name }}</h3>

                        @if ($freeCount > 0)
                            <p class="fc-desc">{{ $freeCount }}টি ফ্রি ক্লাস উপলব্ধ</p>
                            <a href="{{ route('all.courses', ['filter' => 'class-' . $class->slug, 'price' => 'free']) }}" class="fc-btn">
                                <i class="bi bi-play-circle-fill"></i> ফ্রি ক্লাস দেখুন
                            </a>
                        @else
                            <p class="fc-desc text-muted">এখনো কোনো ফ্রি ক্লাস নেই</p>
                            <span class="fc-btn" style="opacity:.5; cursor:not-allowed; pointer-events:none;">
                                <i class="bi bi-lock-fill"></i> কোনো ফ্রি ক্লাস নেই
                            </span>
                        @endif
                    </div>
                </div>
            @empty
                <div class="col-12 text-center text-muted py-5">
                    এখনো কোনো ফ্রি কোর্স যোগ করা হয়নি।
                </div>
            @endforelse

        </div>

    </section>

</main>

@endsection