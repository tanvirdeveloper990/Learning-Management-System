<?php

namespace App\Http\Controllers;

use App\Models\Notice;
use Illuminate\Http\Request;

class NoticeBoardController extends Controller
{
    public function index(Request $request)
    {
        $notices = Notice::published()
            ->with('files')
            ->has('files')
            ->when($request->filled('q'), fn($q) => $q->where('title', 'like', '%' . $request->q . '%'))
            ->paginate(12)
            ->withQueryString();

        return view('frontend.notices.index', compact('notices'));
    }
}
