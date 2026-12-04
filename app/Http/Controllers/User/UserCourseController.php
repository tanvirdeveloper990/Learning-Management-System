<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\LiveClass;
use App\Models\Module;
use App\Models\ModuleFile;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class UserCourseController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    // ✅ Purchased course list
    public function index()
    {
        $userId = Auth::id();

        $courseIds = Order::where('user_id', $userId)
            ->where('type', 'course')
            ->where('payment_status', 'paid')
            ->with('orderItems')
            ->get()
            ->pluck('orderItems')
            ->flatten()
            ->pluck('product_id')
            ->unique();

        $courses = Product::whereIn('id', $courseIds)
            ->where('type', 'course')
            ->with(['category', 'preparationCategory', 'instructor', 'years', 'lessons.modules', 'quizzes'])
            ->latest()
            ->get();

        // এই ছাত্রের সব কোর্সের আসন্ন / চলমান লাইভ ক্লাস (enrollment window অনুযায়ী)
        $upcomingLiveClasses = LiveClass::visibleToUser($userId)
            ->whereIn('product_id', $courseIds)
            ->where('end_at', '>=', now())
            ->with('product:id,name,slug')
            ->orderBy('start_at')
            ->get();

        return view('user.courses.index', compact('courses', 'upcomingLiveClasses'));
    }

    // ✅ Purchased course detail (all paid modules unlocked)
    public function show($slug)
    {
        $userId = Auth::id();

        $course = Product::where('type', 'course')
            ->where('slug', $slug)
            ->with([
                'instructor',
                'years',
                'category',
                'preparationCategory',
                'lessons.modules.files',
                'quizzes.questions',
            ])
            ->firstOrFail();

        // ✅ Access check — purchase na korle course dhukte parbe na
        if (!$course->isPurchasedBy($userId)) {
            return redirect()->route('user.courses.index')
                ->with('error', 'এই কোর্সটি আপনি এখনো purchase করেননি।');
        }

        $totalModules = $course->lessons->sum(fn($lesson) => $lesson->modules->count());
        $totalQuizzes = $course->quizzes->count();

        // প্রতিটা কুইজে এই ছাত্রের সর্বশেষ attempt (File-based কুইজে স্ট্যাটাস/মার্কস দেখানোর জন্য)
        $latestAttempts = \App\Models\QuizUserAttempt::where('user_id', $userId)
            ->where('product_id', $course->id)
            ->latest('id')
            ->get()
            ->unique('quiz_id')
            ->keyBy('quiz_id');

        $liveClasses = LiveClass::visibleToUser($userId)
            ->where('product_id', $course->id)
            ->orderBy('start_at')
            ->get();

        return view('user.courses.show', compact('course', 'totalModules', 'totalQuizzes', 'latestAttempts', 'liveClasses'));
    }

    // ✅ Protected: audio/file module stream/download (শুধু purchase করা user access পাবে)
    public function streamModule(Module $module)
    {
        $userId = Auth::id();
        $module->load('lesson.product', 'files');

        $course = $module->lesson->product;

        if (!$course || !$course->isPurchasedBy($userId)) {
            abort(403, 'You do not have access to this content.');
        }

        // Video type হলে সরাসরি youtube link ফেরত দেওয়া হচ্ছে (front-end embed করবে)
        if ($module->type === 'video') {
            return response()->json(['type' => 'video', 'video_link' => $module->video_link]);
        }

        // Audio/File type হলে file list পাঠানো হচ্ছে — actual stream আলাদা route দিয়ে হবে
        $files = $module->files->map(function ($file) {
            return [
                'id'   => $file->id,
                'name' => $file->original_name,
                'url'  => route('user.module.file.stream', $file->id),
            ];
        });

        return response()->json(['type' => $module->type, 'files' => $files]);
    }

    // ✅ Protected: actual file stream (inline, download না — audio/file দুটোর জন্যই)
    public function streamFile(ModuleFile $file)
    {
        $userId = Auth::id();
        $file->load('module.lesson.product');

        $course = $file->module->lesson->product ?? null;

        if (!$course || !$course->isPurchasedBy($userId)) {
            abort(403);
        }

        if (!Storage::disk('public')->exists($file->file_path)) {
            abort(404);
        }

        $path = Storage::disk('public')->path($file->file_path);
        $mime = Storage::disk('public')->mimeType($file->file_path);

        // inline serve — attachment na, jate direct download link click e save na hoy
        return response()->file($path, [
            'Content-Type'        => $mime,
            'Content-Disposition' => 'inline; filename="' . $file->original_name . '"',
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control'       => 'no-store, no-cache, must-revalidate, max-age=0',
        ]);
    }
}