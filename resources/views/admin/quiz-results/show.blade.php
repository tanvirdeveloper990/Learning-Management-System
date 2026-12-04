@extends('admin.layouts.app')
@section('title', 'Quiz Result — ' . ($attempt->user->name ?? 'Student'))

@section('content')
<style>
@import url('https://fonts.googleapis.com/css2?family=Sora:wght@300;400;500;600;700&family=JetBrains+Mono:wght@400;600&display=swap');
:root { --p1:#2563eb; --p2:#7c3aed; --p3:#ede9fe; --p4:#1e40af; --ink:#0f0e17; --muted:#6b6b8a; --border:#e4e1f5; --surface:#f4f2ff; }
.qr-wrap *:not(i):not([class*="fa-"]):not(.fa):not(.fas):not(.far):not(.fab){ font-family:'Sora',sans-serif; }
.qr-wrap .mono{ font-family:'JetBrains Mono',monospace; }
.pg{ background:var(--surface); min-height:100vh; padding:24px 16px; }
.qc{ background:#fff; border:1px solid var(--border); border-radius:18px; box-shadow:0 4px 28px rgba(37,99,235,.06); }
.qc-h{ padding:14px 18px; border-bottom:1px solid var(--border); display:flex; align-items:center; justify-content:space-between; gap:10px; flex-wrap:wrap; }
.qc-h h6{ margin:0; font-weight:700; font-size:14px; color:var(--ink); display:flex; align-items:center; gap:8px; }
.qc-b{ padding:16px 18px; }

.top{ background:linear-gradient(120deg,#1e3a8a 0%,#2563eb 55%,#7c3aed 100%); border-radius:18px; padding:20px 24px; color:#fff;
      display:flex; justify-content:space-between; align-items:center; gap:16px; flex-wrap:wrap; margin-bottom:18px; }
.top .t-title{ font-size:18px; font-weight:700; margin:0; }
.top .t-sub{ font-size:12.5px; opacity:.8; margin-top:3px; }
.top a.back{ color:#fff; background:rgba(255,255,255,.15); padding:8px 14px; border-radius:10px; font-size:12.5px; font-weight:600; text-decoration:none; }
.top a.back:hover{ background:rgba(255,255,255,.25); }

.info-row{ display:flex; gap:10px; align-items:flex-start; padding:7px 0; font-size:13px; }
.info-row i{ width:18px; color:#a78bfa; margin-top:3px; }
.info-row .lbl{ color:var(--muted); font-size:11px; font-weight:700; text-transform:uppercase; letter-spacing:.4px; }
.info-row .val{ color:var(--ink); font-weight:600; }

.ff{ display:flex; align-items:center; gap:10px; padding:9px 11px; border:1px solid #eeecf8; border-radius:11px; background:#fff; cursor:pointer; transition:.12s; }
.ff + .ff{ margin-top:8px; }
.ff:hover{ border-color:#c4b5fd; background:#faf8ff; }
.ff.is-active{ border-color:var(--p2); background:#f3efff; }
.ff .ico{ font-size:20px; width:24px; text-align:center; flex-shrink:0; }
.ff .nm{ flex:1; min-width:0; font-size:13px; font-weight:600; color:var(--ink); overflow:hidden; text-overflow:ellipsis; white-space:nowrap; }
.ff .sz{ font-size:11px; color:var(--muted); flex-shrink:0; }
.ff .dl{ width:30px; height:30px; border-radius:8px; background:#ecfdf5; color:#047857; display:flex; align-items:center; justify-content:center; text-decoration:none; flex-shrink:0; }
.ff .dl:hover{ background:#047857; color:#fff; }

.note{ background:#f8fafc; border-left:3px solid #0ea5e9; border-radius:8px; padding:9px 12px; font-size:12.5px; color:#334155; white-space:pre-line; }

.viewer{ background:#f1f5f9; border-radius:14px; min-height:70vh; display:flex; align-items:center; justify-content:center; overflow:hidden; }
.viewer iframe{ width:100%; height:78vh; border:0; background:#fff; }
.viewer img{ max-width:100%; max-height:78vh; object-fit:contain; }
.viewer .nopv{ text-align:center; color:var(--muted); padding:40px 20px; }

.mk-label{ font-size:11px; font-weight:700; color:var(--muted); text-transform:uppercase; letter-spacing:.4px; margin-bottom:5px; display:block; }
.mk-input{ width:100%; border:1.5px solid var(--border); border-radius:11px; padding:10px 12px; font-size:15px; font-weight:700; }
.mk-input:focus{ outline:none; border-color:var(--p2); box-shadow:0 0 0 3px rgba(124,58,237,.12); }
.mk-big{ font-family:'JetBrains Mono',monospace; font-size:22px; text-align:center; }
.mk-btn{ width:100%; border:none; border-radius:11px; padding:11px; font-size:13.5px; font-weight:700; }
.mk-btn.save{ background:linear-gradient(135deg,#2563eb,#7c3aed); color:#fff; }
.mk-btn.next{ background:#f3efff; color:var(--p2); margin-top:8px; }
.mk-btn:hover{ opacity:.92; }
.marked-box{ background:linear-gradient(135deg,#ecfdf5,#f0fdf4); border:1px solid #bbf7d0; border-radius:12px; padding:12px; text-align:center; margin-bottom:14px; }
.marked-box .mv{ font-family:'JetBrains Mono',monospace; font-size:26px; font-weight:700; color:#15803d; }
.sticky-col{ position:sticky; top:90px; }
</style>

<div class="pg qr-wrap">

    <div class="top">
        <div>
            <div class="t-title"><i class="fa fa-user-graduate me-2"></i>{{ $attempt->user->name ?? 'Deleted user' }}</div>
            <div class="t-sub">{{ $attempt->quiz->title }} · {{ $attempt->product->name ?? '' }}</div>
        </div>
        <a href="{{ route('admin.quiz-results.index', ['course_id' => $attempt->product_id, 'quiz_id' => $attempt->quiz_id]) }}" class="back">
            <i class="fa fa-arrow-left me-1"></i> Back to Results
        </a>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger rounded-4">{{ $errors->first() }}</div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger rounded-4">{{ session('error') }}</div>
    @endif

    <div class="row g-3">

        {{-- ===== LEFT: info + files ===== --}}
        <div class="col-xl-3 col-lg-4">
            <div class="qc mb-3">
                <div class="qc-h"><h6><i class="fa fa-id-card" style="color:var(--p2)"></i> Submission</h6></div>
                <div class="qc-b">
                    <div class="info-row"><i class="fa fa-phone"></i><div><div class="lbl">Phone / Email</div><div class="val mono">{{ $attempt->user->phone ?? $attempt->user->email ?? '—' }}</div></div></div>
                    <div class="info-row"><i class="fa fa-play"></i><div><div class="lbl">Started</div><div class="val">{{ $attempt->started_at?->format('d M Y, h:i A') }}</div></div></div>
                    <div class="info-row"><i class="fa fa-flag-checkered"></i><div><div class="lbl">Submitted</div><div class="val">{{ $attempt->submitted_at?->format('d M Y, h:i A') }}</div></div></div>
                    <div class="info-row"><i class="fa fa-stopwatch"></i><div><div class="lbl">Time Taken</div>
                        <div class="val">
                            @if ($attempt->started_at && $attempt->submitted_at)
                                {{ $attempt->started_at->diff($attempt->submitted_at)->format('%H:%I:%S') }}
                                <span class="text-muted fw-normal">/ {{ $attempt->quiz->durationMinutes() }} min</span>
                            @else — @endif
                        </div></div></div>
                    @if ($attempt->status === 'expired')
                        <div class="mt-2"><span class="badge rounded-pill" style="background:#ffedd5;color:#9a3412;"><i class="fa fa-hourglass-end me-1"></i>Auto-submitted (time over)</span></div>
                    @endif
                </div>
            </div>

            <div class="qc mb-3">
                <div class="qc-h">
                    <h6><i class="fa fa-cloud-arrow-up" style="color:#0369a1"></i> Student's Answers <span class="badge rounded-pill bg-light text-dark">{{ $attempt->files->count() }}</span></h6>
                    @if ($attempt->files->count() > 1)
                        <a href="{{ route('admin.quiz-results.downloadAll', $attempt->id) }}" class="btn btn-sm btn-outline-success rounded-pill" style="font-size:11.5px;font-weight:700;">
                            <i class="fa fa-file-zipper me-1"></i> ZIP
                        </a>
                    @endif
                </div>
                <div class="qc-b">
                    @forelse ($attempt->files as $file)
                        @php
                            [$icon, $color] = file_type_icon($file->extension());
                            $url = route('admin.quiz-results.file', [$attempt->id, $file->id]);
                            $kind = $file->extension() === 'pdf' ? 'pdf' : (str_starts_with((string) $file->mime_type, 'image/') ? 'image' : 'other');
                        @endphp
                        <div class="ff answer-file" data-url="{{ $url }}" data-kind="{{ $kind }}" data-name="{{ $file->original_name }}" onclick="openViewer(this)">
                            <i class="fa {{ $icon }} ico" style="color:{{ $color }}"></i>
                            <span class="nm" title="{{ $file->original_name }}">{{ $file->original_name }}</span>
                            <span class="sz">{{ $file->humanSize() }}</span>
                            <a href="{{ $url }}?download=1" class="dl" title="Download" onclick="event.stopPropagation()"><i class="fa fa-download"></i></a>
                        </div>
                    @empty
                        <p class="text-muted small text-center mb-0 py-3">ছাত্র কোনো ফাইল জমা দেয়নি।</p>
                    @endforelse
                </div>
            </div>

            <div class="qc">
                <div class="qc-h"><h6><i class="fa fa-file-lines" style="color:#dc2626"></i> Question Files</h6></div>
                <div class="qc-b">
                    @foreach ($attempt->quiz->questions->where('type', 'file') as $question)
                        @if ($question->question)
                            <div class="note mb-2">{{ $question->question }}</div>
                        @endif
                        @foreach ($question->files as $file)
                            @php
                                [$icon, $color] = file_type_icon($file->extension());
                                $url = route('admin.quiz-question-files.view', $file->id);
                                $kind = $file->extension() === 'pdf' ? 'pdf' : (str_starts_with((string) $file->mime_type, 'image/') ? 'image' : 'other');
                            @endphp
                            <div class="ff" data-url="{{ $url }}" data-kind="{{ $kind }}" data-name="{{ $file->original_name }}" onclick="openViewer(this)">
                                <i class="fa {{ $icon }} ico" style="color:{{ $color }}"></i>
                                <span class="nm" title="{{ $file->original_name }}">{{ $file->original_name }}</span>
                            </div>
                        @endforeach
                    @endforeach
                </div>
            </div>
        </div>

        {{-- ===== CENTER: viewer ===== --}}
        <div class="col-xl-6 col-lg-8">
            <div class="qc">
                <div class="qc-h">
                    <h6 id="viewerTitle"><i class="fa fa-eye" style="color:var(--p2)"></i> Preview</h6>
                    <a id="viewerOpen" href="#" target="_blank" class="btn btn-sm btn-light rounded-pill d-none" style="font-size:11.5px;font-weight:700;">
                        <i class="fa fa-up-right-from-square me-1"></i> Open in new tab
                    </a>
                </div>
                <div class="qc-b">
                    <div class="viewer" id="viewer">
                        <div class="nopv">
                            <i class="fa fa-hand-pointer fa-2x mb-2" style="color:#c4b5fd;"></i>
                            <div>বাম পাশ থেকে একটা ফাইলে ক্লিক করুন</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- ===== RIGHT: marks ===== --}}
        <div class="col-xl-3 col-lg-12">
            <div class="qc sticky-col">
                <div class="qc-h"><h6><i class="fa fa-star" style="color:#f59e0b"></i> Give Marks</h6></div>
                <div class="qc-b">
                    @if ($attempt->isReviewed())
                        <div class="marked-box">
                            <div class="mv">{{ $attempt->marksLabel() }}</div>
                            <div class="small text-muted">Marked {{ $attempt->reviewed_at?->diffForHumans() }}</div>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('admin.quiz-results.marks', $attempt->id) }}">
                        @csrf
                        <input type="hidden" name="next_id" value="{{ $nextPending }}">

                        <div class="row g-2 mb-3">
                            <div class="col-6">
                                <label class="mk-label">Obtained <span class="text-danger">*</span></label>
                                <input type="number" step="0.01" min="0" name="marks" class="mk-input mk-big" required autofocus
                                       value="{{ old('marks', $attempt->marks !== null ? rtrim(rtrim($attempt->marks, '0'), '.') : '') }}" placeholder="0">
                            </div>
                            <div class="col-6">
                                <label class="mk-label">Out of</label>
                                <input type="number" step="0.01" min="0" name="full_marks" class="mk-input mk-big"
                                       value="{{ old('full_marks', $defaultFullMarks !== null ? rtrim(rtrim($defaultFullMarks, '0'), '.') : '') }}" placeholder="—">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="mk-label">Feedback <span class="text-muted text-lowercase fw-normal">(optional — student will see it)</span></label>
                            <textarea name="feedback" rows="4" class="mk-input" style="font-size:13px;font-weight:500;" placeholder="যেমন: ভালো হয়েছে, ৩ নম্বর প্রশ্নে ভুল আছে...">{{ old('feedback', $attempt->feedback) }}</textarea>
                        </div>

                        <button type="submit" name="after" value="stay" class="mk-btn save">
                            <i class="fa fa-save me-1"></i> {{ $attempt->isReviewed() ? 'Update Marks' : 'Save Marks' }}
                        </button>
                        @if ($nextPending)
                            <button type="submit" name="after" value="next" class="mk-btn next">
                                Save & Next Pending <i class="fa fa-arrow-right ms-1"></i>
                            </button>
                        @endif
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('script')
<script>
    function openViewer(el) {
        document.querySelectorAll('.ff').forEach(f => f.classList.remove('is-active'));
        el.classList.add('is-active');

        const url = el.dataset.url, kind = el.dataset.kind, name = el.dataset.name;
        const viewer = document.getElementById('viewer');
        const safeName = document.createElement('div'); safeName.textContent = name;

        if (kind === 'pdf') {
            viewer.innerHTML = `<iframe src="${url}#view=FitH"></iframe>`;
        } else if (kind === 'image') {
            viewer.innerHTML = `<img src="${url}" alt="">`;
        } else {
            viewer.innerHTML = `
                <div class="nopv">
                    <i class="fa fa-file fa-3x mb-3" style="color:#c4b5fd;"></i>
                    <div class="mb-3">এই ধরনের ফাইল ব্রাউজারে দেখানো যায় না।</div>
                    <a href="${url}?download=1" class="btn btn-success rounded-pill px-4"><i class="fa fa-download me-1"></i> Download</a>
                </div>`;
        }

        document.getElementById('viewerTitle').innerHTML = '<i class="fa fa-eye" style="color:var(--p2)"></i> ' + safeName.innerHTML;
        const open = document.getElementById('viewerOpen');
        open.href = url; open.classList.remove('d-none');
    }

    // প্রথম উত্তরের ফাইলটা নিজে থেকে খুলে দেওয়া
    const firstAnswer = document.querySelector('.answer-file');
    if (firstAnswer) openViewer(firstAnswer);
</script>
@endsection
