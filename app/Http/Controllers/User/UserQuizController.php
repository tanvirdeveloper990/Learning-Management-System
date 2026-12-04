<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Quiz;
use App\Models\QuizAttemptFile;
use App\Models\QuizQuestionFile;
use App\Models\QuizUserAttempt;
use App\Models\QuizUserAttemptAnswer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class UserQuizController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    // ✅ Quiz start (naya attempt othoba running attempt resume)
    public function start(Quiz $quiz)
    {
        $userId = Auth::id();
        $course = $quiz->product;

        if (!$course || !$course->isPurchasedBy($userId)) {
            return response()->json(['message' => 'আপনি এই কোর্সটি এখনো purchase করেননি।'], 403);
        }

        // Age theke kono in-progress attempt thakle, seta expire hoye jai naki check
        $existing = QuizUserAttempt::where('user_id', $userId)
            ->where('quiz_id', $quiz->id)
            ->where('status', 'in_progress')
            ->latest()
            ->first();

        if ($existing) {
            if (!$existing->isExpired()) {
                // Age theke chalu attempt ache, sheta e resume korano hocche
                return response()->json(['attempt_id' => $existing->id]);
            }
            // Expired thakle seta close kore dicche
            $this->closeAttempt($existing);
        }

        // ✅ File-based কুইজ একবারই জমা দেওয়া যায় — আগে জমা দিয়ে থাকলে রেজাল্ট পেজে পাঠানো
        if ($quiz->isFileBased()) {
            $submitted = QuizUserAttempt::where('user_id', $userId)
                ->where('quiz_id', $quiz->id)
                ->whereIn('status', ['completed', 'expired'])
                ->latest()
                ->first();

            if ($submitted) {
                return response()->json(['redirect' => route('user.quiz.result', $submitted->id)]);
            }
        }

        $totalQuestions = $quiz->questions()->count();

        if ($totalQuestions === 0) {
            return response()->json(['message' => 'এই কুইজে এখনো কোনো প্রশ্ন যোগ করা হয়নি।'], 422);
        }

        $attempt = QuizUserAttempt::create([
            'user_id'         => $userId,
            'quiz_id'         => $quiz->id,
            'product_id'      => $course->id,
            'started_at'      => now(),
            'expires_at'      => now()->addMinutes($quiz->durationMinutes()),
            'total_questions' => $totalQuestions,
            'status'          => 'in_progress',
        ]);

        return response()->json(['attempt_id' => $attempt->id]);
    }

    // ✅ Quiz attempt page (timer + question by question UI)
    public function attempt($attemptId)
    {
        $attempt = QuizUserAttempt::where('user_id', Auth::id())->with('quiz')->findOrFail($attemptId);

        if ($attempt->status !== 'in_progress') {
            return redirect()->route('user.quiz.result', $attempt->id);
        }

        if ($attempt->isExpired()) {
            $this->closeAttempt($attempt);
            return redirect()->route('user.quiz.result', $attempt->id);
        }

        if ($attempt->quiz->isFileBased()) {
            $attempt->load('files');

            return view('user.quiz.file-attempt', [
                'attempt'          => $attempt,
                'quiz'             => $attempt->quiz,
                'questions'        => $attempt->quiz->fileQuestions()->with('files')->get(),
                'remainingSeconds' => $attempt->remainingSeconds(),
            ]);
        }

        return view('user.quiz.attempt', [
            'attempt'         => $attempt,
            'quiz'            => $attempt->quiz,
            'totalQuestions'  => $attempt->total_questions,
            'remainingSeconds'=> $attempt->remainingSeconds(),
        ]);
    }

    // ✅ Nirdishto index er question load kora (AJAX)
    public function question($attemptId, $index)
    {
        $attempt = QuizUserAttempt::where('user_id', Auth::id())->findOrFail($attemptId);

        if ($attempt->status !== 'in_progress' || $attempt->isExpired()) {
            $this->closeAttempt($attempt);
            return response()->json(['finished' => true]);
        }

        $questions = $attempt->quiz->questions()->with('options')->orderBy('serial')->get();
        $index = (int) $index;

        if ($index >= $questions->count()) {
            return response()->json(['finished' => true]);
        }

        $question = $questions[$index];

        // ei question e age answer deya hoye thakle, seta o pathano hocche (page reload hole state thik thake)
        $existingAnswer = QuizUserAttemptAnswer::where('attempt_id', $attempt->id)
            ->where('quiz_question_id', $question->id)
            ->first();

        return response()->json([
            'finished'         => false,
            'index'            => $index,
            'total'            => $questions->count(),
            'question_id'      => $question->id,
            'question_text'    => $question->question,
            'type'             => $question->type,
            'options'          => $question->type === 'mcq'
                ? $question->options->map(fn($o) => ['id' => $o->id, 'text' => $o->option_text])
                : [],
            'selected_option_id' => $existingAnswer->quiz_option_id ?? null,
            'text_answer'      => $existingAnswer->text_answer ?? null,
            'remaining_seconds'=> $attempt->remainingSeconds(),
        ]);
    }

    // ✅ Ekta question er answer submit kora (AJAX, one at a time)
    public function submitAnswer(Request $request, $attemptId)
    {
        $attempt = QuizUserAttempt::where('user_id', Auth::id())->findOrFail($attemptId);

        if ($attempt->status !== 'in_progress' || $attempt->isExpired()) {
            $this->closeAttempt($attempt);
            return response()->json(['finished' => true, 'message' => 'সময় শেষ হয়ে গেছে।'], 422);
        }

        $request->validate([
            'question_id' => 'required|exists:quiz_questions,id',
            'option_id'   => 'nullable|exists:quiz_options,id',
            'text_answer' => 'nullable|string',
        ]);

        $question = $attempt->quiz->questions()->findOrFail($request->question_id);

        $isCorrect = false;

        if ($question->type === 'mcq' && $request->option_id) {
            $option = $question->options()->find($request->option_id);
            $isCorrect = $option && $option->is_correct;
        } elseif ($question->type === 'text' && $request->text_answer) {
            $isCorrect = trim(mb_strtolower($request->text_answer)) === trim(mb_strtolower($question->answer_text));
        }

        QuizUserAttemptAnswer::updateOrCreate(
            [
                'attempt_id'       => $attempt->id,
                'quiz_question_id' => $question->id,
            ],
            [
                'quiz_option_id' => $request->option_id ?: null,
                'text_answer'    => $request->text_answer ?: null,
                'is_correct'     => $isCorrect,
            ]
        );

        return response()->json(['success' => true]);
    }

    // ✅ Quiz shesh kora (last question er por athoba time out hole)
    public function finish($attemptId)
    {
        $attempt = QuizUserAttempt::where('user_id', Auth::id())->findOrFail($attemptId);

        if ($attempt->status === 'in_progress') {
            $this->closeAttempt($attempt);
        }

        return response()->json(['redirect' => route('user.quiz.result', $attempt->id)]);
    }

    // ✅ Result page
    public function result($attemptId)
    {
        $attempt = QuizUserAttempt::where('user_id', Auth::id())
            ->with(['quiz.questions.options', 'answers'])
            ->findOrFail($attemptId);

        // In-progress obostay keu direct result URL e chole ele, auto-close kore dicche
        if ($attempt->status === 'in_progress') {
            $this->closeAttempt($attempt);
            $attempt->refresh();
        }

        if ($attempt->quiz->isFileBased()) {
            $attempt->load('files');

            return view('user.quiz.file-result', [
                'attempt'   => $attempt,
                'quiz'      => $attempt->quiz,
                'questions' => $attempt->quiz->fileQuestions()->with('files')->get(),
            ]);
        }

        $questions = $attempt->quiz->questions;
        $answersByQuestion = $attempt->answers->keyBy('quiz_question_id');

        return view('user.quiz.result', compact('attempt', 'questions', 'answersByQuestion'));
    }

    // ── Helper: attempt ke close kore final score calculate kora ──
    private function closeAttempt(QuizUserAttempt $attempt)
    {
        if ($attempt->quiz && $attempt->quiz->isFileBased()) {
            $attempt->update([
                'submitted_at' => $attempt->submitted_at ?? now(),
                'status'       => $attempt->isExpired() ? 'expired' : 'completed',
            ]);
            return;
        }

        $answers = QuizUserAttemptAnswer::where('attempt_id', $attempt->id)->get();

        $correct = $answers->where('is_correct', true)->count();
        $answeredCount = $answers->count();
        $wrong = $answeredCount - $correct;
        $skipped = max(0, $attempt->total_questions - $answeredCount);

        $attempt->update([
            'correct_answers' => $correct,
            'wrong_answers'   => $wrong,
            'skipped_answers' => $skipped,
            'submitted_at'    => now(),
            'status'          => $attempt->isExpired() ? 'expired' : 'completed',
        ]);
    }

    /* ==================================================================
       FILE-BASED QUIZ
       ছাত্র প্রশ্নের ফাইল দেখে/ডাউনলোড করে, তারপর সময়ের মধ্যে নিজের উত্তরের
       ফাইল (এক বা একাধিক, কোনো সাইজ লিমিট নেই) আপলোড করে জমা দেয়।
    ================================================================== */

    // প্রশ্নের ফাইল দেখা (inline) বা ?download=1 দিলে ডাউনলোড
    public function questionFile(Request $request, $attemptId, QuizQuestionFile $file)
    {
        $attempt = QuizUserAttempt::where('user_id', Auth::id())->findOrFail($attemptId);

        // ফাইলটা এই attempt এর কুইজেরই কিনা
        abort_unless($file->question && $file->question->quiz_id === $attempt->quiz_id, 404);
        abort_unless(Storage::disk('local')->exists($file->file_path), 404);

        $path = Storage::disk('local')->path($file->file_path);

        if ($request->boolean('download')) {
            return response()->download($path, $file->original_name);
        }

        return response()->file($path, [
            'Content-Type'           => $file->mime_type ?: 'application/octet-stream',
            'Content-Disposition'    => 'inline; filename="' . addslashes($file->original_name) . '"',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    // উত্তরের ফাইল আপলোড — প্রতি request এ ১টা ফাইল (frontend progress সহ একটার পর একটা পাঠায়)
    public function uploadAnswerFile(Request $request, $attemptId)
    {
        $attempt = QuizUserAttempt::where('user_id', Auth::id())->with('quiz')->findOrFail($attemptId);

        if (!$attempt->quiz->isFileBased()) {
            return response()->json(['message' => 'এই কুইজে ফাইল আপলোড করা যায় না।'], 422);
        }

        if (!$attempt->canUpload()) {
            if ($attempt->status === 'in_progress') {
                $this->closeAttempt($attempt);
            }
            return response()->json([
                'finished' => true,
                'message'  => 'সময় শেষ হয়ে গেছে, এখন আর ফাইল আপলোড করা যাবে না।',
                'redirect' => route('user.quiz.result', $attempt->id),
            ], 422);
        }

        $request->validate([
            'file' => 'required|file', // কোনো সাইজ / টাইপ লিমিট নেই
        ], [
            'file.required' => 'ফাইল পাওয়া যায়নি।',
            'file.file'     => 'ফাইলটা আপলোড হয়নি — হয়তো সার্ভারের আপলোড লিমিটের চেয়ে বড়।',
        ]);

        $upload = $request->file('file');
        $path = $upload->store('quiz-answers/' . $attempt->quiz_id . '/' . $attempt->id, 'local');

        $file = $attempt->files()->create([
            'file_path'     => $path,
            'original_name' => $upload->getClientOriginalName(),
            'mime_type'     => $upload->getClientMimeType(),
            'size'          => $upload->getSize(),
        ]);

        return response()->json([
            'success' => true,
            'file'    => $this->answerFilePayload($attempt, $file),
        ]);
    }

    // জমা দেওয়ার আগে ভুল ফাইল মুছে ফেলা
    public function deleteAnswerFile($attemptId, QuizAttemptFile $file)
    {
        $attempt = QuizUserAttempt::where('user_id', Auth::id())->findOrFail($attemptId);

        abort_unless($file->attempt_id === $attempt->id, 404);

        if ($attempt->status !== 'in_progress' || $attempt->isExpired()) {
            return response()->json(['message' => 'জমা দেওয়ার পর বা সময় শেষ হলে ফাইল মোছা যাবে না।'], 422);
        }

        Storage::disk('local')->delete($file->file_path);
        $file->delete();

        return response()->json(['success' => true]);
    }

    // নিজের আপলোড করা উত্তরের ফাইল দেখা
    public function answerFile(Request $request, $attemptId, QuizAttemptFile $file)
    {
        $attempt = QuizUserAttempt::where('user_id', Auth::id())->findOrFail($attemptId);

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

    // চূড়ান্ত জমা
    public function submitFiles($attemptId)
    {
        $attempt = QuizUserAttempt::where('user_id', Auth::id())->with('quiz')->findOrFail($attemptId);

        if ($attempt->status !== 'in_progress') {
            return response()->json(['redirect' => route('user.quiz.result', $attempt->id)]);
        }

        if ($attempt->files()->count() === 0 && !$attempt->isExpired()) {
            return response()->json(['message' => 'জমা দেওয়ার আগে অন্তত ১টা উত্তরের ফাইল আপলোড করো।'], 422);
        }

        $this->closeAttempt($attempt);

        return response()->json(['redirect' => route('user.quiz.result', $attempt->id)]);
    }

    private function answerFilePayload(QuizUserAttempt $attempt, QuizAttemptFile $file): array
    {
        [$icon, $color] = file_type_icon($file->extension());

        return [
            'id'         => $file->id,
            'name'       => $file->original_name,
            'size'       => $file->humanSize(),
            'icon'       => $icon,
            'color'      => $color,
            'url'        => route('user.quiz.answer-file', [$attempt->id, $file->id]),
            'delete_url' => route('user.quiz.answer-file.delete', [$attempt->id, $file->id]),
        ];
    }
}
