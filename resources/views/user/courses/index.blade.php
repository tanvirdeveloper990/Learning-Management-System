@extends('user.layouts.app')

@section('title', 'My Courses')

@section('content')

<div class="content-header px-4 py-4">
    <div class="container mx-auto">
        <div class="flex flex-col md:flex-row md:justify-between md:items-center mb-4">
            <h1 class="text-2xl font-bold text-gray-800 mb-2 md:mb-0">My Courses</h1>
            <nav class="text-gray-500 text-sm">
                <ol class="flex space-x-2">
                    <li><a href="{{ route('dashboard') }}" class="hover:text-gray-700">Home</a></li>
                    <li>/</li>
                    <li class="text-gray-700 font-semibold">My Courses</li>
                </ol>
            </nav>
        </div>
    </div>
</div>

<section class="content px-4 py-4">
    <div class="container mx-auto">

        @if ($upcomingLiveClasses->isNotEmpty())
            <div class="bg-white rounded-2xl shadow p-5 mb-6">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="font-bold text-gray-800"><i class="fas fa-tower-broadcast text-red-500 mr-1"></i> Live Class Schedule</h2>
                    <span class="text-xs font-semibold px-2.5 py-1 rounded-full bg-indigo-50 text-indigo-700">{{ $upcomingLiveClasses->count() }}টা আসন্ন ক্লাস</span>
                </div>
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-x-4">
                    @foreach ($upcomingLiveClasses as $lc)
                        <div class="mb-3">@include('user.courses.partials.live-class-item', ['lc' => $lc, 'showCourse' => true])</div>
                    @endforeach
                </div>
            </div>
        @endif

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">

            @forelse ($courses as $course)
                @php
                    $totalModules = $course->lessons->sum(fn($l) => $l->modules->count());
                    $totalQuizzes = $course->quizzes->count();
                @endphp
                <div class="bg-white rounded-2xl shadow overflow-hidden hover:shadow-lg transition">
                    <img src="{{ $course->featured_image_1 ? Storage::url($course->featured_image_1) : 'https://images.unsplash.com/photo-1522202176988-66273c2fd55f?w=500&h=300&fit=crop&auto=format&q=80' }}"
                        class="w-full h-40 object-cover">
                    <div class="p-4">
                        <div class="flex items-center gap-2 mb-2">
                            @if ($course->category)
                                <span class="text-xs font-semibold px-2 py-1 rounded-full bg-indigo-100 text-indigo-700">{{ $course->category->name }}</span>
                            @endif
                        </div>
                        <h3 class="font-bold text-gray-800 mb-2 line-clamp-2">{{ $course->name }}</h3>
                        <div class="flex items-center gap-3 text-xs text-gray-500 mb-4">
                            <span><i class="fas fa-video mr-1"></i>{{ $totalModules }} Classes</span>
                            <span><i class="fas fa-file-alt mr-1"></i>{{ $totalQuizzes }} Quiz</span>
                        </div>
                        <a href="{{ route('user.courses.show', $course->slug) }}" class="block text-center bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-2 rounded-xl transition">
                            <i class="fas fa-play-circle mr-1"></i> Continue Learning
                        </a>
                    </div>
                </div>
            @empty
                <div class="col-span-full text-center py-16 bg-white rounded-2xl shadow text-gray-400">
                    <i class="fas fa-graduation-cap fa-3x mb-3 block"></i>
                    এখনো কোনো কোর্স purchase করা হয়নি।
                    <a href="{{ route('all.courses') }}" class="text-indigo-600 font-semibold block mt-2">সব কোর্স দেখুন</a>
                </div>
            @endforelse

        </div>

    </div>
</section>

@endsection

@section('scripts')
@include('user.courses.partials.live-class-assets')
@endsection
