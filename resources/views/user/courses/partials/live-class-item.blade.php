{{-- একটা লাইভ ক্লাসের কার্ড — My Courses আর Course পেজ দুই জায়গাতেই ব্যবহার হয় --}}
@php
    $st = $lc->status();
    [$pName, $pIcon, $pColor] = $lc->platform();
@endphp
<div class="lc-item lc-{{ $st }}"
     data-start="{{ $lc->start_at->getTimestamp() * 1000 }}"
     data-end="{{ $lc->end_at->getTimestamp() * 1000 }}">

    <div class="lc-date">
        <div class="m">{{ $lc->start_at->format('M') }}</div>
        <div class="d">{{ $lc->start_at->format('d') }}</div>
        <div class="w">{{ $lc->start_at->format('D') }}</div>
    </div>

    <div class="lc-body">
        @if (!empty($showCourse))
            <div class="lc-course"><i class="fas fa-book-open mr-1"></i>{{ $lc->product->name ?? '' }}</div>
        @endif
        <div class="lc-title">{{ $lc->title }}</div>
        <div class="lc-meta">
            <span><i class="fas fa-clock mr-1"></i>{{ $lc->start_at->format('h:i A') }} – {{ $lc->end_at->format('h:i A') }}</span>
            <span class="hidden sm:inline">· {{ $lc->durationLabel() }}</span>
            @if ($pName)
                <span>· <i class="fas {{ $pIcon }}" style="color: {{ $pColor }}"></i> {{ $pName }}</span>
            @endif
        </div>
        @if ($lc->description)
            <div class="lc-desc">{{ $lc->description }}</div>
        @endif

        <div class="lc-actions">
            <span class="lc-state" data-role="state">
                @if ($st === 'live')
                    <span class="lc-pill lc-pill-live"><span class="lc-dot"></span> এখন লাইভ চলছে</span>
                @elseif ($st === 'upcoming')
                    <span class="lc-pill lc-pill-up"><i class="fas fa-hourglass-start"></i> {{ $lc->start_at->diffForHumans() }}</span>
                @else
                    <span class="lc-pill lc-pill-done"><i class="fas fa-check"></i> শেষ হয়েছে</span>
                @endif
            </span>

            @if ($lc->meeting_link)
                <a href="{{ $lc->meeting_link }}" target="_blank" rel="noopener" data-role="join"
                   class="lc-join {{ $lc->isJoinable() ? '' : 'is-hidden' }}">
                    <i class="fas fa-video"></i> Join Class
                </a>
            @elseif ($st !== 'ended')
                <span class="lc-note"><i class="fas fa-link-slash mr-1"></i> লিংক শীঘ্রই দেওয়া হবে</span>
            @endif
        </div>
    </div>
</div>
