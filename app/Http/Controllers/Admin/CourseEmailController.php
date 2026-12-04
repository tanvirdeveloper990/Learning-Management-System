<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\CourseAnnouncementMail;
use App\Models\EmailCampaign;
use App\Models\Product;
use App\Services\CourseStudentFinder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

/**
 * Admin → Course → Email Students
 * একটা কোর্স নির্দিষ্ট তারিখের মধ্যে যারা কিনেছে, তাদের সবাইকে একসাথে ইমেইল।
 *
 * পাঠানো হয় ছোট ছোট batch এ (প্রতি request এ BATCH_SIZE টা) — পেজ থেকে progress সহ।
 * এতে শেয়ার্ড হোস্টিংয়ে queue worker ছাড়াই কাজ করে, আর timeout হয় না।
 */
class CourseEmailController extends Controller
{
    private const BATCH_SIZE = 10;

    public function __construct(private CourseStudentFinder $finder)
    {
        $this->middleware('permission:edit course');
    }

    // Compose পেজ + আগে পাঠানো ইমেইলের তালিকা
    public function index()
    {
        $courses = Product::where('type', 'course')->orderBy('name')->get(['id', 'name']);

        $campaigns = EmailCampaign::with('product:id,name', 'sender:id,name')
            ->latest()
            ->paginate(15);

        return view('admin.course-emails.index', compact('courses', 'campaigns'));
    }

    // To: কোর্স + তারিখ দিলে প্রাপকদের তালিকা (AJAX)
    public function recipients(Request $request)
    {
        $data = $this->validateFilter($request);

        $students = $this->finder->find($data['product_id'], $data['purchased_from'], $data['purchased_to']);

        return response()->json([
            'total'       => $students->count(),
            'deliverable' => $students->where('deliverable', true)->count(),
            'students'    => $students->map(fn($s) => [
                'id'           => $s->id,
                'name'         => $s->name,
                'email'        => $s->email,
                'phone'        => $s->phone,
                'purchased_at' => \Carbon\Carbon::parse($s->purchased_at)->format('d M Y'),
                'deliverable'  => $s->deliverable,
                'reason'       => $s->reason,
            ])->values(),
        ]);
    }

