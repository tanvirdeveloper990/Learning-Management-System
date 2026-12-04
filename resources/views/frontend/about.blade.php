@extends('layouts.app')

@section('title', 'Home')

@section('content')


    <!-- ================= WHY CHOOSE US SECTION ================= -->
    @php
    $about = \App\Models\About::first();
    @endphp

    <section class="why-us-section">
        <div class="container">
            <div class="why-us-grid">

                <!-- Left: Image + floating stat card -->
                <div class="why-us-media">
                    <div class="why-us-img-wrap">
                        <img src="{{ !empty($about->image) ? asset('storage/' . $about->image) : 'https://images.unsplash.com/photo-1522202176988-66273c2fd55f?w=700&h=780&fit=crop&auto=format&q=80' }}"
                            alt="শিক্ষার্থী পড়াশোনা করছে">
                    </div>

                    <div class="why-us-stat-card">
                        <div class="why-us-stat-icon">
                            @if (!empty($about->badge_image))
                            <img src="{{ asset('storage/' . $about->badge_image) }}" alt="badge"
                                style="width:24px;height:24px;object-fit:contain;">
                            @else
                            <i class="bi bi-mortarboard-fill"></i>
                            @endif
                        </div>
                        <div>
                            <h4 class="why-us-stat-number">{{ $about->badge_title ?? '৫০,০০০+' }}</h4>
                            <p class="why-us-stat-label">{{ $about->badge_subtitle ?? 'সন্তুষ্ট শিক্ষার্থী' }}</p>
                        </div>
                    </div>

                    <span class="why-us-blob why-us-blob--1"></span>
                    <span class="why-us-blob why-us-blob--2"></span>
                </div>

                <!-- Right: Content -->
                <div class="why-us-content">
                    <span class="why-us-tag">{{ $about->badge_text ?? 'কেন আমাদের বেছে নেবে' }}</span>
                    <h2 class="why-us-title">
                        {{ $about->title_1 ?? 'তোমার সাফল্যের পথে' }}
                        <span class="why-us-accent">{{ $about->title_2 ?? 'বিশ্বস্ত সঙ্গী' }}</span>
                    </h2>
                    <p class="why-us-desc">
                        {{ $about->description ?? 'অভিজ্ঞ শিক্ষক, মানসম্মত কনটেন্ট আর নিয়মিত পরীক্ষার মাধ্যমে আমরা প্রতিটি শিক্ষার্থীর শেখার যাত্রাকে সহজ ও কার্যকর করে তুলি।' }}
                    </p>

                    <div class="why-us-features">

                        @php
                        $defaultIcons = [
                        1 => 'bi-camera-video-fill',
                        2 => 'bi-person-video3',
                        3 => 'bi-clipboard2-check-fill',
                        4 => 'bi-headset',
                        ];
                        $defaultTitles = [
                        1 => 'লাইভ ও রেকর্ডেড ক্লাস',
                        2 => 'অভিজ্ঞ শিক্ষকমণ্ডলী',
                        3 => 'নিয়মিত মডেল টেস্ট',
                        4 => '২৪/৭ সাপোর্ট',
                        ];
                        $defaultSubtitles = [
                        1 => 'যেকোনো সময় নিজের সুবিধামতো ক্লাস দেখার সুযোগ।',
                        2 => 'দেশসেরা শিক্ষকদের কাছ থেকে সরাসরি শেখার সুযোগ।',
                        3 => 'পরীক্ষার প্রস্তুতি যাচাইয়ে নিয়মিত মূল্যায়ন ব্যবস্থা।',
                        4 => 'যেকোনো সমস্যায় সার্বক্ষণিক সহায়তা পাবে।',
                        ];
                        @endphp

                        @for ($i = 1; $i <= 4; $i++)
                            <div class="why-us-feature">
                            <div class="why-us-feature-icon why-us-icon--c{{ $i }}">
                                @if (!empty($about->{"card{$i}_image"}))
                                <img src="{{ asset('storage/' . $about->{"card{$i}_image"}) }}"
                                    alt="card{{ $i }}"
                                    style="width:22px;height:22px;object-fit:contain;">
                                @else
                                <i class="bi {{ $defaultIcons[$i] }}"></i>
                                @endif
                            </div>
                            <div>
                                <h4>{{ $about->{"card{$i}_title"} ?? $defaultTitles[$i] }}</h4>
                                <p>{{ $about->{"card{$i}_subtitle"} ?? $defaultSubtitles[$i] }}</p>
                            </div>
                    </div>
                    @endfor

                </div>

                <a href="{{route('all.courses')}}" class="why-us-btn">সকল কোর্স দেখুন <i class="bi bi-arrow-right"></i></a>
            </div>

        </div>
        </div>
    </section>

@endsection