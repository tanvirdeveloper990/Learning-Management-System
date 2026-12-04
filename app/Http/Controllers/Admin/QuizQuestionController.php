<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Quiz;
use App\Models\QuizQuestion;
use App\Models\QuizQuestionFile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class QuizQuestionController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:edit course');
    }

    // Bulk create multiple questions (MCQ or Text) under a quiz at once
    public function bulkStore(Request $request, Quiz $quiz)
    {
        $request->validate([
            'questions'                     => 'required|array|min:1',
            'questions.*.question'          => 'nullable|string',
            'questions.*.type'              => 'required|in:mcq,text,file',
            'questions.*.files'             => 'nullable|array',
            'questions.*.files.*'           => 'file', // কোনো সাইজ / টাইপ লিমিট নেই
            'questions.*.answer_text'       => 'nullable|string',
            'questions.*.options'           => 'nullable|array',
            'questions.*.options.*.text'    => 'nullable|string',
            'questions.*.options.*.is_correct' => 'nullable|boolean',
        ]);

        // ✅ File-based প্রশ্ন আর MCQ/Written একই কুইজে মেশানো যাবে না
        $mixError = $this->mixingError($quiz, collect($request->questions)->pluck('type'));
        if ($mixError) {
            return response()->json(['success' => false, 'message' => $mixError], 422);
        }

        // সব প্রশ্ন আগে যাচাই, তারপর সেভ — যাতে মাঝপথে fail করলে অর্ধেক প্রশ্ন সেভ না হয়ে থাকে
        foreach ($request->questions as $i => $qData) {
            $text = trim($qData['question'] ?? '');

            if ($qData['type'] !== 'file' && $text === '') {
                return response()->json(['success' => false, 'message' => 'প্রশ্নের লেখা দিতে হবে।'], 422);
            }

            if ($qData['type'] === 'file' && !$request->hasFile("questions.$i.files")) {
                return response()->json([
                    'success' => false,
                    'message' => 'File-based প্রশ্নে অন্তত ১টা প্রশ্নের ফাইল দিতে হবে।',
                ], 422);
            }
        }

        $maxSerial = $quiz->questions()->max('serial');
        $created = [];

        foreach ($request->questions as $i => $qData) {
            $qData['question'] = trim($qData['question'] ?? '');

            if ($qData['type'] === 'file') {
                // ফাইল উপরে যাচাই করা হয়েছে
            } elseif ($qData['type'] === 'mcq') {
                $options = collect($qData['options'] ?? [])->filter(fn($o) => !empty($o['text']));

                if ($options->count() < 2) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Each MCQ question needs at least 2 options: "' . $qData['question'] . '"',
                    ], 422);
                }

                if ($options->filter(fn($o) => !empty($o['is_correct']))->count() < 1) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Please mark the correct answer for: "' . $qData['question'] . '"',
                    ], 422);
                }
            } elseif (empty($qData['answer_text'])) {
                return response()->json([
                    'success' => false,
                    'message' => 'Please provide the correct answer for: "' . $qData['question'] . '"',
                ], 422);
            }

            $maxSerial++;

            $question = $quiz->questions()->create([
                'question'    => $qData['question'],
                'type'        => $qData['type'],
                'answer_text' => $qData['type'] === 'text' ? $qData['answer_text'] : null,
                'serial'      => $maxSerial,
            ]);

            if ($qData['type'] === 'mcq') {
                foreach ($qData['options'] as $opt) {
                    if (empty($opt['text'])) continue;
                    $question->options()->create([
                        'option_text' => $opt['text'],
                        'is_correct'  => !empty($opt['is_correct']),
                    ]);
                }
            }

            if ($qData['type'] === 'file') {
                $this->storeQuestionFiles($question, $request->file("questions.$i.files"));
            }

            $created[] = $question->load('options', 'files');
        }

        return response()->json([
            'success'   => true,
            'message'   => count($created) . ' question(s) added successfully!',
            'questions' => $created,
        ]);
    }

    // ✅ NEW: Update a single existing question (+ dynamic options, any count >= 2)
    public function update(Request $request, QuizQuestion $question)
    {
        $request->validate([
            'question'              => 'nullable|string',
            'type'                  => 'required|in:mcq,text,file',
            'answer_text'           => 'nullable|string',
            'options'               => 'nullable|array',
            'options.*.text'        => 'nullable|string',
            'options.*.is_correct'  => 'nullable|boolean',
        ]);

        // file ↔ MCQ/Written টাইপ বদলানো যাবে না (কুইজের ধরন বদলে যায়)
        if (($question->type === 'file') !== ($request->type === 'file')) {
            return response()->json([
                'success' => false,
                'message' => 'File-based প্রশ্নকে MCQ/Written এ (বা উল্টোটা) বদলানো যাবে না। মুছে নতুন করে যোগ করুন।',
            ], 422);
        }

        if ($request->type !== 'file' && trim((string) $request->question) === '') {
            return response()->json(['success' => false, 'message' => 'প্রশ্নের লেখা দিতে হবে।'], 422);
        }

        // File-based: শুধু নোট আপডেট হয়, ফাইল আলাদা route দিয়ে যোগ/মোছা হয়
        if ($request->type === 'file') {
            $question->update(['question' => trim((string) $request->question)]);

            return response()->json([
                'success'  => true,
                'message'  => 'Question updated successfully!',
                'question' => $question->load('files'),
            ]);
        }

        if ($request->type === 'mcq') {
            $options = collect($request->options ?? [])->filter(fn($o) => !empty($o['text']));

            if ($options->count() < 2) {
                return response()->json([
                    'success' => false,
                    'message' => 'MCQ question needs at least 2 options.',
                ], 422);
            }

            if ($options->filter(fn($o) => !empty($o['is_correct']))->count() < 1) {
                return response()->json([
                    'success' => false,
                    'message' => 'Please mark the correct answer.',
                ], 422);
            }
        } elseif (empty($request->answer_text)) {
            return response()->json([
                'success' => false,
                'message' => 'Please provide the correct answer.',
            ], 422);
        }

        $question->update([
            'question'    => $request->question,
            'type'        => $request->type,
            'answer_text' => $request->type === 'text' ? $request->answer_text : null,
        ]);

        // Options পুরোপুরি replace করা হচ্ছে — এতে add/remove/edit সব একসাথে handle হয়ে যায়,
        // options এর সংখ্যা fixed না থাকায় partial update এর চেয়ে এটাই সবচেয়ে সহজ ও নির্ভরযোগ্য
        $question->options()->delete();

        if ($request->type === 'mcq') {
            foreach ($request->options as $opt) {
                if (empty($opt['text'])) continue;
                $question->options()->create([
                    'option_text' => $opt['text'],
                    'is_correct'  => !empty($opt['is_correct']),
                ]);
            }
        }

        return response()->json([
            'success'  => true,
            'message'  => 'Question updated successfully!',
            'question' => $question->load('options'),
        ]);
    }

    // Delete a question (cascades its options)
    public function destroy(QuizQuestion $question)
    {
        foreach ($question->files as $file) {
            Storage::disk('local')->delete($file->file_path);
        }

        $question->delete();

        return response()->json(['success' => true, 'message' => 'Question deleted successfully!']);
    }

    // Reorder questions within a quiz
    public function updateOrder(Request $request)
    {
        $request->validate([
            'order'   => 'required|array',
            'order.*' => 'required|integer|exists:quiz_questions,id',
        ]);

        foreach ($request->order as $index => $id) {
            QuizQuestion::where('id', $id)->update(['serial' => $index + 1]);
        }

        return response()->json(['success' => true]);
    }

    /* ==================================================================
       FILE-BASED QUESTION: প্রশ্নের ফাইল যোগ / দেখা / মোছা
    ================================================================== */

    // এক বা একাধিক নতুন ফাইল যোগ (edit modal থেকে)
    public function storeFiles(Request $request, QuizQuestion $question)
    {
        if ($question->type !== 'file') {
            return response()->json(['success' => false, 'message' => 'This question is not file-based.'], 422);
        }

        $request->validate([
            'files'   => 'required|array|min:1',
            'files.*' => 'file',
        ]);

        $this->storeQuestionFiles($question, $request->file('files'));

        return response()->json([
            'success' => true,
            'message' => 'File(s) uploaded successfully!',
            'files'   => $question->files()->get(),
        ]);
    }

    public function viewFile(QuizQuestionFile $file)
    {
        abort_unless(Storage::disk('local')->exists($file->file_path), 404);

        return response()->file(Storage::disk('local')->path($file->file_path), [
            'Content-Type'        => $file->mime_type ?: 'application/octet-stream',
            'Content-Disposition' => 'inline; filename="' . addslashes($file->original_name) . '"',
        ]);
    }

    public function destroyFile(QuizQuestionFile $file)
    {
        if ($file->question->files()->count() <= 1) {
            return response()->json([
                'success' => false,
                'message' => 'File-based প্রশ্নে অন্তত ১টা ফাইল থাকতেই হবে। আগে নতুন ফাইল যোগ করুন।',
            ], 422);
        }

        Storage::disk('local')->delete($file->file_path);
        $file->delete();

        return response()->json(['success' => true, 'message' => 'File deleted.']);
    }

    // ── Helpers ──

    private function storeQuestionFiles(QuizQuestion $question, $files): void
    {
        foreach ((array) $files as $upload) {
            if (!$upload || !$upload->isValid()) continue;

            $path = $upload->store('quiz-questions/' . $question->quiz_id, 'local');

            $question->files()->create([
                'file_path'     => $path,
                'original_name' => $upload->getClientOriginalName(),
                'mime_type'     => $upload->getClientMimeType(),
                'size'          => $upload->getSize(),
            ]);
        }
    }

    // নতুন প্রশ্নগুলো এই কুইজে যোগ করলে file আর MCQ/Written মিশে যাবে কিনা
    private function mixingError(Quiz $quiz, $newTypes): ?string
    {
        $types = $quiz->questions()->pluck('type')
            ->merge($newTypes)
            ->map(fn($t) => $t === 'file' ? 'file' : 'normal')
            ->unique();

        return $types->count() > 1
            ? 'একই কুইজে File-based প্রশ্ন আর MCQ/Written প্রশ্ন একসাথে রাখা যাবে না। File-based প্রশ্নের জন্য আলাদা কুইজ তৈরি করুন।'
            : null;
    }
}
