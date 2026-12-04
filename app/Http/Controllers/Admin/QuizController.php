<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Quiz;
use Illuminate\Http\Request;

class QuizController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:edit course');
    }

   public function bulkStore(Request $request, Product $course)
    {
        $request->validate([
            'quizzes'                 => 'required|array|min:1',
            'quizzes.*.title'         => 'required|string|max:255',
            'quizzes.*.duration'      => 'nullable|string|max:20',
            'quizzes.*.access_status' => 'required|in:free,paid',
        ]);

        $maxSerial = max(
            $course->lessons()->max('serial') ?? 0,
            $course->quizzes()->max('serial') ?? 0
        );

        $created = [];
        foreach ($request->quizzes as $quizData) {
            $maxSerial++;
            $created[] = $course->quizzes()->create([
                'title'         => $quizData['title'],
                'duration'      => $quizData['duration'] ?? null,
                'access_status' => $quizData['access_status'],
                'serial'        => $maxSerial,
                'status'        => 1,
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => count($created) . ' quiz(zes) added successfully!',
            'quizzes' => $created,
        ]);
    }

    // Update a single quiz's title/duration/access
    public function update(Request $request, Quiz $quiz)
    {
        $request->validate([
            'title'         => 'required|string|max:255',
            'duration'      => 'nullable|string|max:20',
            'access_status' => 'required|in:free,paid',
        ]);

        $quiz->update($request->only('title', 'duration', 'access_status'));

        return response()->json([
            'success' => true,
            'message' => 'Quiz updated successfully!',
            'quiz'    => $quiz,
        ]);
    }

    // Delete quiz (cascades questions & options)
    public function destroy(Quiz $quiz)
    {
        // file-based কুইজের প্রশ্ন ও ছাত্রদের উত্তরের ফাইল ডিস্ক থেকেও মুছে ফেলা
        \Illuminate\Support\Facades\Storage::disk('local')->deleteDirectory('quiz-questions/' . $quiz->id);
        \Illuminate\Support\Facades\Storage::disk('local')->deleteDirectory('quiz-answers/' . $quiz->id);

        $quiz->delete();

        return response()->json(['success' => true, 'message' => 'Quiz deleted successfully!']);
    }

    // Reorder quizzes (drag-drop)
    public function updateOrder(Request $request)
    {
        $request->validate([
            'order'   => 'required|array',
            'order.*' => 'required|integer|exists:quizzes,id',
        ]);

        foreach ($request->order as $index => $id) {
            Quiz::where('id', $id)->update(['serial' => $index + 1]);
        }

        return response()->json(['success' => true]);
    }
}