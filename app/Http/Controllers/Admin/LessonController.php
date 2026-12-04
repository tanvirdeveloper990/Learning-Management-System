<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Lesson;
use App\Models\Product;
use Illuminate\Http\Request;

class LessonController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:edit course');
    }

    // Store new lesson (AJAX)
    public function store(Request $request, Product $course)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $maxSerial = $course->lessons()->max('serial');

        $lesson = $course->lessons()->create([
            'name'   => $request->name,
            'serial' => $maxSerial ? $maxSerial + 1 : 1,
            'status' => 1,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Lesson added successfully!',
            'lesson'  => $lesson,
        ]);
    }

    // Update lesson name (AJAX)
    public function update(Request $request, Lesson $lesson)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $lesson->update([
            'name' => $request->name,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Lesson updated successfully!',
            'lesson'  => $lesson,
        ]);
    }

    // Delete lesson (+ its modules & files) (AJAX)
    public function destroy(Lesson $lesson)
    {
        foreach ($lesson->modules as $module) {
            foreach ($module->files as $file) {
                if (\Storage::disk('public')->exists($file->file_path)) {
                    \Storage::disk('public')->delete($file->file_path);
                }
            }
        }

        $lesson->delete(); // cascade delete modules & module_files

        return response()->json([
            'success' => true,
            'message' => 'Lesson deleted successfully!',
        ]);
    }

    // Reorder lessons (drag-drop) (AJAX)
    public function updateOrder(Request $request)
    {
        $request->validate([
            'order'   => 'required|array',
            'order.*' => 'required|integer|exists:lessons,id',
        ]);

        foreach ($request->order as $index => $id) {
            Lesson::where('id', $id)->update(['serial' => $index + 1]);
        }

        return response()->json(['success' => true]);
    }

    // Toggle lesson status (optional, active/inactive)
    public function toggleStatus(Lesson $lesson)
    {
        $lesson->update(['status' => $lesson->status ? 0 : 1]);

        return response()->json([
            'success' => true,
            'status'  => $lesson->status,
        ]);
    }


    public function bulkStore(Request $request, Product $course)
    {
        $request->validate([
            'lessons'        => 'required|array|min:1',
            'lessons.*.name' => 'required|string|max:255',
        ]);

        // Lesson আর Quiz দুটোর মধ্যে সবচেয়ে বড় serial বের করা হচ্ছে,
        // যাতে নতুন lesson সবসময় পুরো Course Content list-এর একদম শেষে বসে
        $maxSerial = max(
            $course->lessons()->max('serial') ?? 0,
            $course->quizzes()->max('serial') ?? 0
        );

        $created = [];
        foreach ($request->lessons as $lessonData) {
            $maxSerial++;
            $created[] = $course->lessons()->create([
                'name'   => $lessonData['name'],
                'serial' => $maxSerial,
                'status' => 1,
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => count($created) . ' lesson(s) added successfully!',
            'lessons' => $created,
        ]);
    }
}