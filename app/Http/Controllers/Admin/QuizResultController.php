<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Quiz;
use App\Models\QuizAttemptFile;
use App\Models\QuizUserAttempt;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use ZipArchive;

/**
 * File-based কুইজের রেজাল্ট: ছাত্রদের জমা দেওয়া উত্তরের ফাইল দেখা ও মার্কস দেওয়া।
 */
class QuizResultController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:edit course');
    }

    public function index(Request $request)
    {
        // শুধু যে কোর্সগুলোতে File-based কুইজ আছে সেগুলো ফিল্টারে দেখানো
        $courses = Product::where('type', 'course')
            ->whereHas('quizzes', fn($q) => $q->fileBased())
            ->orderBy('name')
            ->get(['id', 'name']);

        $quizzes = $request->filled('course_id')
            ? Quiz::fileBased()->where('product_id', $request->course_id)->orderBy('serial')->get(['id', 'title'])
            : collect();

        $baseQuery = QuizUserAttempt::query()
            ->whereHas('quiz', fn($q) => $q->fileBased())
            ->whereIn('status', ['completed', 'expired'])
            ->when($request->filled('course_id'), fn($q) => $q->where('product_id', $request->course_id))
            ->when($request->filled('quiz_id'), fn($q) => $q->where('quiz_id', $request->quiz_id))
            ->when($request->filled('search'), function ($q) use ($request) {
                $term = '%' . $request->search . '%';
                $q->whereHas('user', fn($u) => $u->where('name', 'like', $term)
                    ->orWhere('phone', 'like', $term)
                    ->orWhere('email', 'like', $term));
            });

        // স্ট্যাটাস কাউন্ট (status ফিল্টার বাদে বাকি ফিল্টার অনুযায়ী)
        $stats = [
            'total'    => (clone $baseQuery)->count(),
            'pending'  => (clone $baseQuery)->whereNull('marks')->count(),
            'reviewed' => (clone $baseQuery)->whereNotNull('marks')->count(),
        ];

        $attempts = (clone $baseQuery)
            ->when($request->status === 'pending', fn($q) => $q->whereNull('marks'))
            ->when($request->status === 'reviewed', fn($q) => $q->whereNotNull('marks'))
            ->with(['user:id,name,phone,email', 'quiz:id,title,product_id', 'product:id,name'])
            ->withCount('files')
            ->orderByRaw('marks IS NULL DESC') // আগে যেগুলোর মার্কস দেওয়া বাকি
            ->latest('submitted_at')
            ->paginate(25)
            ->withQueryString();

        return view('admin.quiz-results.index', compact('attempts', 'courses', 'quizzes', 'stats'));
    }

    public function show(QuizUserAttempt $attempt)
    {
        abort_unless($attempt->quiz && $attempt->quiz->isFileBased(), 404);

        $attempt->load(['user', 'product', 'files', 'quiz.questions.files']);

        // একই কুইজে আগের মূল্যায়নের পূর্ণমান — নতুন মার্কিংয়ে default হিসেবে
        $defaultFullMarks = $attempt->full_marks ?? QuizUserAttempt::where('quiz_id', $attempt->quiz_id)
            ->whereNotNull('full_marks')
            ->latest('reviewed_at')
            ->value('full_marks');

        // পরের যেটার মার্কস দেওয়া বাকি (দ্রুত একটার পর একটা খাতা দেখার জন্য)
        $nextPending = QuizUserAttempt::where('quiz_id', $attempt->quiz_id)
            ->whereIn('status', ['completed', 'expired'])
            ->whereNull('marks')
            ->where('id', '!=', $attempt->id)
            ->oldest('submitted_at')
            ->value('id');

        return view('admin.quiz-results.show', compact('attempt', 'defaultFullMarks', 'nextPending'));
    }

    public function saveMarks(Request $request, QuizUserAttempt $attempt)
    {
        abort_unless($attempt->quiz && $attempt->quiz->isFileBased(), 404);

        $data = $request->validate([
            'marks'      => 'required|numeric|min:0',
            'full_marks' => 'nullable|numeric|gt:0',
            'feedback'   => 'nullable|string|max:5000',
        ]);

        if (!empty($data['full_marks']) && $data['marks'] > $data['full_marks']) {
            return back()->withErrors(['marks' => 'প্রাপ্ত মার্কস পূর্ণমানের চেয়ে বেশি হতে পারে না।'])->withInput();
        }

        $attempt->update([
            'marks'       => $data['marks'],
            'full_marks'  => $data['full_marks'] ?? null,
            'feedback'    => $data['feedback'] ?? null,
            'reviewed_at' => now(),
            'reviewed_by' => Auth::guard('admin')->id(),
        ]);

        if ($request->input('after') === 'next' && $request->filled('next_id')) {
            return redirect()->route('admin.quiz-results.show', $request->next_id)
                ->with('success', 'মার্কস সেভ হয়েছে। পরের খাতা খোলা হলো।');
        }

        return redirect()->route('admin.quiz-results.show', $attempt->id)->with('success', 'মার্কস সেভ হয়েছে।');
    }

    // ছাত্রের উত্তরের ফাইল দেখা / ডাউনলোড
    public function file(Request $request, QuizUserAttempt $attempt, QuizAttemptFile $file)
    {
        abort_unless($file->attempt_id === $attempt->id, 404);
        abort_unless(Storage::disk('local')->exists($file->file_path), 404);

        $path = Storage::disk('local')->path($file->file_path);

        if ($request->boolean('download')) {
            return response()->download($path, $file->original_name);
        }

        return response()->file($path, [
            'Content-Type'        => $file->mime_type ?: 'application/octet-stream',
            'Content-Disposition' => 'inline; filename="' . addslashes($file->original_name) . '"',
        ]);
    }

    // সব উত্তরের ফাইল একসাথে ZIP করে ডাউনলোড
    public function downloadAll(QuizUserAttempt $attempt)
    {
        $attempt->load('files', 'user', 'quiz');
        abort_if($attempt->files->isEmpty(), 404);

        if (!class_exists(ZipArchive::class)) {
            return back()->with('error', 'সার্ভারে ZIP (ZipArchive) এক্সটেনশন চালু নেই — ফাইলগুলো আলাদা করে ডাউনলোড করুন।');
        }

        $zipName = str($attempt->user->name ?? 'student')->slug() . '-' . str($attempt->quiz->title)->slug() . '-' . $attempt->id . '.zip';
        $tmp = tempnam(sys_get_temp_dir(), 'quizzip');

        $zip = new ZipArchive();
        $zip->open($tmp, ZipArchive::CREATE | ZipArchive::OVERWRITE);

        $used = [];
        foreach ($attempt->files as $i => $file) {
            if (!Storage::disk('local')->exists($file->file_path)) continue;

            $name = $file->original_name ?: basename($file->file_path);
            if (isset($used[$name])) {
                $name = pathinfo($name, PATHINFO_FILENAME) . '-' . ($i + 1) . '.' . pathinfo($name, PATHINFO_EXTENSION);
            }
            $used[$name] = true;

            $zip->addFile(Storage::disk('local')->path($file->file_path), $name);
        }
        $zip->close();

        return response()->download($tmp, $zipName)->deleteFileAfterSend(true);
    }
}
