<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LiveClass;
use App\Models\Product;
use Carbon\Carbon;
use Illuminate\Http\Request;

/**
 * Course-wise Live Class (Manage Course → Live Class ট্যাব থেকে AJAX এ চলে)
 */
class LiveClassController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:edit course');
    }

    public function store(Request $request, Product $course)
    {
        $data = $this->validated($request);

        $liveClass = $course->liveClasses()->create($data);

        return response()->json([
            'success' => true,
            'message' => 'Live class তৈরি হয়েছে।',
            'live_class' => $liveClass,
        ]);
    }

    public function update(Request $request, LiveClass $liveClass)
    {
        $liveClass->update($this->validated($request));

        return response()->json(['success' => true, 'message' => 'Live class আপডেট হয়েছে।']);
    }

    // শুধু মিটিং লিংক দেওয়া / বদলানো (টেবিল থেকেই দ্রুত)
    public function updateLink(Request $request, LiveClass $liveClass)
    {
        $request->validate(['meeting_link' => 'nullable|url|max:1000'], [
            'meeting_link.url' => 'সঠিক লিংক দিন (https:// দিয়ে শুরু)।',
        ]);

        $liveClass->update(['meeting_link' => $request->meeting_link ?: null]);

        return response()->json([
            'success' => true,
            'message' => $liveClass->meeting_link ? 'লিংক সেভ হয়েছে — ছাত্ররা এখন দেখতে পাবে।' : 'লিংক সরিয়ে দেওয়া হয়েছে।',
        ]);
    }

    public function destroy(LiveClass $liveClass)
    {
        $liveClass->delete();

        return response()->json(['success' => true, 'message' => 'Live class মুছে ফেলা হয়েছে।']);
    }

    private function validated(Request $request): array
    {
        $request->validate([
            'title'        => 'required|string|max:255',
            'description'  => 'nullable|string|max:5000',
            'class_date'   => 'required|date',
            'start_time'   => 'required|date_format:H:i',
            'end_time'     => 'required|date_format:H:i',
            'meeting_link' => 'nullable|url|max:1000',
            'enroll_start' => 'required|date',
            'enroll_end'   => 'required|date|after_or_equal:enroll_start',
            'status'       => 'nullable|boolean',
        ], [
            'title.required'             => 'ক্লাসের নাম দিন।',
            'class_date.required'        => 'ক্লাসের তারিখ দিন।',
            'start_time.required'        => 'শুরুর সময় দিন।',
            'end_time.required'          => 'শেষের সময় দিন।',
            'meeting_link.url'           => 'সঠিক লিংক দিন (https:// দিয়ে শুরু)।',
            'enroll_start.required'      => 'Enrollment শুরুর তারিখ দিন।',
            'enroll_end.required'        => 'Enrollment শেষের তারিখ দিন।',
            'enroll_end.after_or_equal'  => 'Enrollment শেষের তারিখ শুরুর তারিখের আগে হতে পারে না।',
        ]);

        $start = Carbon::parse($request->class_date . ' ' . $request->start_time);
        $end   = Carbon::parse($request->class_date . ' ' . $request->end_time);

        if ($end->lessThanOrEqualTo($start)) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'end_time' => 'শেষের সময় শুরুর সময়ের পরে হতে হবে।',
            ]);
        }

        return [
            'title'        => $request->title,
            'description'  => $request->description,
            'start_at'     => $start,
            'end_at'       => $end,
            'meeting_link' => $request->meeting_link ?: null,
            'enroll_start' => $request->enroll_start,
            'enroll_end'   => $request->enroll_end,
            'status'       => $request->boolean('status', true) ? 1 : 0,
        ];
    }
}
