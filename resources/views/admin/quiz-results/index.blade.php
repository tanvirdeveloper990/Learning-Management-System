@extends('admin.layouts.app')
@section('title', 'Quiz Results')

@section('content')
<style>
@import url('https://fonts.googleapis.com/css2?family=Sora:wght@300;400;500;600;700&family=JetBrains+Mono:wght@400;600&display=swap');
:root {
    --p1:#2563eb; --p2:#7c3aed; --p3:#ede9fe; --p4:#1e40af;
    --ink:#0f0e17; --muted:#6b6b8a; --border:#e4e1f5; --surface:#f4f2ff;
}
.qr-wrap *:not(i):not([class*="fa-"]):not(.fa):not(.fas):not(.far):not(.fab){ font-family:'Sora',sans-serif; }
.qr-wrap .mono{ font-family:'JetBrains Mono',monospace; }
.pg{ background:var(--surface); min-height:100vh; padding:28px 16px; }
.oc{ background:#fff; border:1px solid var(--border); border-radius:20px; overflow:hidden; box-shadow:0 4px 32px rgba(37,99,235,.07); }
.oh{ background:linear-gradient(120deg,#1e3a8a 0%,#2563eb 55%,#7c3aed 100%); padding:22px 28px; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px; position:relative; overflow:hidden; }
.oh::after{ content:''; position:absolute; right:-40px; top:-40px; width:180px; height:180px; border-radius:50%; background:rgba(255,255,255,.05); }
.oh-title{ color:#fff; font-size:18px; font-weight:700; margin:0; display:flex; align-items:center; gap:10px; }
.oh-sub{ color:rgba(255,255,255,.75); font-size:12px; margin-top:4px; }
.oh-icon{ width:36px;height:36px;border-radius:10px;background:rgba(255,255,255,.15);display:flex;align-items:center;justify-content:center;font-size:15px;color:#fff; }

.stats{ display:flex; border-bottom:1px solid var(--border); background:#faf8ff; flex-wrap:wrap; }
.stat{ flex:1;min-width:120px;padding:14px 20px;border-right:1px solid var(--border); text-decoration:none; transition:background .15s; }
.stat:hover{ background:#f3efff; }
.stat.is-active{ background:#ede9fe; box-shadow: inset 0 -3px 0 var(--p2); }
.stat:last-child{ border-right:none; }
.stat-n{ font-size:22px;font-weight:700;font-family:'JetBrains Mono',monospace; }
.stat-l{ font-size:10.5px;color:var(--muted);font-weight:700;text-transform:uppercase;letter-spacing:.5px;margin-top:2px; }

.filters{ padding:16px 20px; border-bottom:1px solid var(--border); display:flex; gap:10px; flex-wrap:wrap; align-items:flex-end; }
.filters .f-item{ display:flex; flex-direction:column; gap:4px; min-width:200px; flex:1; }
.filters label{ font-size:10.5px; font-weight:700; color:var(--muted); text-transform:uppercase; letter-spacing:.5px; margin:0; }
.filters select, .filters input{ border:1.5px solid var(--border); border-radius:10px; padding:8px 12px; font-size:13px; background:#fff; }
.filters select:focus, .filters input:focus{ outline:none; border-color:var(--p2); }
.f-btn{ border:none; border-radius:10px; padding:9px 18px; font-size:13px; font-weight:700; }
.f-btn.go{ background:linear-gradient(135deg,#2563eb,#7c3aed); color:#fff; }
.f-btn.reset{ background:#f1f0fa; color:var(--muted); text-decoration:none; display:inline-flex; align-items:center; }

.tw{ overflow-x:auto; }
table.ot{ width:100%;border-collapse:separate;border-spacing:0; }
table.ot thead th{ background:#f3f0fc;color:var(--p4);font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.6px;padding:13px 16px;border-bottom:2px solid var(--border);white-space:nowrap; }
table.ot tbody tr{ transition:background .12s; }
table.ot tbody tr:hover{ background:#faf7ff; }
table.ot tbody td{ padding:14px 16px;vertical-align:middle;border-bottom:1px solid #f0edf9; }
.c-name{ font-size:13.5px;font-weight:700;color:var(--ink); }
.c-sub{ font-size:12px;color:var(--muted);margin-top:3px; }
.sbadge{ display:inline-flex;align-items:center;gap:5px;padding:5px 12px;border-radius:20px;font-size:11.5px;font-weight:700;white-space:nowrap; }
.s-pen{ background:#fef9c3;color:#854d0e; }
.s-com{ background:#dcfce7;color:#15803d; }
.s-exp{ background:#ffedd5;color:#9a3412; }
.marks-pill{ font-family:'JetBrains Mono',monospace; font-size:14px; font-weight:700; color:var(--p2); background:#f3efff; padding:5px 12px; border-radius:10px; white-space:nowrap; }
.file-count{ display:inline-flex; align-items:center; gap:6px; font-size:12.5px; font-weight:700; color:#0369a1; background:#e0f2fe; padding:4px 10px; border-radius:8px; }
.abtn{ height:34px;border-radius:9px;border:none;display:inline-flex;align-items:center;justify-content:center;gap:6px;padding:0 14px;font-size:12.5px;font-weight:700;text-decoration:none;transition:all .15s; white-space:nowrap; }
.abtn.view{ background:#ede9fe;color:var(--p2); }
.abtn.view:hover{ background:var(--p2);color:#fff;transform:translateY(-2px);box-shadow:0 4px 12px rgba(124,58,237,.3); }
.abtn.mark{ background:linear-gradient(135deg,#2563eb,#7c3aed); color:#fff; }
.abtn.mark:hover{ transform:translateY(-2px); box-shadow:0 4px 12px rgba(124,58,237,.3); color:#fff; }
.empty{ text-align:center;padding:60px 20px; }
.empty-ico{ width:72px;height:72px;border-radius:20px;background:var(--p3);display:flex;align-items:center;justify-content:center;margin:0 auto 14px;font-size:28px;color:#a78bfa; }
.pager{ padding:14px 20px; }
@media(max-width:768px){ .stats .stat{ min-width:33%; } table.ot thead th, table.ot tbody td{ padding:10px 12px; } }
</style>

<div class="pg qr-wrap">
<div class="oc">

    <div class="oh">
        <div>
            <h5 class="oh-title">
                <span class="oh-icon"><i class="fa fa-square-poll-vertical"></i></span>
                Quiz Results
            </h5>
            <div class="oh-sub">File Based কুইজে ছাত্রদের জমা দেওয়া উত্তর দেখে মার্কস দিন</div>
        </div>
    </div>

    @php $q = request()->except('status', 'page'); @endphp
    <div class="stats">
        <a href="{{ route('admin.quiz-results.index', $q) }}" class="stat {{ !request('status') ? 'is-active' : '' }}">
            <div class="stat-n" style="color:var(--p1);">{{ $stats['total'] }}</div><div class="stat-l">All Submissions</div>
        </a>
        <a href="{{ route('admin.quiz-results.index', $q + ['status' => 'pending']) }}" class="stat {{ request('status') === 'pending' ? 'is-active' : '' }}">
            <div class="stat-n" style="color:#d97706;">{{ $stats['pending'] }}</div><div class="stat-l">Pending Review</div>
        </a>
        <a href="{{ route('admin.quiz-results.index', $q + ['status' => 'reviewed']) }}" class="stat {{ request('status') === 'reviewed' ? 'is-active' : '' }}">
            <div class="stat-n" style="color:#059669;">{{ $stats['reviewed'] }}</div><div class="stat-l">Marked</div>
        </a>
    </div>

    <form method="GET" action="{{ route('admin.quiz-results.index') }}" class="filters" id="filterForm">
        @if (request('status'))
            <input type="hidden" name="status" value="{{ request('status') }}">
        @endif
        <div class="f-item">
            <label>Course</label>
            <select name="course_id" onchange="this.form.quiz_id && (this.form.quiz_id.value=''); this.form.submit()">
                <option value="">All Courses</option>
                @foreach ($courses as $course)
                    <option value="{{ $course->id }}" {{ (string) request('course_id') === (string) $course->id ? 'selected' : '' }}>{{ $course->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="f-item">
            <label>Quiz</label>
            <select name="quiz_id" onchange="this.form.submit()" {{ request('course_id') ? '' : 'disabled' }}>
                <option value="">{{ request('course_id') ? 'All Quizzes of this course' : 'Select a course first' }}</option>
                @foreach ($quizzes as $quiz)
                    <option value="{{ $quiz->id }}" {{ (string) request('quiz_id') === (string) $quiz->id ? 'selected' : '' }}>{{ $quiz->title }}</option>
                @endforeach
            </select>
        </div>
        <div class="f-item">
            <label>Student</label>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Name / phone / email">
        </div>
        <div class="d-flex gap-2">
            <button type="submit" class="f-btn go"><i class="fa fa-search me-1"></i> Filter</button>
            @if (request()->hasAny(['course_id', 'quiz_id', 'search', 'status']))
                <a href="{{ route('admin.quiz-results.index') }}" class="f-btn reset"><i class="fa fa-rotate-left me-1"></i> Reset</a>
            @endif
        </div>
    </form>

    <div class="tw">
    <table class="ot">
        <thead>
            <tr>
                <th>#</th>
                <th>Student</th>
                <th>Course / Quiz</th>
                <th>Submitted</th>
                <th>Answer Files</th>
                <th>Status</th>
                <th>Marks</th>
                <th style="text-align:center;">Action</th>
            </tr>
        </thead>
        <tbody>
        @forelse ($attempts as $attempt)
            <tr>
                <td style="color:var(--muted);font-size:12px;font-weight:600;">{{ $attempts->firstItem() + $loop->index }}</td>

                <td style="min-width:170px;">
                    <div class="c-name">{{ $attempt->user->name ?? 'Deleted user' }}</div>
                    <div class="c-sub mono"><i class="fa fa-phone me-1" style="color:#c4b5fd;font-size:10px;"></i>{{ $attempt->user->phone ?? $attempt->user->email ?? '—' }}</div>
                </td>

                <td style="min-width:220px;">
                    <div class="c-name" style="font-size:13px;">{{ $attempt->quiz->title ?? '—' }}</div>
                    <div class="c-sub"><i class="fa fa-book-open me-1" style="color:#c4b5fd;"></i>{{ $attempt->product->name ?? '—' }}</div>
                </td>

                <td style="min-width:140px;">
                    <div class="c-name" style="font-size:12.5px;">{{ $attempt->submitted_at?->format('d M Y') }}</div>
                    <div class="c-sub">{{ $attempt->submitted_at?->format('h:i A') }}</div>
                </td>

                <td>
                    <span class="file-count"><i class="fa fa-paperclip"></i> {{ $attempt->files_count }}</span>
                </td>

                <td style="min-width:150px;">
                    @if ($attempt->isReviewed())
                        <span class="sbadge s-com"><i class="fa fa-check-circle"></i> Marked</span>
                    @else
                        <span class="sbadge s-pen"><i class="fa fa-clock"></i> Pending</span>
                    @endif
                    @if ($attempt->status === 'expired')
                        <div class="mt-1"><span class="sbadge s-exp" style="padding:3px 9px;font-size:10.5px;"><i class="fa fa-hourglass-end"></i> Auto-submitted</span></div>
                    @endif
                </td>

                <td>
                    @if ($attempt->isReviewed())
                        <span class="marks-pill">{{ $attempt->marksLabel() }}</span>
                    @else
                        <span style="color:var(--muted);">—</span>
                    @endif
                </td>

                <td style="text-align:center;">
                    <a href="{{ route('admin.quiz-results.show', $attempt->id) }}" class="abtn {{ $attempt->isReviewed() ? 'view' : 'mark' }}">
                        @if ($attempt->isReviewed())
                            <i class="fa fa-eye"></i> View
                        @else
                            <i class="fa fa-pen-to-square"></i> View & Mark
                        @endif
                    </a>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="8">
                    <div class="empty">
                        <div class="empty-ico"><i class="fa fa-inbox"></i></div>
                        <h6 class="fw-bold mb-1">কোনো জমা দেওয়া উত্তর পাওয়া যায়নি</h6>
                        <p class="text-muted small mb-0">ছাত্ররা File Based কুইজের উত্তর জমা দিলে এখানে দেখাবে।</p>
                    </div>
                </td>
            </tr>
        @endforelse
        </tbody>
    </table>
    </div>

    @if ($attempts->hasPages())
        <div class="pager">{{ $attempts->links() }}</div>
    @endif

</div>
</div>
@endsection
