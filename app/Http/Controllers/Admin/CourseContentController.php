<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Lesson;
use App\Models\Quiz;
use Illuminate\Http\Request;

class CourseContentController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:edit course');
    }

    // order = [ { id: 5, type: 'lesson' }, { id: 2, type: 'quiz' }, { id: 6, type: 'lesson' }, ... ]
    public function updateOrder(Request $request)
    {
        $request->validate([
            'order'         => 'required|array|min:1',
            'order.*.id'    => 'required|integer',
            'order.*.type'  => 'required|in:lesson,quiz',
        ]);

        foreach ($request->order as $index => $item) {
            $serial = $index + 1;

            if ($item['type'] === 'lesson') {
                Lesson::where('id', $item['id'])->update(['serial' => $serial]);
            } else {
                Quiz::where('id', $item['id'])->update(['serial' => $serial]);
            }
        }

        return response()->json(['success' => true]);
    }
}