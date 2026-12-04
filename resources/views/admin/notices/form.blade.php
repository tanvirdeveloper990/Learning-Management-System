@extends('admin.layouts.app')

@section('title', $notice->exists ? 'Edit Notice' : 'Add Notice')

@section('style')
<style>
    .nf-card{border:0;border-radius:16px;overflow:hidden}
    .nf-label{font-weight:600;font-size:14px;color:#334155;margin-bottom:6px}
    .nf-drop{border:2px dashed #c4b5fd;background:#faf5ff;border-radius:14px;padding:34px 20px;text-align:center;cursor:pointer;transition:.2s}
    .nf-drop:hover,.nf-drop.drag{background:#f3e8ff;border-color:#7c3aed}
    .nf-drop .ic{width:62px;height:62px;border-radius:50%;background:#ede9fe;color:#6d28d9;display:inline-flex;align-items:center;justify-content:center;font-size:26px;margin-bottom:10px}
    .nf-drop h6{font-weight:700;color:#4c1d95;margin-bottom:4px}
    .nf-drop p{font-size:13px;color:#6b7280;margin:0}
    .nf-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(130px,1fr));gap:12px;margin-top:14px}
    .nf-item{position:relative;border:1px solid #e5e7eb;border-radius:12px;overflow:hidden;background:#fff;box-shadow:0 2px 6px rgba(0,0,0,.04)}
    .nf-item .pv{height:110px;background:#f8fafc;display:flex;align-items:center;justify-content:center;overflow:hidden}
    .nf-item .pv img{width:100%;height:100%;object-fit:cover}
    .nf-item .pv .pdf{color:#dc2626;font-size:38px}
    .nf-item .nm{font-size:11px;padding:6px 8px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;color:#475569}
    .nf-item .sz{font-size:10px;color:#94a3b8;padding:0 8px 6px}
    .nf-item .rm{position:absolute;top:6px;right:6px;width:26px;height:26px;border-radius:50%;border:0;background:rgba(220,38,38,.92);color:#fff;font-size:12px;display:flex;align-items:center;justify-content:center;cursor:pointer}
    .nf-item .badge-new{position:absolute;top:6px;left:6px;font-size:10px;background:#10b981;color:#fff;border-radius:6px;padding:2px 6px}
    .nf-item .handle{position:absolute;top:6px;left:6px;width:26px;height:26px;border-radius:50%;background:rgba(15,23,42,.6);color:#fff;font-size:12px;display:flex;align-items:center;justify-content:center;cursor:grab}
    .nf-section-title{font-size:13px;font-weight:700;color:#6b7280;text-transform:uppercase;letter-spacing:.5px;margin:22px 0 4px}
    .nf-progress{display:none;margin-top:16px}
    .form-switch .form-check-input{cursor:pointer;width:2.6em;height:1.35em}
</style>
@endsection

@section('content')
@php
    $existingFiles = $notice->exists ? $notice->files : collect();
@endphp
<div class="container-fluid py-4">
    <div class="row justify-content-center">
        <div class="col-xl-9">
            <div class="card nf-card shadow-lg">
                <div class="card-header d-flex justify-content-between align-items-center bg-gradient-purple text-white py-3">
                    <h5 class="mb-0"><i class="fas fa-bullhorn me-2"></i>{{ $notice->exists ? 'Edit Notice' : 'Add New Notice' }}</h5>
                    <a href="{{ route('admin.notices.index') }}" class="btn btn-light btn-sm"><i class="fas fa-arrow-left me-1"></i> Back</a>
                </div>

                <div class="card-body p-4">
                    <div id="formErrors" class="alert alert-danger {{ $errors->any() ? '' : 'd-none' }}">
                        @foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach
                    </div>

                    <form id="noticeForm"
                          action="{{ $notice->exists ? route('admin.notices.update', $notice) : route('admin.notices.store') }}"
                          method="POST" enctype="multipart/form-data">
                        @csrf
                        @if($notice->exists) @method('PUT') @endif

                        <div class="row g-3">
                            <div class="col-md-8">
                                <label class="nf-label">নোটিশের নাম <span class="text-danger">*</span></label>
                                <input type="text" name="title" class="form-control form-control-lg" value="{{ old('title', $notice->title) }}" placeholder="যেমন: বার্ষিক পরীক্ষার রুটিন ২০২৭" required>
                            </div>
                            <div class="col-md-4">
                                <label class="nf-label">তারিখ <span class="text-danger">*</span></label>
                                <input type="date" name="notice_date" class="form-control form-control-lg" value="{{ old('notice_date', $notice->notice_date?->format('Y-m-d')) }}" required>
                            </div>
                        </div>

                        <div class="nf-section-title"><i class="fas fa-paperclip me-1"></i> ছবি / PDF</div>
                        <label class="nf-drop w-100 mt-2" id="dropZone">
                            <input type="file" id="fileInput" accept="image/*,.pdf,application/pdf" multiple hidden>
                            <div class="ic"><i class="fas fa-cloud-upload-alt"></i></div>
                            <h6>ক্লিক করুন অথবা ফাইল এখানে টেনে আনুন</h6>
                            <p>একসাথে একাধিক ছবি বা PDF দেওয়া যাবে — JPG, PNG, WEBP, PDF</p>
                        </label>

                        @if($existingFiles->count())
                            <div class="nf-section-title">আগের ফাইল <small class="text-muted text-lowercase fw-normal">(টেনে ক্রম বদলান)</small></div>
                            <div class="nf-grid" id="existingGrid">
                                @foreach($existingFiles as $f)
                                    <div class="nf-item" data-id="{{ $f->id }}">
                                        <input type="hidden" name="order[]" value="{{ $f->id }}">
                                        <span class="handle"><i class="fas fa-arrows-alt"></i></span>
                                        <button type="button" class="rm rm-existing" data-url="{{ route('admin.notices.files.destroy', [$notice, $f]) }}" title="মুছুন"><i class="fas fa-times"></i></button>
                                        <a class="pv" href="{{ $f->url() }}" target="_blank">
                                            @if($f->isImage())
                                                <img src="{{ $f->url() }}" alt="">
                                            @else
                                                <i class="fas fa-file-pdf pdf"></i>
                                            @endif
                                        </a>
                                        <div class="nm" title="{{ $f->original_name }}">{{ $f->original_name }}</div>
                                        <div class="sz">{{ $f->humanSize() }}</div>
                                    </div>
                                @endforeach
                            </div>
                        @endif

                        <div class="nf-section-title d-none" id="newTitle">নতুন ফাইল</div>
                        <div class="nf-grid" id="newGrid"></div>

                        <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 mt-4 pt-3 border-top">
                            <div class="form-check form-switch m-0 d-flex align-items-center gap-2">
                                <input type="hidden" name="status" value="0">
                                <input class="form-check-input" type="checkbox" name="status" value="1" id="statusSwitch" {{ old('status', $notice->status) ? 'checked' : '' }}>
                                <label class="form-check-label fw-semibold ms-1" for="statusSwitch">ওয়েবসাইটে দেখাবে (Published)</label>
                            </div>
                            <button type="submit" class="btn btn-lg text-white px-4" id="submitBtn" style="background:linear-gradient(to right,#6f42c1,#5a33a5)">
                                <i class="fas fa-save me-1"></i> {{ $notice->exists ? 'Update Notice' : 'Save Notice' }}
                            </button>
                        </div>

                        <div class="nf-progress" id="progressWrap">
                            <div class="d-flex justify-content-between small text-muted mb-1"><span>আপলোড হচ্ছে...</span><span id="progressText">0%</span></div>
                            <div class="progress" style="height:10px;border-radius:10px">
                                <div class="progress-bar progress-bar-striped progress-bar-animated" id="progressBar" style="width:0%;background:#7c3aed"></div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('script')
<script src="https://cdnjs.cloudflare.com/ajax/libs/Sortable/1.15.0/Sortable.min.js"></script>
<script>
(function () {
    const isEdit     = {{ $notice->exists ? 'true' : 'false' }};
    const csrf       = '{{ csrf_token() }}';
    const indexUrl   = '{{ route('admin.notices.index') }}';
    const form       = document.getElementById('noticeForm');
    const dropZone   = document.getElementById('dropZone');
    const fileInput  = document.getElementById('fileInput');
    const newGrid    = document.getElementById('newGrid');
    const newTitle   = document.getElementById('newTitle');
    const errorsBox  = document.getElementById('formErrors');
    const allowed    = /\.(jpe?g|png|gif|webp|bmp|svg|jfif|pdf)$/i;
    let pending      = [];   // নতুন বাছাই করা ফাইল

    const humanSize = b => b < 1024 ? b + ' B' : b < 1048576 ? (b / 1024).toFixed(1) + ' KB' : (b / 1048576).toFixed(1) + ' MB';
    const esc = s => String(s).replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));

    function addFiles(list) {
        let skipped = 0;
        Array.from(list).forEach(f => {
            if (!allowed.test(f.name)) { skipped++; return; }
            pending.push(f);
        });
        if (skipped) Swal.fire({ icon: 'warning', title: skipped + 'টি ফাইল বাদ গেছে', text: 'শুধু ছবি বা PDF দেওয়া যাবে।' });
        render();
    }

    function render() {
        newGrid.innerHTML = '';
        newTitle.classList.toggle('d-none', pending.length === 0);
        pending.forEach((f, i) => {
            const isImg = f.type.startsWith('image/');
            const el = document.createElement('div');
            el.className = 'nf-item';
            el.innerHTML = `<span class="badge-new">NEW</span>
                <button type="button" class="rm" title="বাদ দিন"><i class="fas fa-times"></i></button>
                <div class="pv">${isImg ? '<img alt="">' : '<i class="fas fa-file-pdf pdf"></i>'}</div>
                <div class="nm" title="${esc(f.name)}">${esc(f.name)}</div>
                <div class="sz">${humanSize(f.size)}</div>`;
            if (isImg) {
                const url = URL.createObjectURL(f);
                const img = el.querySelector('img');
                img.src = url;
                img.onload = () => URL.revokeObjectURL(url);
            }
            el.querySelector('.rm').onclick = () => { pending.splice(i, 1); render(); };
            newGrid.appendChild(el);
        });
    }

    fileInput.addEventListener('change', e => { addFiles(e.target.files); fileInput.value = ''; });
    ['dragenter', 'dragover'].forEach(ev => dropZone.addEventListener(ev, e => { e.preventDefault(); dropZone.classList.add('drag'); }));
    ['dragleave', 'drop'].forEach(ev => dropZone.addEventListener(ev, e => { e.preventDefault(); dropZone.classList.remove('drag'); }));
    dropZone.addEventListener('drop', e => addFiles(e.dataTransfer.files));

    // আগের ফাইলের ক্রম
    const existingGrid = document.getElementById('existingGrid');
    if (existingGrid) new Sortable(existingGrid, { handle: '.handle', animation: 150 });

    // আগের ফাইল মুছে ফেলা
    document.querySelectorAll('.rm-existing').forEach(btn => {
        btn.addEventListener('click', function () {
            const item = this.closest('.nf-item');
            Swal.fire({ title: 'ফাইলটি মুছবেন?', icon: 'warning', showCancelButton: true, confirmButtonColor: '#dc3545', confirmButtonText: 'হ্যাঁ, মুছুন', cancelButtonText: 'বাতিল' })
                .then(r => {
                    if (!r.isConfirmed) return;
                    fetch(this.dataset.url, { method: 'DELETE', headers: { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' } })
                        .then(res => res.json().then(d => ({ ok: res.ok, d })))
                        .then(({ ok, d }) => {
                            if (!ok) return Swal.fire('মোছা যায়নি', d.message || 'আবার চেষ্টা করুন', 'error');
                            item.remove();
                            Swal.fire({ toast: true, position: 'top-end', timer: 1500, showConfirmButton: false, icon: 'success', title: 'ফাইল মুছে ফেলা হয়েছে' });
                        });
                });
        });
    });

    function showErrors(list) {
        errorsBox.innerHTML = list.map(m => `<div>${esc(m)}</div>`).join('');
        errorsBox.classList.remove('d-none');
        errorsBox.scrollIntoView({ behavior: 'smooth', block: 'center' });
    }

    // XHR দিয়ে submit — বড় ফাইলেও progress দেখা যাবে
    form.addEventListener('submit', function (e) {
        e.preventDefault();
        errorsBox.classList.add('d-none');

        const existingCount = existingGrid ? existingGrid.querySelectorAll('.nf-item').length : 0;
        if (!isEdit && pending.length === 0 || isEdit && existingCount + pending.length === 0) {
            return showErrors(['কমপক্ষে একটি ছবি বা PDF আপলোড করুন।']);
        }

        const fd = new FormData(form);
        pending.forEach(f => fd.append('files[]', f));

        const btn = document.getElementById('submitBtn');
        const wrap = document.getElementById('progressWrap');
        const bar = document.getElementById('progressBar');
        const txt = document.getElementById('progressText');
        btn.disabled = true;
        wrap.style.display = pending.length ? 'block' : 'none';

        const xhr = new XMLHttpRequest();
        xhr.open('POST', form.action);
        xhr.setRequestHeader('Accept', 'application/json');
        xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
        xhr.upload.onprogress = ev => {
            if (!ev.lengthComputable) return;
            const p = Math.round(ev.loaded / ev.total * 100);
            bar.style.width = p + '%'; txt.textContent = p + '%';
        };
        xhr.onload = () => {
            let d = {};
            try { d = JSON.parse(xhr.responseText); } catch (_) {}
            if (xhr.status >= 200 && xhr.status < 300) {
                window.location.href = d.redirect || indexUrl;
                return;
            }
            btn.disabled = false; wrap.style.display = 'none';
            if (xhr.status === 422 && d.errors) return showErrors(Object.values(d.errors).flat());
            if (xhr.status === 413) return showErrors(['ফাইলগুলো সার্ভারের আপলোড সীমার চেয়ে বড়। কম ফাইল দিয়ে চেষ্টা করুন।']);
            showErrors([d.message || 'কিছু একটা সমস্যা হয়েছে, আবার চেষ্টা করুন।']);
        };
        xhr.onerror = () => { btn.disabled = false; wrap.style.display = 'none'; showErrors(['নেটওয়ার্ক সমস্যা — আবার চেষ্টা করুন।']); };
        xhr.send(fd);
    });
})();
</script>
@endsection
