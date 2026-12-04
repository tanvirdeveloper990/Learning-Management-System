@extends('admin.layouts.app')

@section('title', 'Notice Board')

@section('style')
<style>
    .nt-stat{border-radius:14px;padding:16px 18px;color:#fff;display:flex;align-items:center;gap:14px;box-shadow:0 6px 18px rgba(0,0,0,.08)}
    .nt-stat i{font-size:22px;width:46px;height:46px;border-radius:12px;background:rgba(255,255,255,.2);display:flex;align-items:center;justify-content:center}
    .nt-stat .v{font-size:22px;font-weight:700;line-height:1}
    .nt-stat .l{font-size:12px;opacity:.9;margin-top:4px}
    .nt-thumb{width:64px;height:64px;border-radius:10px;object-fit:cover;border:1px solid #e5e7eb;background:#f8fafc}
    .nt-thumb-pdf{width:64px;height:64px;border-radius:10px;background:#fef2f2;color:#dc2626;display:flex;flex-direction:column;align-items:center;justify-content:center;border:1px solid #fecaca;font-size:22px}
    .nt-thumb-pdf small{font-size:10px;font-weight:700;margin-top:2px}
    .nt-chip{display:inline-flex;align-items:center;gap:4px;font-size:11px;padding:3px 8px;border-radius:20px;background:#f1f5f9;color:#475569;margin-right:4px}
    .nt-title{font-weight:600;color:#1e293b}
    .nt-date{font-size:13px;color:#64748b}
    .form-switch .form-check-input{cursor:pointer;width:2.4em;height:1.25em}
</style>
@endsection

@section('content')
<div class="container-fluid py-4">

    <div class="row g-3 mb-4">
        <div class="col-6 col-lg-3"><div class="nt-stat" style="background:linear-gradient(135deg,#6f42c1,#5a33a5)"><i class="fas fa-bullhorn"></i><div><div class="v">{{ $stats['total'] }}</div><div class="l">Total Notice</div></div></div></div>
        <div class="col-6 col-lg-3"><div class="nt-stat" style="background:linear-gradient(135deg,#10b981,#059669)"><i class="fas fa-eye"></i><div><div class="v">{{ $stats['active'] }}</div><div class="l">Published</div></div></div></div>
        <div class="col-6 col-lg-3"><div class="nt-stat" style="background:linear-gradient(135deg,#f59e0b,#d97706)"><i class="fas fa-eye-slash"></i><div><div class="v">{{ $stats['inactive'] }}</div><div class="l">Hidden</div></div></div></div>
        <div class="col-6 col-lg-3"><div class="nt-stat" style="background:linear-gradient(135deg,#3b82f6,#1d4ed8)"><i class="fas fa-paperclip"></i><div><div class="v">{{ $stats['files'] }}</div><div class="l">Total Files</div></div></div></div>
    </div>

    <div class="card shadow-lg rounded-3 border-0">
        <div class="card-header d-flex flex-wrap gap-2 justify-content-between align-items-center bg-gradient-purple text-white">
            <h5 class="mb-0"><i class="fas fa-bullhorn me-2"></i>Notice Board</h5>
            <div class="d-flex gap-2">
                <form method="GET" class="d-flex">
                    <input type="text" name="q" value="{{ request('q') }}" class="form-control form-control-sm" placeholder="নোটিশ খুঁজুন...">
                </form>
                <a href="{{ route('admin.notices.create') }}" class="btn btn-light btn-sm text-nowrap">
                    <i class="fas fa-plus me-1"></i> Add Notice
                </a>
            </div>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light text-uppercase small">
                        <tr>
                            <th style="width:60px">Sl</th>
                            <th style="width:90px">Preview</th>
                            <th>Notice</th>
                            <th>Date</th>
                            <th>Files</th>
                            <th>Status</th>
                            <th class="text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($notices as $notice)
                            @php
                                $cover = $notice->coverImage();
                                $first = $notice->firstFile();
                                $pdfCount = $notice->files->filter->isPdf()->count();
                                $imgCount = $notice->files->filter->isImage()->count();
                            @endphp
                            <tr>
                                <td>{{ $notices->firstItem() + $loop->index }}</td>
                                <td>
                                    @if($cover)
                                        <img src="{{ $cover->url() }}" class="nt-thumb" alt="">
                                    @elseif($first && $first->isPdf())
                                        <div class="nt-thumb-pdf"><i class="fas fa-file-pdf"></i><small>PDF</small></div>
                                    @else
                                        <div class="nt-thumb-pdf" style="background:#f1f5f9;color:#94a3b8;border-color:#e2e8f0"><i class="fas fa-image"></i></div>
                                    @endif
                                </td>
                                <td><div class="nt-title">{{ $notice->title }}</div></td>
                                <td class="nt-date text-nowrap"><i class="far fa-calendar-alt me-1"></i>{{ $notice->notice_date?->format('d M, Y') }}</td>
                                <td class="text-nowrap">
                                    @if($imgCount)<span class="nt-chip"><i class="fas fa-image text-primary"></i>{{ $imgCount }}</span>@endif
                                    @if($pdfCount)<span class="nt-chip"><i class="fas fa-file-pdf text-danger"></i>{{ $pdfCount }}</span>@endif
                                </td>
                                <td>
                                    <div class="form-check form-switch m-0">
                                        <input class="form-check-input status-toggle" type="checkbox" data-url="{{ route('admin.notices.toggle', $notice) }}" {{ $notice->status ? 'checked' : '' }}>
                                    </div>
                                </td>
                                <td class="text-center">
                                    <div class="d-flex justify-content-center gap-2">
                                        <a href="{{ route('admin.notices.edit', $notice) }}" class="btn btn-primary btn-sm" title="Edit"><i class="fas fa-edit"></i></a>
                                        <form action="{{ route('admin.notices.destroy', $notice) }}" method="POST" class="delete-form">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm" title="Delete"><i class="fas fa-trash"></i></button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted py-5">
                                    <i class="fas fa-bullhorn fa-2x mb-2 d-block opacity-50"></i>
                                    এখনো কোনো নোটিশ নেই। <a href="{{ route('admin.notices.create') }}">প্রথম নোটিশ যোগ করুন</a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($notices->hasPages())
                <div class="p-3">{{ $notices->links() }}</div>
            @endif
        </div>
    </div>
</div>
@endsection

@section('script')
<script>
    document.querySelectorAll('.delete-form').forEach(form => {
        form.addEventListener('submit', function (e) {
            e.preventDefault();
            Swal.fire({
                title: 'নোটিশটি মুছে ফেলবেন?',
                text: 'এর সব ছবি/PDF ও মুছে যাবে।',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc3545',
                confirmButtonText: 'হ্যাঁ, মুছুন',
                cancelButtonText: 'বাতিল',
            }).then(r => { if (r.isConfirmed) form.submit(); });
        });
    });

    document.querySelectorAll('.status-toggle').forEach(el => {
        el.addEventListener('change', function () {
            fetch(this.dataset.url, {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' },
            })
            .then(r => r.json())
            .then(d => Swal.fire({ toast: true, position: 'top-end', timer: 1800, showConfirmButton: false, icon: 'success', title: d.status ? 'Published' : 'Hidden' }))
            .catch(() => { this.checked = !this.checked; Swal.fire('Error', 'স্ট্যাটাস বদলানো যায়নি', 'error'); });
        });
    });
</script>
@endsection
