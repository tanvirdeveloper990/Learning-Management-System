@php
    $cover    = $notice->coverImage();
    $firstPdf = $cover ? null : $notice->files->first(fn($f) => $f->isPdf());
    $imgCount = $notice->files->filter->isImage()->count();
    $pdfCount = $notice->files->filter->isPdf()->count();
    $payload  = [
        'title' => $notice->title,
        'date'  => $notice->notice_date?->format('d M, Y'),
        'files' => $notice->slidesPayload(),
    ];
    $isNew = $notice->notice_date && $notice->notice_date->greaterThanOrEqualTo(now()->subDays(7)->startOfDay());
@endphp
<article class="nb-card" tabindex="0" role="button"
         aria-label="{{ $notice->title }}"
         data-notice="{{ json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) }}">
    <div class="nb-thumb">
        @if($cover)
            <img src="{{ $cover->url() }}" alt="{{ $notice->title }}" loading="lazy">
        @elseif($firstPdf)
            <canvas class="nb-pdf-thumb" data-pdf="{{ $firstPdf->url() }}"></canvas>
            <div class="nb-thumb-ph"><i class="fa-solid fa-file-pdf"></i></div>
        @else
            <div class="nb-thumb-ph"><i class="fa-solid fa-bullhorn"></i></div>
        @endif

        <div class="nb-date">
            <span class="d">{{ $notice->notice_date?->format('d') }}</span>
            <span class="m">{{ $notice->notice_date?->format('M') }}</span>
        </div>
        @if($isNew)<span class="nb-new">নতুন</span>@endif

        <div class="nb-overlay"><span><i class="fa-solid fa-expand"></i> বিস্তারিত দেখুন</span></div>
    </div>

    <div class="nb-body">
        <h3 class="nb-title">{{ $notice->title }}</h3>
        <div class="nb-meta">
            <span><i class="fa-regular fa-calendar"></i> {{ $notice->notice_date?->format('d M, Y') }}</span>
            <span class="nb-files">
                @if($imgCount)<span><i class="fa-regular fa-image"></i> {{ $imgCount }}</span>@endif
                @if($pdfCount)<span><i class="fa-regular fa-file-pdf"></i> {{ $pdfCount }}</span>@endif
            </span>
        </div>
    </div>
</article>
