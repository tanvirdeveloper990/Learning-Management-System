@extends('user.layouts.app')

@section('title', $course->name)

@section('styles')
<style>
    .video-player-wrap { position: relative; background: #000; border-radius: 14px; overflow: hidden; }
    .video-player-wrap iframe, .video-player-wrap video { width: 100%; aspect-ratio: 16/9; display: block; }
    .lesson-accordion-item { border: 1px solid #eef0f5; border-radius: 12px; margin-bottom: 12px; overflow: hidden; background: #fff; }
    .lesson-accordion-header {
        width: 100%; display: flex; justify-content: space-between; align-items: center;
        background: linear-gradient(90deg, #f7f5ff, #ffffff); border: none; padding: 14px 16px;
        font-weight: 700; font-size: 14.5px; color: #1f2333; cursor: pointer;
    }
    .lesson-modules-list { padding: 10px 12px 14px; display: flex; flex-direction: column; gap: 8px; }
    .module-item {
        display: flex; align-items: center; gap: 12px; padding: 10px 12px;
        border: 1px solid #f0f0f5; border-radius: 10px; cursor: pointer; transition: .15s;
    }
    .module-item:hover { background: #f8f7ff; border-color: #e6dffa; }
    .module-item.active { background: #eef1ff; border-color: #6366f1; }
    .module-thumb {
        width: 42px; height: 42px; border-radius: 10px; flex-shrink: 0;
        background: linear-gradient(135deg, #efe8ff, #fbe9f2); display: flex; align-items: center; justify-content: center;
    }
    .quiz-card {
        border: 1px solid #f0f0f5; border-radius: 12px; padding: 14px 16px;
        display: flex; align-items: center; justify-content: space-between; margin-bottom: 10px;
        background: #fff;
    }
    .file-quiz-card {
        border: 1px solid #e0e7ff; border-radius: 14px; padding: 14px 16px; margin-bottom: 10px;
        background: linear-gradient(135deg, #ffffff, #f8faff);
    }
    .fq-badge { font-size: 11px; font-weight: 700; padding: 4px 9px; border-radius: 99px; white-space: nowrap; flex-shrink: 0; }
    .fq-note-mini {
        margin-top: 10px; font-size: 12.5px; color: #475569; background: #f1f5ff; border-left: 3px solid #6366f1;
        border-radius: 8px; padding: 8px 10px; white-space: pre-line; line-height: 1.55;
    }
</style>
@endsection

@section('content')

<div class="content-header px-4 py-4">
    <div class="container mx-auto">
        <div class="flex flex-col md:flex-row md:justify-between md:items-center mb-4">
            <h1 class="text-xl font-bold text-gray-800 mb-2 md:mb-0">{{ $course->name }}</h1>
            <a href="{{ route('user.courses.index') }}" class="text-indigo-600 hover:underline text-sm">
                <i class="fas fa-angle-left me-1"></i> Back to My Courses
            </a>
        </div>
    </div>
</div>

<section class="content px-4 py-4">
    <div class="container mx-auto grid grid-cols-1 lg:grid-cols-3 gap-6">

        <!-- ===== LEFT: Video Player + Lessons ===== -->
        <div class="lg:col-span-2 space-y-4">

            <!-- Player -->
            <div class="video-player-wrap" id="playerWrap">
                <div class="text-white text-center py-24" id="playerPlaceholder">
                    <i class="fas fa-play-circle fa-3x mb-3 block opacity-60"></i>
                    <p class="opacity-70">বাম পাশ থেকে একটা ক্লাস সিলেক্ট করো</p>
                </div>
                <div style="position:absolute; top:8px; right:12px; z-index:10; color:rgba(255,255,255,0.35); font-size:11px; font-weight:600; pointer-events:none; text-shadow:0 1px 2px rgba(0,0,0,0.6);">
                    {{ Auth::user()->name }} · {{ Auth::user()->phone ?? Auth::user()->email }}
                </div>
            </div>

            <!-- Lessons & Modules -->
            <div class="bg-white rounded-2xl shadow p-4">
                <h3 class="font-semibold text-gray-800 mb-3">লেসন ও ক্লাসসমূহ</h3>

                @forelse ($course->lessons as $lesson)
                    <div class="lesson-accordion-item">
                        <button class="lesson-accordion-header" type="button" onclick="toggleLesson({{ $lesson->id }})">
                            <span><i class="fas fa-book mr-2 text-indigo-600"></i>{{ $lesson->name }}</span>
                            <span class="text-xs text-gray-400">{{ $lesson->modules->count() }} classes <i class="fas fa-chevron-down ml-1"></i></span>
                        </button>
                        <div class="lesson-modules-list" id="lessonBody{{ $lesson->id }}" style="display:none;">
                            @forelse ($lesson->modules as $module)
                                <div class="module-item" id="moduleItem{{ $module->id }}" onclick="loadModule({{ $module->id }}, this)">
                                    <div class="module-thumb">
                                        @if ($module->type === 'video')
                                            <i class="fas fa-play text-indigo-600"></i>
                                        @elseif ($module->type === 'audio')
                                            <i class="fas fa-music text-indigo-600"></i>
                                        @else
                                            <i class="fas fa-file-alt text-indigo-600"></i>
                                        @endif
                                    </div>
                                    <div class="flex-1">
                                        <div class="text-sm font-semibold text-gray-800">{{ $module->name }}</div>
                                        <div class="text-xs text-gray-400">
                                            @if ($module->duration) <i class="fas fa-clock mr-1"></i>{{ $module->duration }} @endif
                                            <span class="ml-2 px-2 py-0.5 rounded-full {{ $module->access_status === 'free' ? 'bg-green-100 text-green-600' : 'bg-indigo-100 text-indigo-600' }}">
                                                {{ $module->access_status === 'free' ? 'Free' : 'Unlocked' }}
                                            </span>
                                        </div>
                                    </div>
                                    <i class="fas fa-play-circle text-gray-300"></i>
                                </div>
                            @empty
                                <p class="text-xs text-gray-400 px-2">কোনো ক্লাস নেই।</p>
                            @endforelse
                        </div>
                    </div>
                @empty
                    <p class="text-gray-400 text-center py-6">এই কোর্সে এখনো কোনো লেসন যোগ করা হয়নি।</p>
                @endforelse
            </div>

        </div>

        <!-- ===== RIGHT: Course Info + Quizzes ===== -->
        <div class="space-y-4">

            <div class="bg-white rounded-2xl shadow p-4">
                <img src="{{ $course->featured_image_1 ? Storage::url($course->featured_image_1) : '' }}" class="w-full h-32 object-cover rounded-xl mb-3">
                <div class="flex gap-4 text-xs text-gray-500 mb-2">
                    <span><i class="fas fa-video mr-1"></i>{{ $totalModules }} Classes</span>
                    <span><i class="fas fa-file-alt mr-1"></i>{{ $totalQuizzes }} Quiz</span>
                </div>
                <p class="text-sm text-gray-600">{!! Str::limit(strip_tags($course->short_description), 150) !!}</p>
            </div>

            @if ($liveClasses->isNotEmpty())
                @php
                    $lcActive = $liveClasses->filter(fn($c) => $c->status() !== 'ended');
                    $lcEnded  = $liveClasses->filter(fn($c) => $c->status() === 'ended')->sortByDesc('start_at');
                @endphp
                <div class="bg-white rounded-2xl shadow p-4" id="live-classes">
                    <div class="flex items-center justify-between mb-3">
                        <h3 class="font-semibold text-gray-800"><i class="fas fa-tower-broadcast text-red-500 mr-1"></i> Live Classes</h3>
                        <span class="text-xs text-gray-400">{{ $liveClasses->first()->start_at->format('d M') }} – {{ $liveClasses->last()->end_at->format('d M Y') }}</span>
                    </div>

                    @forelse ($lcActive as $lc)
                        @include('user.courses.partials.live-class-item', ['lc' => $lc])
                    @empty
                        <p class="text-xs text-gray-400 text-center py-3">এই মুহূর্তে কোনো আসন্ন লাইভ ক্লাস নেই।</p>
                    @endforelse

                    @if ($lcEnded->isNotEmpty())
                        <details class="mt-3">
                            <summary class="text-xs font-semibold text-gray-500 cursor-pointer select-none">শেষ হওয়া ক্লাস ({{ $lcEnded->count() }})</summary>
                            <div class="mt-2">
                                @foreach ($lcEnded as $lc)
                                    @include('user.courses.partials.live-class-item', ['lc' => $lc])
                                @endforeach
                            </div>
                        </details>
                    @endif
                </div>
            @endif

            <div class="bg-white rounded-2xl shadow p-4">
                <h3 class="font-semibold text-gray-800 mb-3"><i class="fas fa-file-alt text-indigo-600 mr-1"></i> Quizzes</h3>

                @forelse ($course->quizzes as $quiz)
                    @if ($quiz->questions->contains('type', 'file'))
                        @php
                            $fqAttempt = $latestAttempts->get($quiz->id);
                            $fqNote = $quiz->questions->where('type', 'file')->pluck('question')->filter()->implode("\n\n");
                            $fqFiles = $quiz->questions->where('type', 'file')->count();
                        @endphp
                        <div class="file-quiz-card">
                            <div class="flex items-start justify-between gap-2">
                                <div class="min-w-0">
                                    <span class="text-[10px] font-bold px-1.5 py-0.5 rounded bg-sky-100 text-sky-700"><i class="fas fa-file-arrow-up mr-1"></i>FILE BASED</span>
                                    <div class="font-semibold text-sm text-gray-800 mt-1">{{ $quiz->title }}</div>
                                    <div class="text-xs text-gray-400 mt-0.5">
                                        <i class="fas fa-clock mr-1"></i>{{ $quiz->durationMinutes() }} মিনিট
                                    </div>
                                </div>
                                @if ($fqAttempt && $fqAttempt->status !== 'in_progress')
                                    @if ($fqAttempt->isReviewed())
                                        <span class="fq-badge bg-indigo-50 text-indigo-700" title="Marks"><i class="fas fa-star mr-1"></i>{{ $fqAttempt->marksLabel() }}</span>
                                    @else
                                        <span class="fq-badge bg-amber-50 text-amber-700"><i class="fas fa-hourglass-half mr-1"></i>মূল্যায়ন চলছে</span>
                                    @endif
                                @endif
                            </div>

                            @if ($fqNote)
                                <div class="fq-note-mini">{{ Str::limit($fqNote, 220) }}</div>
                            @endif

                            <div class="mt-3">
                                @if (!$fqAttempt || ($fqAttempt->status === 'in_progress' && $fqAttempt->isExpired()))
                                    <button onclick="startFileQuiz({{ $quiz->id }}, {{ $quiz->durationMinutes() }}, @js($quiz->title))"
                                        class="w-full text-xs px-3 py-2 rounded-lg bg-indigo-600 text-white font-semibold hover:bg-indigo-700">
                                        <i class="fas fa-play mr-1"></i> Start
                                    </button>
                                @elseif ($fqAttempt->status === 'in_progress')
                                    <a href="{{ route('user.quiz.attempt', $fqAttempt->id) }}"
                                        class="block text-center w-full text-xs px-3 py-2 rounded-lg bg-amber-500 text-white font-semibold hover:bg-amber-600">
                                        <i class="fas fa-forward mr-1"></i> চালিয়ে যাও ({{ ceil($fqAttempt->remainingSeconds() / 60) }} মিনিট বাকি)
                                    </a>
                                @else
                                    <a href="{{ route('user.quiz.result', $fqAttempt->id) }}"
                                        class="block text-center w-full text-xs px-3 py-2 rounded-lg bg-white border border-indigo-200 text-indigo-700 font-semibold hover:bg-indigo-50">
                                        <i class="fas fa-eye mr-1"></i> রেজাল্ট / জমা দেওয়া উত্তর দেখো
                                    </a>
                                @endif
                            </div>
                        </div>
                        @continue
                    @endif
                    <div class="quiz-card">
                        <div>
                            <div class="font-semibold text-sm text-gray-800">{{ $quiz->title }}</div>
                            <div class="text-xs text-gray-400">
                                <i class="fas fa-clock mr-1"></i>{{ $quiz->duration ?? 'N/A' }} min ·
                                {{ $quiz->questions->count() }} questions
                            </div>
                        </div>
                        <button onclick="startQuiz({{ $quiz->id }})" class="text-xs px-3 py-1.5 rounded-lg bg-indigo-600 text-white font-semibold hover:bg-indigo-700">
                            Start Quiz
                        </button>
                    </div>
                @empty
                    <p class="text-xs text-gray-400">কোনো কুইজ নেই।</p>
                @endforelse
            </div>

        </div>

    </div>
</section>

@endsection

@section('scripts')
@include('user.courses.partials.live-class-assets')
<script>

    // ================= Content Protection (deterrent level) =================
    document.addEventListener('contextmenu', e => e.preventDefault());

    document.addEventListener('keydown', function (e) {
        if (e.key === 'F12') e.preventDefault();
        if (e.ctrlKey && e.shiftKey && ['I', 'J', 'C'].includes(e.key)) e.preventDefault();
        if (e.ctrlKey && e.key === 'u') e.preventDefault();
        if (e.ctrlKey && e.key === 's') e.preventDefault();
        if (e.ctrlKey && e.key === 'p') e.preventDefault();
    });

    document.body.style.userSelect = 'none';
    document.body.style.webkitUserSelect = 'none';

    let devtoolsOpen = false;
    const threshold = 160;
    setInterval(function () {
        const widthDiff = window.outerWidth - window.innerWidth > threshold;
        const heightDiff = window.outerHeight - window.innerHeight > threshold;
        if (widthDiff || heightDiff) {
            if (!devtoolsOpen) {
                devtoolsOpen = true;
                const wrap = document.getElementById('playerWrap');
                if (wrap) wrap.innerHTML = '<div class="text-white text-center py-24"><i class="fas fa-eye-slash fa-2x mb-2 block"></i>DevTools বন্ধ করুন ভিডিও দেখার জন্য</div>';
            }
        } else {
            devtoolsOpen = false;
        }
    }, 1000);

    const csrfToken = '{{ csrf_token() }}';

    function toggleLesson(id) {
        const body = document.getElementById('lessonBody' + id);
        body.style.display = body.style.display === 'none' ? 'flex' : 'none';
    }

    function loadModule(moduleId, el) {
        document.querySelectorAll('.module-item').forEach(m => m.classList.remove('active'));
        el.classList.add('active');

        const wrap = document.getElementById('playerWrap');
        wrap.innerHTML = '<div class="text-white text-center py-24"><i class="fas fa-spinner fa-spin fa-2x"></i></div>';

        fetch(`/my-courses/module/${moduleId}/stream`, {
            headers: { 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' }
        })
        .then(res => {
            if (!res.ok) throw new Error('Access denied');
            return res.json();
        })
        .then(data => {
            if (data.type === 'video' && data.video_link) {
                const embedUrl = youtubeEmbedUrl(data.video_link);
                wrap.innerHTML = embedUrl
                    ? `<div style="position:relative;">
                         <iframe src="${embedUrl}" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                         <div style="position:absolute; inset:0; z-index:5; pointer-events:none;"></div>
                       </div>`
                    : `<p class="text-white text-center py-20">ভিডিও লিংক সঠিক নয়</p>`;
            } else if (data.files && data.files.length > 0) {
                let html = '<div class="p-4 bg-white text-gray-800 w-full">';
                data.files.forEach(f => {
                    const isAudio = /\.(mp3|wav|ogg|m4a)$/i.test(f.name);
                    if (isAudio) {
                        html += `
                            <div class="border rounded-lg p-3 mb-2">
                                <p class="text-sm font-medium mb-2"><i class="fas fa-music mr-2"></i>${f.name}</p>
                                <audio controls controlsList="nodownload noplaybackrate" oncontextmenu="return false;" style="width:100%;">
                                    <source src="${f.url}">
                                </audio>
                            </div>`;
                    } else {
                        html += `
                            <div class="flex items-center justify-between border rounded-lg p-3 mb-2">
                                <span class="text-sm"><i class="fas fa-file mr-2"></i>${f.name}</span>
                                <a href="${f.url}" target="_blank" class="text-xs px-3 py-1 bg-indigo-600 text-white rounded-lg">Open</a>
                            </div>`;
                    }
                });
                html += '</div>';
                wrap.innerHTML = html;
            } else {
                wrap.innerHTML = '<p class="text-white text-center py-20">কোনো কনটেন্ট পাওয়া যায়নি।</p>';
            }
        })
        .catch(() => {
            wrap.innerHTML = '<p class="text-white text-center py-20">Access denied অথবা লোড করতে সমস্যা হয়েছে।</p>';
        });
    }

    function youtubeEmbedUrl(url) {
        if (!url) return null;
        const match = url.match(/(?:youtu\.be\/|youtube\.com\/(?:watch\?v=|embed\/))([a-zA-Z0-9_-]{6,})/);
        return match ? `https://www.youtube.com/embed/${match[1]}?rel=0&modestbranding=1` : null;
    }

    // File-based কুইজ: শুরু করার আগে সময়ের কথা জানিয়ে নিশ্চিত হওয়া
    function startFileQuiz(quizId, minutes, title) {
        Swal.fire({
            title: title,
            html: `Start করলেই <b>${minutes} মিনিটের</b> টাইমার চালু হবে।<br>এই সময়ের মধ্যে প্রশ্নের ফাইল দেখে উত্তর লিখে ফাইল আপলোড করে জমা দিতে হবে।<br><small class="text-gray-500">একবারই জমা দেওয়া যাবে।</small>`,
            icon: 'info',
            showCancelButton: true,
            confirmButtonText: 'Start',
            cancelButtonText: 'পরে',
            confirmButtonColor: '#4f46e5',
        }).then(r => { if (r.isConfirmed) startQuiz(quizId); });
    }

    function startQuiz(quizId) {
        fetch(`/my-courses/quiz/${quizId}/start`, {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' }
        })
        .then(res => res.json())
        .then(data => {
            if (data.redirect) {
                window.location.href = data.redirect;
            } else if (data.attempt_id) {
                window.location.href = `/my-courses/quiz/attempt/${data.attempt_id}`;
            } else {
                alert(data.message || 'কিছু একটা সমস্যা হয়েছে।');
            }
        });
    }
</script>
@endsection