@extends('user.layouts.app')

@section('title', $quiz->title . ' — Result')

@section('styles')
<style>
    .fr-card { background:#fff; border-radius:18px; box-shadow:0 4px 22px rgba(30,27,75,.06); border:1px solid #eef0f7; }
    .fr-file { display:flex; align-items:center; gap:12px; padding:10px 12px; border:1px solid #eef0f7; border-radius:12px; background:#fff; }
    .fr-file:hover { border-color:#c7d2fe; background:#fafaff; }
    .fr-file .fr-ico { font-size:20px; width:26px; text-align:center; flex-shrink:0; }
    .fr-file .fr-name { flex:1; min-width:0; font-size:13.5px; font-weight:600; color:#1e1b4b; overflow:hidden; text-overflow:ellipsis; white-space:nowrap; }
    .fr-file .fr-size { font-size:11.5px; color:#94a3b8; flex-shrink:0; }
    .fr-marks-ring { width:150px; height:150px; border-radius:50%; margin:0 auto; display:flex; flex-direction:column;
                     align-items:center; justify-content:center; background:conic-gradient(#6366f1 var(--pct), #e0e7ff 0); position:relative; }
    .fr-marks-ring::before { content:''; position:absolute; inset:12px; border-radius:50%; background:#fff; }
    .fr-marks-ring > * { position:relative; }
</style>
@endsection

@section('content')

@php
    $reviewed = $attempt->isReviewed();
    $pct = ($reviewed && $attempt->full_marks > 0) ? min(100, round($attempt->marks / $attempt->full_marks * 100)) : 0;
@endphp

<div class="container mx-auto px-4 py-6 max-w-4xl">

    <div class="fr-card p-6 mb-5">
        <div class="flex flex-col md:flex-row md:items-center gap-6">
            <div class="flex-1">
                <span class="text-[11px] font-bold px-2 py-0.5 rounded-md bg-sky-100 text-sky-700"><i class="fas fa-file-arrow-up mr-1"></i>FILE BASED QUIZ</span>
                <h2 class="text-xl font-bold text-gray-800 mt-2">{{ $quiz->title }}</h2>
                <p class="text-sm text-gray-400">{{ $attempt->product->name ?? '' }}</p>

                <div class="mt-4 space-y-1.5 text-sm text-gray-600">
                    <div><i class="fas fa-clock w-5 text-indigo-400"></i> জমা দেওয়ার সময়: <b>{{ $attempt->submitted_at?->format('d M Y, h:i A') ?? '—' }}</b></div>
                    <div><i class="fas fa-paperclip w-5 text-indigo-400"></i> জমা দেওয়া ফাইল: <b>{{ $attempt->files->count() }}টা</b></div>
                    <div>
                        @if ($attempt->status === 'expired')
                            <span class="inline-block text-xs font-bold px-2.5 py-1 rounded-full bg-amber-100 text-amber-800">
                                <i class="fas fa-hourglass-end mr-1"></i> সময় শেষে auto-submit হয়েছে
                            </span>
                        @else
                            <span class="inline-block text-xs font-bold px-2.5 py-1 rounded-full bg-green-100 text-green-700">
                                <i class="fas fa-circle-check mr-1"></i> সফলভাবে জমা হয়েছে
                            </span>
                        @endif
                    </div>
                </div>
            </div>

            <div class="text-center md:w-56">
                @if ($reviewed)
                    <div class="fr-marks-ring" style="--pct: {{ $attempt->full_marks ? $pct : 100 }}%;">
                        <div class="text-3xl font-black text-indigo-600">{{ $attempt->marksLabel() }}</div>
                        <div class="text-xs text-gray-400 font-semibold">Marks</div>
                    </div>
                    <div class="text-xs text-gray-400 mt-2">মূল্যায়ন: {{ $attempt->reviewed_at?->format('d M Y') }}</div>
                @else
                    <div class="w-36 h-36 mx-auto rounded-full bg-amber-50 border-4 border-amber-200 flex flex-col items-center justify-center">
                        <i class="fas fa-hourglass-half text-3xl text-amber-500 mb-1"></i>
                        <div class="text-xs font-bold text-amber-700">মূল্যায়ন চলছে</div>
                    </div>
                    <div class="text-xs text-gray-400 mt-2">শিক্ষক খাতা দেখে মার্কস দিলে এখানে দেখাবে।</div>
                @endif
            </div>
        </div>

        @if ($reviewed && $attempt->feedback)
            <div class="mt-5 p-4 rounded-xl bg-indigo-50 text-indigo-900 text-sm leading-relaxed" style="white-space: pre-line;"><b><i class="fas fa-comment-dots mr-1"></i> শিক্ষকের মন্তব্য:</b>
{{ $attempt->feedback }}</div>
        @endif
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
        <div class="fr-card p-5">
            <h3 class="font-bold text-gray-800 mb-3"><i class="fas fa-cloud-arrow-up text-violet-500 mr-1"></i> তোমার জমা দেওয়া উত্তর</h3>
            <div class="space-y-2">
                @forelse ($attempt->files as $file)
                    @php [$icon, $color] = file_type_icon($file->extension()); @endphp
                    <div class="fr-file">
                        <i class="fas {{ $icon }} fr-ico" style="color: {{ $color }}"></i>
                        <a href="{{ route('user.quiz.answer-file', [$attempt->id, $file->id]) }}" target="_blank" class="fr-name hover:underline">{{ $file->original_name }}</a>
                        <span class="fr-size">{{ $file->humanSize() }}</span>
                    </div>
                @empty
                    <p class="text-sm text-gray-400 text-center py-4">কোনো ফাইল জমা দেওয়া হয়নি।</p>
                @endforelse
            </div>
        </div>

        <div class="fr-card p-5">
            <h3 class="font-bold text-gray-800 mb-3"><i class="fas fa-file-lines text-indigo-500 mr-1"></i> প্রশ্নের ফাইল</h3>
            <div class="space-y-2">
                @foreach ($questions as $question)
                    @foreach ($question->files as $file)
                        @php [$icon, $color] = file_type_icon($file->extension()); @endphp
                        <div class="fr-file">
                            <i class="fas {{ $icon }} fr-ico" style="color: {{ $color }}"></i>
                            <a href="{{ route('user.quiz.question-file', [$attempt->id, $file->id]) }}" target="_blank" class="fr-name hover:underline">{{ $file->original_name }}</a>
                            <a href="{{ route('user.quiz.question-file', [$attempt->id, $file->id]) }}?download=1" class="text-emerald-600 text-sm" title="ডাউনলোড"><i class="fas fa-download"></i></a>
                        </div>
                    @endforeach
                @endforeach
            </div>
        </div>
    </div>

    <div class="text-center mt-6">
        <a href="{{ route('user.courses.show', $attempt->product->slug) }}" class="inline-block text-indigo-600 font-semibold hover:underline">
            <i class="fas fa-angle-left mr-1"></i> কোর্সে ফিরে যাও
        </a>
    </div>
</div>

@endsection