    // টেস্ট ইমেইল — আসল ছাত্রদের পাঠানোর আগে নিজের ইনবক্সে দেখে নেওয়া
    public function test(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'subject'    => 'required|string|max:255',
            'body'       => 'required|string',
            'test_email' => 'required|email',
        ], ['test_email.required' => 'টেস্ট ইমেইল পাঠানোর ঠিকানা দিন।']);

        $campaign = new EmailCampaign([
            'product_id' => $request->product_id,
            'subject'    => '[TEST] ' . $request->subject,
            'body'       => $request->body,
        ]);
        $campaign->setRelation('product', Product::find($request->product_id));

        try {
            Mail::to($request->test_email)->send(new CourseAnnouncementMail($campaign, 'Test Student'));
        } catch (\Throwable $e) {
            return response()->json(['message' => 'ইমেইল পাঠানো যায়নি: ' . Str::limit($e->getMessage(), 200)], 422);
        }

        return response()->json(['success' => true, 'message' => "টেস্ট ইমেইল {$request->test_email} এ পাঠানো হয়েছে।"]);
    }

    // ইমেইল তৈরি করে প্রাপকদের তালিকা সেভ — পাঠানো শুরু হয় process() দিয়ে
    public function store(Request $request)
    {
        $data = $this->validateFilter($request);
        $request->validate([
            'subject'    => 'required|string|max:255',
            'body'       => 'required|string',
            'user_ids'   => 'required|array|min:1',
            'user_ids.*' => 'integer',
        ], [
            'subject.required'  => 'Subject লিখুন।',
            'body.required'     => 'ইমেইলের লেখা (Description) দিন।',
            'user_ids.required' => 'অন্তত ১ জন প্রাপক বাছাই করুন।',
        ]);

        if (trim(strip_tags($request->body)) === '') {
            return response()->json(['message' => 'ইমেইলের লেখা (Description) দিন।', 'errors' => ['body' => ['ইমেইলের লেখা দিন।']]], 422);
        }

        // শুধু যারা সত্যিই ঐ তারিখে কোর্সটা কিনেছে আর যাদের আসল ইমেইল আছে — ক্লায়েন্ট থেকে আসা id যাচাই করে নেওয়া
        $selected = collect($request->user_ids)->map(fn($id) => (int) $id)->flip();
        $students = $this->finder->find($data['product_id'], $data['purchased_from'], $data['purchased_to'])
            ->filter(fn($s) => $s->deliverable && $selected->has($s->id))
            ->unique(fn($s) => strtolower($s->email));

        if ($students->isEmpty()) {
            return response()->json(['message' => 'পাঠানোর মতো কোনো প্রাপক নেই।'], 422);
        }

        $campaign = DB::transaction(function () use ($request, $data, $students) {
            $campaign = EmailCampaign::create([
                'product_id'     => $data['product_id'],
                'subject'        => $request->subject,
                'body'           => $request->body,
                'purchased_from' => $data['purchased_from'],
                'purchased_to'   => $data['purchased_to'],
                'total'          => $students->count(),
                'status'         => 'sending',
                'created_by'     => Auth::guard('admin')->id(),
            ]);

            $now = now();
            foreach ($students->chunk(500) as $chunk) {
                $campaign->recipients()->insert($chunk->map(fn($s) => [
                    'email_campaign_id' => $campaign->id,
                    'user_id'           => $s->id,
                    'name'              => $s->name,
                    'email'             => trim($s->email),
                    'status'            => 'pending',
                    'created_at'        => $now,
                    'updated_at'        => $now,
                ])->values()->all());
            }

            return $campaign;
        });

        return response()->json([
            'success'     => true,
            'campaign_id' => $campaign->id,
            'process_url' => route('admin.course-emails.process', $campaign->id),
            'show_url'    => route('admin.course-emails.show', $campaign->id),
            'total'       => $campaign->total,
        ]);
    }

    // পরের batch পাঠানো (পেজ থেকে বারবার ডাকা হয় যতক্ষণ না শেষ হয়)
    public function process(EmailCampaign $campaign)
    {
        @set_time_limit(120);
        $campaign->load('product');

        $batch = $campaign->recipients()->where('status', 'pending')->orderBy('id')->limit(self::BATCH_SIZE)->get();

        foreach ($batch as $recipient) {
            try {
                Mail::to($recipient->email, $recipient->name)->send(new CourseAnnouncementMail($campaign, $recipient->name));
                $recipient->update(['status' => 'sent', 'sent_at' => now(), 'error' => null]);
            } catch (\Throwable $e) {
                $recipient->update(['status' => 'failed', 'error' => Str::limit($e->getMessage(), 480)]);
            }
        }

        $this->refreshCounts($campaign);

        return response()->json([
            'done'     => $campaign->status === 'completed',
            'total'    => $campaign->total,
            'sent'     => $campaign->sent,
            'failed'   => $campaign->failed,
            'pending'  => $campaign->pendingCount(),
            'percent'  => $campaign->progressPercent(),
            'last_error' => $campaign->failed ? $campaign->recipients()->where('status', 'failed')->latest('updated_at')->value('error') : null,
        ]);
    }

    // একটা পাঠানো ইমেইলের বিস্তারিত — কার কাছে গেছে, কার কাছে যায়নি
    public function show(EmailCampaign $campaign)
    {
        $campaign->load('product:id,name,slug', 'sender:id,name');
        $recipients = $campaign->recipients()->orderByRaw("FIELD(status, 'failed', 'pending', 'sent')")->orderBy('id')->paginate(50);

        return view('admin.course-emails.show', compact('campaign', 'recipients'));
    }

    // ব্যর্থ ইমেইলগুলো আবার পাঠানোর জন্য pending করা
    public function retry(EmailCampaign $campaign)
    {
        $campaign->recipients()->where('status', 'failed')->update(['status' => 'pending', 'error' => null]);
        $campaign->update(['status' => 'sending', 'completed_at' => null]);
        $this->refreshCounts($campaign);

        return response()->json([
            'success'     => true,
            'process_url' => route('admin.course-emails.process', $campaign->id),
            'total'       => $campaign->total,
        ]);
    }

    public function destroy(EmailCampaign $campaign)
    {
        $campaign->delete();

        return redirect()->route('admin.course-emails.index')->with('success', 'ইমেইলের রেকর্ড মুছে ফেলা হয়েছে।');
    }

    // ── Helpers ──

    private function validateFilter(Request $request): array
    {
        return $request->validate([
            'product_id'     => 'required|exists:products,id',
            'purchased_from' => 'required|date',
            'purchased_to'   => 'required|date|after_or_equal:purchased_from',
        ], [
            'product_id.required'          => 'কোর্স বাছাই করুন।',
            'purchased_from.required'      => 'শুরুর তারিখ দিন।',
            'purchased_to.required'        => 'শেষের তারিখ দিন।',
            'purchased_to.after_or_equal'  => 'শেষের তারিখ শুরুর তারিখের আগে হতে পারে না।',
        ]);
    }

    private function refreshCounts(EmailCampaign $campaign): void
    {
        $counts = $campaign->recipients()->selectRaw('status, COUNT(*) c')->groupBy('status')->pluck('c', 'status');

        $sent    = (int) ($counts['sent'] ?? 0);
        $failed  = (int) ($counts['failed'] ?? 0);
        $pending = (int) ($counts['pending'] ?? 0);

        $campaign->update([
            'sent'         => $sent,
            'failed'       => $failed,
            'status'       => $pending === 0 ? 'completed' : 'sending',
            'completed_at' => $pending === 0 ? ($campaign->completed_at ?? now()) : null,
        ]);
    }
}
