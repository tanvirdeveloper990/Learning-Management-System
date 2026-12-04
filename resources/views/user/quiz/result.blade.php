@extends('user.layouts.app')

@section('title', 'Quiz Result')

@section('content')

<div class="container mx-auto px-4 py-6 max-w-3xl">

    <div class="bg-white rounded-2xl shadow p-6 mb-6 text-center">
        <h2 class="text-xl font-bold text-gray-800 mb-1">{{ $attempt->quiz->title }} — Result</h2>
        <p class="text-sm text-gray-400 mb-4">
            {{ $attempt->status === 'expired' ? 'সময় শেষ হয়ে যাওয়ায় কুইজ auto-submit হয়েছে' : 'Quiz সফলভাবে জমা হয়েছে' }}
        </p>

        <div class="grid grid-cols-3 gap-4">
            <div class="bg-green-50 rounded-xl p-4">
                <div class="text-2xl font-black text-green-600">{{ $attempt->correct_answers }}</div>
                <div class="text-xs text-green-700 font-semibold">Correct</div>
            </div>
            <div class="bg-red-50 rounded-xl p-4">
                <div class="text-2xl font-black text-red-500">{{ $attempt->wrong_answers }}</div>
                <div class="text-xs text-red-600 font-semibold">Wrong</div>
            </div>
            <div class="bg-gray-100 rounded-xl p-4">
                <div class="text-2xl font-black text-gray-500">{{ $attempt->skipped_answers }}</div>
                <div class="text-xs text-gray-600 font-semibold">Skipped</div>
            </div>
        </div>

        <a href="{{ route('user.courses.show', $attempt->product->slug) }}" class="inline-block mt-6 text-indigo-600 font-semibold hover:underline">
            <i class="fas fa-angle-left me-1"></i> কোর্সে ফিরে যাও
        </a>
    </div>

    <div class="bg-white rounded-2xl shadow p-5">
        <h3 class="font-semibold text-gray-800 mb-4">Answer Breakdown</h3>

        <div class="space-y-4">
            @foreach ($questions as $i => $question)
                @php $answer = $answersByQuestion->get($question->id); @endphp

                <div class="border rounded-xl p-4 {{ !$answer ? 'border-gray-200 bg-gray-50' : ($answer->is_correct ? 'border-green-200 bg-green-50' : 'border-red-200 bg-red-50') }}">
                    <div class="flex items-start justify-between mb-2">
                        <p class="font-semibold text-gray-800 text-sm">{{ $i + 1 }}. {{ $question->question }}</p>
                        @if (!$answer)
                            <span class="text-xs px-2 py-1 rounded-full bg-gray-200 text-gray-600 font-semibold shrink-0 ml-2">Skipped</span>
                        @elseif ($answer->is_correct)
                            <span class="text-xs px-2 py-1 rounded-full bg-green-200 text-green-700 font-semibold shrink-0 ml-2"><i class="fas fa-check"></i> Correct</span>
                        @else
                            <span class="text-xs px-2 py-1 rounded-full bg-red-200 text-red-700 font-semibold shrink-0 ml-2"><i class="fas fa-times"></i> Wrong</span>
                        @endif
                    </div>

                    @if ($question->type === 'mcq')
                        <ul class="text-sm space-y-1 mt-2">
                            @foreach ($question->options as $opt)
                                @php
                                    $isSelected = $answer && $answer->quiz_option_id === $opt->id;
                                @endphp
                                <li class="flex items-center gap-2 {{ $opt->is_correct ? 'text-green-700 font-semibold' : ($isSelected ? 'text-red-600 font-semibold' : 'text-gray-500') }}">
                                    @if ($opt->is_correct)
                                        <i class="fas fa-check-circle"></i>
                                    @elseif ($isSelected)
                                        <i class="fas fa-times-circle"></i>
                                    @else
                                        <i class="far fa-circle"></i>
                                    @endif
                                    {{ $opt->option_text }}
                                    @if ($isSelected) <span class="text-xs">(তোমার উত্তর)</span> @endif
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <div class="text-sm mt-2 space-y-1">
                            <p class="text-gray-600">তোমার উত্তর: <span class="font-medium">{{ $answer->text_answer ?? '—' }}</span></p>
                            <p class="text-green-700">সঠিক উত্তর: <span class="font-medium">{{ $question->answer_text }}</span></p>
                        </div>
                    @endif
                </div>
            @endforeach
        </div>
    </div>

</div>

@endsection