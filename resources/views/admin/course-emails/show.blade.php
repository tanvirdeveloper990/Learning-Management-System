@extends('admin.layouts.app')
@section('title', 'Email — ' . Str::limit($campaign->subject, 40))

@section('content')
@include('admin.course-emails.partials.styles')

<div class="pg ce-wrap">

    <div class="ce-hero">
        <div class="d-flex align-items-center gap-3">
            <span class="ce-hero-icon"><i class="fa fa-envelope"></i></span>
            <div>
                <h5 class="mb-0 fw-bold text-white">{{ $campaign->subject }}</h5>
                <div class="ce-hero-sub">
                    {{ $campaign->product->name ?? '—' }} ·
                    {{ $campaign->purchased_from->format('d M Y') }} থেকে {{ $campaign->purchased_to->format('d M Y') }} এর মধ্যে যারা কিনেছে
                </div>
            </div>
        </div>
        <a href="{{ route('admin.course-emails.index') }}" class="ce-back"><i class="fa fa-arrow-left me-1"></i> Back</a>
    </div>

    <div class="row g-3">
        <div class="col-xl-4">
            <div class="ce-card mb-3">
                <div class="ce-card-h"><i class="fa fa-chart-simple"></i> Delivery</div>
                <div class="p-3">
                    <div class="ce-progress mb-2"><div style="width: {{ $campaign->progressPercent() }}%"></div></div>
                    <div class="row text-center g-2 mt-1">
                        <div class="col-4"><div class="fw-bold fs-4 text-primary">{{ $campaign->total }}</div><div class="small text-muted">Total</div></div>
                        <div class="col-4"><div class="fw-bold fs-4 text-success">{{ $campaign->sent }}</div><div class="small text-muted">Sent</div></div>
                        <div class="col-4"><div class="fw-bold fs-4 text-danger">{{ $campaign->failed }}</div><div class="small text-muted">Failed</div></div>
                    </div>

                    <div class="small text-muted mt-3">
                        <div><i class="fa fa-user me-1"></i> পাঠিয়েছেন: <b>{{ $campaign->sender->name ?? '—' }}</b></div>
                        <div><i class="fa fa-clock me-1"></i> শুরু: {{ $campaign->created_at->format('d M Y, h:i A') }}</div>
                        @if ($campaign->completed_at)
                            <div><i class="fa fa-flag-checkered me-1"></i> শেষ: {{ $campaign->completed_at->format('d M Y, h:i A') }}</div>
                        @endif
                    </div>

                    <div class="d-flex gap-2 flex-wrap mt-3">
                        @if ($campaign->pendingCount() > 0)
                            <button type="button" class="ce-btn ce-btn-sm ce-btn-primary"
                                onclick="startProcessing(@js(route('admin.course-emails.process', $campaign->id)), {{ $campaign->total }}, @js(url()->current()))">
                                <i class="fa fa-play"></i> Continue ({{ $campaign->pendingCount() }})
                            </button>
                        @endif
                        @if ($campaign->failed > 0)
                            <button type="button" class="ce-btn ce-btn-sm ce-btn-light" onclick="retryFailed()">
                                <i class="fa fa-rotate-right"></i> Retry Failed ({{ $campaign->failed }})
                            </button>
                        @endif
                        <form method="POST" action="{{ route('admin.course-emails.destroy', $campaign->id) }}" onsubmit="return confirm('এই ইমেইলের রেকর্ড মুছে ফেলবেন? (পাঠানো ইমেইল ফেরত আসবে না)')">
                            @csrf @method('DELETE')
                            <button class="ce-btn ce-btn-sm ce-btn-danger"><i class="fa fa-trash"></i> Delete</button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="ce-card">
                <div class="ce-card-h"><i class="fa fa-envelope-open"></i> Message</div>
                <div class="p-3" style="font-size:14px; line-height:1.7; max-height:420px; overflow:auto;">{!! $campaign->body !!}</div>
            </div>
        </div>

        <div class="col-xl-8">
            <div class="ce-card">
                <div class="ce-card-h"><i class="fa fa-users"></i> Recipients</div>
                <div class="table-responsive">
                    <table class="table ce-table mb-0 align-middle">
                        <thead>
                            <tr><th>#</th><th>Student</th><th>Email</th><th>Status</th><th>Time</th></tr>
                        </thead>
                        <tbody>
                        @foreach ($recipients as $r)
                            <tr>
                                <td class="text-muted small">{{ $recipients->firstItem() + $loop->index }}</td>
                                <td class="fw-semibold small">{{ $r->name ?? '—' }}</td>
                                <td class="small">{{ $r->email }}</td>
                                <td>
                                    @if ($r->status === 'sent')
                                        <span class="ce-badge ce-badge-ok"><i class="fa fa-check"></i> Sent</span>
                                    @elseif ($r->status === 'failed')
                                        <span class="ce-badge ce-badge-fail" title="{{ $r->error }}"><i class="fa fa-xmark"></i> Failed</span>
                                        <div class="small text-danger mt-1" style="max-width:320px; word-break:break-word;">{{ Str::limit($r->error, 120) }}</div>
                                    @else
                                        <span class="ce-badge ce-badge-pending"><i class="fa fa-hourglass"></i> Pending</span>
                                    @endif
                                </td>
                                <td class="small text-muted">{{ $r->sent_at?->format('d M, h:i A') ?? '—' }}</td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
                @if ($recipients->hasPages())
                    <div class="p-3">{{ $recipients->links() }}</div>
                @endif
            </div>
        </div>
    </div>
</div>

@include('admin.course-emails.partials.progress-modal')
@endsection

@section('script')
@include('admin.course-emails.partials.progress-script')
<script>
    async function retryFailed() {
        const res = await fetch(@json(route('admin.course-emails.retry', $campaign->id)), {
            method: 'POST',
            headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
        });
        const data = await res.json();
        if (data.success) startProcessing(data.process_url, data.total, @json(url()->current()));
    }
</script>
@endsection
