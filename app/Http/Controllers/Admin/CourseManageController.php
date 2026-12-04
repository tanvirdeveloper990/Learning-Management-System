<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;

class CourseManageController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:edit course');
    }

    public function index(Product $course)
    {
        $course->load(['lessons.modules.files', 'quizzes.questions.options', 'quizzes.questions.files']);

        // Live Class ট্যাব: নতুন ক্লাস উপরে না, তারিখ অনুযায়ী (আসন্ন আগে, শেষ হওয়াগুলো পরে)
        $liveClasses = $course->liveClasses()->get()
            ->sortBy(fn($c) => [$c->status() === 'ended' ? 1 : 0, $c->status() === 'ended' ? -$c->start_at->timestamp : $c->start_at->timestamp])
            ->values();

        // নতুন ক্লাসের ফর্মে আগের ক্লাসের enrollment window default হিসেবে
        $lastLiveClass = $course->liveClasses()->latest('id')->first();

        return view('admin.courses.manage', compact('course', 'liveClasses', 'lastLiveClass'));
    }
}