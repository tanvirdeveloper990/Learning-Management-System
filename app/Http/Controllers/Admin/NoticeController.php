<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Notice;
use App\Models\NoticeFile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class NoticeController extends Controller
{
    // ছবি + PDF — modal slider এ এগুলোই দেখানো যায়
    private const ALLOWED = 'jpg,jpeg,png,gif,webp,bmp,svg,jfif,pdf';

    private function messages(): array
    {
        return [
            'title.required'       => 'নোটিশের নাম দিতে হবে।',
            'notice_date.required' => 'নোটিশের তারিখ দিতে হবে।',
            'notice_date.date'     => 'সঠিক তারিখ দিন।',
            'files.required'       => 'কমপক্ষে একটি ছবি বা PDF আপলোড করুন।',
            'files.*.mimes'        => 'শুধু ছবি (jpg, png, webp...) বা PDF ফাইল আপলোড করা যাবে।',
            'files.*.file'         => 'ফাইল আপলোড হয়নি, আবার চেষ্টা করুন।',
            'files.*.uploaded'     => 'ফাইল আপলোড হয়নি (সার্ভারের সাইজ লিমিট ছাড়িয়ে গেছে)।',
        ];
    }

    public function index(Request $request)
    {
        $notices = Notice::withCount('files')
            ->with('files')
            ->when($request->filled('q'), fn($q) => $q->where('title', 'like', '%' . $request->q . '%'))
            ->orderByDesc('notice_date')
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        $stats = [
            'total'    => Notice::count(),
            'active'   => Notice::where('status', 1)->count(),
            'inactive' => Notice::where('status', 0)->count(),
            'files'    => NoticeFile::count(),
        ];

        return view('admin.notices.index', compact('notices', 'stats'));
    }

    public function create()
    {
        return view('admin.notices.form', ['notice' => new Notice(['notice_date' => now(), 'status' => 1])]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title'       => 'required|string|max:255',
            'notice_date' => 'required|date',
            'status'      => 'nullable|boolean',
            'files'       => 'required|array|min:1',
            'files.*'     => 'file|mimes:' . self::ALLOWED,
        ], $this->messages());

        $notice = Notice::create([
            'title'       => $data['title'],
            'notice_date' => $data['notice_date'],
            'status'      => $request->boolean('status') ? 1 : 0,
        ]);

        $this->storeFiles($notice, $request->file('files', []));

        return $this->done($request, 'নোটিশ সফলভাবে যোগ হয়েছে।');
    }

    public function show(Notice $notice)
    {
        return redirect()->route('admin.notices.edit', $notice);
    }

    public function edit(Notice $notice)
    {
        $notice->load('files');

        return view('admin.notices.form', compact('notice'));
    }

    public function update(Request $request, Notice $notice)
    {
        $data = $request->validate([
            'title'       => 'required|string|max:255',
            'notice_date' => 'required|date',
            'status'      => 'nullable|boolean',
            'files'       => 'nullable|array',
            'files.*'     => 'file|mimes:' . self::ALLOWED,
            'order'       => 'nullable|array',
            'order.*'     => 'integer',
        ], $this->messages());

        $notice->update([
            'title'       => $data['title'],
            'notice_date' => $data['notice_date'],
            'status'      => $request->boolean('status') ? 1 : 0,
        ]);

        // আগের ফাইলগুলোর ক্রম (drag করে বদলানো)
        foreach ((array) $request->input('order', []) as $i => $fileId) {
            $notice->files()->whereKey($fileId)->update(['serial' => $i]);
        }

        $this->storeFiles($notice, $request->file('files', []));

        if ($notice->files()->count() === 0) {
            $msg = 'নোটিশে কমপক্ষে একটি ফাইল থাকতে হবে।';
            return $request->expectsJson()
                ? response()->json(['message' => $msg, 'errors' => ['files' => [$msg]]], 422)
                : back()->withInput()->with('error', $msg);
        }

        return $this->done($request, 'নোটিশ আপডেট হয়েছে।');
    }

    public function destroy(Notice $notice)
    {
        $notice->delete(); // model event ফাইলগুলো ডিস্ক থেকে মুছে দেয়

        return redirect()->route('admin.notices.index')->with('success', 'নোটিশ মুছে ফেলা হয়েছে।');
    }

    public function toggleStatus(Notice $notice)
    {
        $notice->update(['status' => $notice->status ? 0 : 1]);

        return response()->json(['ok' => true, 'status' => (int) $notice->status]);
    }

    // Edit পেজ থেকে একটা ফাইল মুছে ফেলা (AJAX)
    public function destroyFile(Notice $notice, NoticeFile $file)
    {
        abort_unless($file->notice_id === $notice->id, 404);

        if ($notice->files()->count() <= 1) {
            return response()->json(['ok' => false, 'message' => 'শেষ ফাইলটি মোছা যাবে না — আগে নতুন ফাইল যোগ করুন।'], 422);
        }

        Storage::disk('public')->delete($file->file_path);
        $file->delete();

        return response()->json(['ok' => true]);
    }

    // AJAX (progress bar) হলে JSON, নইলে সাধারণ redirect
    private function done(Request $request, string $message)
    {
        session()->flash('success', $message);

        return $request->expectsJson()
            ? response()->json(['ok' => true, 'redirect' => route('admin.notices.index')])
            : redirect()->route('admin.notices.index');
    }

    private function storeFiles(Notice $notice, array $files): void
    {
        $serial = (int) $notice->files()->max('serial') + 1;

        foreach ($files as $file) {
            if (!$file || !$file->isValid()) {
                continue;
            }

            $ext  = strtolower($file->getClientOriginalExtension() ?: $file->extension());
            $name = now()->format('YmdHis') . '_' . Str::random(8) . '.' . $ext;
            $path = $file->storeAs('notices/' . $notice->id, $name, 'public');

            $notice->files()->create([
                'file_path'     => $path,
                'original_name' => $file->getClientOriginalName(),
                'mime_type'     => $file->getMimeType(),
                'size'          => $file->getSize(),
                'serial'        => $serial++,
            ]);
        }
    }
}
