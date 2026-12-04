@extends('user.layouts.app')

@section('title', $quiz->title)

@section('styles')
<style>
    .fq-card { background:#fff; border-radius:18px; box-shadow:0 4px 22px rgba(30,27,75,.06); border:1px solid #eef0f7; }
    .fq-timer { font-variant-numeric: tabular-nums; letter-spacing: 1px; }
    .fq-timer.is-low { color:#dc2626; animation: fqPulse 1s ease-in-out infinite; }
    @keyframes fqPulse { 50% { opacity:.55; } }

    .fq-note { background:linear-gradient(135deg,#f0f9ff,#f5f3ff); border-left:4px solid #6366f1; border-radius:12px;
               padding:14px 16px; color:#334155; font-size:14px; white-space:pre-line; line-height:1.65; }

    .fq-file { display:flex; align-items:center; gap:12px; padding:10px 12px; border:1px solid #eef0f7; border-radius:12px;
               background:#fff; transition:.15s; }
    .fq-file:hover { border-color:#c7d2fe; background:#fafaff; }
    .fq-file.is-active { border-color:#6366f1; background:#eef2ff; }
    .fq-file .fq-ico { font-size:22px; width:28px; text-align:center; flex-shrink:0; }
    .fq-file .fq-name { flex:1; min-width:0; font-size:13.5px; font-weight:600; color:#1e1b4b;
                        overflow:hidden; text-overflow:ellipsis; white-space:nowrap; }
    .fq-file .fq-size { font-size:11.5px; color:#94a3b8; flex-shrink:0; }
    .fq-btn { display:inline-flex; align-items:center; gap:6px; font-size:12px; font-weight:700; padding:6px 11px;
              border-radius:9px; transition:.15s; white-space:nowrap; }
    .fq-btn-view { background:#eef2ff; color:#4338ca; } .fq-btn-view:hover { background:#4338ca; color:#fff; }
    .fq-btn-dl { background:#ecfdf5; color:#047857; } .fq-btn-dl:hover { background:#047857; color:#fff; }
    .fq-btn-del { background:#fef2f2; color:#dc2626; } .fq-btn-del:hover { background:#dc2626; color:#fff; }

    .fq-preview { background:#f1f5f9; border-radius:14px; overflow:hidden; min-height:420px; display:flex;
                  align-items:center; justify-content:center; }
    .fq-preview iframe { width:100%; height:75vh; border:0; background:#fff; }
    .fq-preview img { max-width:100%; max-height:75vh; object-fit:contain; }

    .fq-drop { border:2px dashed #c7d2fe; border-radius:16px; background:linear-gradient(135deg,#fafaff,#f5f9ff);
               padding:28px 16px; text-align:center; cursor:pointer; transition:.15s; }
    .fq-drop:hover, .fq-drop.is-dragover { border-color:#6366f1; background:#eef2ff; }
    .fq-drop.is-disabled { pointer-events:none; opacity:.5; }

    .fq-progress { height:6px; background:#e2e8f0; border-radius:99px; overflow:hidden; margin-top:6px; }
    .fq-progress > div { height:100%; background:linear-gradient(90deg,#6366f1,#8b5cf6); width:0; transition:width .2s; }
</style>
@endsection

@section('content')

<div class="container mx-auto px-4 py-6 max-w-6xl">

    {{-- ===== Header: title + timer ===== --}}
    <div class="fq-card p-5 mb-5 flex flex-col md:flex-row md:items-center md:justify-between gap-4 sticky top-0 z-20">
        <div>
            <div class="flex items-center gap-2 mb-1">
                <span class="text-[11px] font-bold px-2 py-0.5 rounded-md bg-sky-100 text-sky-700"><i class="fas fa-file-arrow-up mr-1"></i>FILE BASED QUIZ</span>
            </div>
            <h2 class="text-lg md:text-xl font-bold text-gray-800">{{ $quiz->title }}</h2>
            <p class="text-xs text-gray-400 mt-0.5">{{ $attempt->product->name ?? '' }}</p>
        </div>
        <div class="flex items-center gap-5">
            <div class="text-right">
                <div class="text-3xl font-black text-indigo-600 fq-timer" id="timerDisplay">--:--</div>
                <div class="text-xs text-gray-400">সময় বাকি</div>
            </div>
            <button type="button" id="submitBtn" onclick="confirmSubmit()"
                class="px-5 py-3 rounded-xl bg-gradient-to-r from-indigo-600 to-violet-600 text-white font-bold shadow hover:opacity-90 disabled:opacity-50">
                <i class="fas fa-paper-plane mr-1"></i> জমা দাও
            </button>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-5 gap-5">

        {{-- ===== LEFT: Question note + files + preview ===== --}}
        <div class="lg:col-span-3 space-y-5">

            @foreach ($questions as $qi => $question)
                <div class="fq-card p-5">
                    <h3 class="font-bold text-gray-800 mb-3">
                        <i class="fas fa-file-lines text-indigo-500 mr-1"></i>
                        প্রশ্ন {{ $questions->count() > 1 ? '(' . ($qi + 1) . ')' : '' }}
                    </h3>

                    @if ($question->question)
                        <div class="fq-note mb-4"><i class="fas fa-circle-info text-indigo-500 mr-1"></i>{{ $question->question }}</div>
                    @endif

                    <div class="space-y-2">
                        @foreach ($question->files as $file)
                            @php
                                [$icon, $color] = file_type_icon($file->extension());
                                $viewUrl = route('user.quiz.question-file', [$attempt->id, $file->id]);
                                $previewable = $file->extension() === 'pdf' || str_starts_with((string) $file->mime_type, 'image/');
                            @endphp
                            <div class="fq-file" data-preview-url="{{ $previewable ? $viewUrl : '' }}" data-kind="{{ $file->extension() === 'pdf' ? 'pdf' : 'image' }}">
                                <i class="fas {{ $icon }} fq-ico" style="color: {{ $color }}"></i>
                                <span class="fq-name" title="{{ $file->original_name }}">{{ $file->original_name }}</span>
                                <span class="fq-size hidden sm:inline">{{ $file->humanSize() }}</span>
                                @if ($previewable)
                                    <button type="button" class="fq-btn fq-btn-view" onclick="previewFile(this.closest('.fq-file'))">
                                        <i class="fas fa-eye"></i> দেখো
                                    </button>
                                @endif
                                <a href="{{ $viewUrl }}?download=1" class="fq-btn fq-btn-dl">
                                    <i class="fas fa-download"></i> ডাউনলোড
                                </a>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach

            <div class="fq-card p-3" id="previewCard" style="display:none;">
                <div class="flex items-center justify-between px-2 pb-2">
                    <span class="text-sm font-semibold text-gray-700" id="previewTitle"><i class="fas fa-eye mr-1"></i> Preview</span>
                    <a id="previewOpenNew" href="#" target="_blank" class="text-xs text-indigo-600 font-semibold hover:underline">
                        <i class="fas fa-up-right-from-square mr-1"></i> নতুন ট্যাবে খোলো
                    </a>
                </div>
                <div class="fq-preview" id="previewBox"></div>
            </div>
        </div>

        {{-- ===== RIGHT: Answer upload ===== --}}
        <div class="lg:col-span-2">
            <div class="fq-card p-5 lg:sticky lg:top-28">
                <h3 class="font-bold text-gray-800 mb-1"><i class="fas fa-cloud-arrow-up text-violet-500 mr-1"></i> তোমার উত্তর আপলোড করো</h3>
                <p class="text-xs text-gray-400 mb-4">PDF, ছবি, DOCX, XLS — যেকোনো ফাইল। একটা বা একসাথে অনেকগুলো দিতে পারো।</p>

                <div class="fq-drop" id="dropZone"
                     onclick="document.getElementById('answerInput').click()"
                     ondragover="event.preventDefault(); this.classList.add('is-dragover')"
                     ondragleave="this.classList.remove('is-dragover')"
                     ondrop="event.preventDefault(); this.classList.remove('is-dragover'); queueFiles(event.dataTransfer.files)">
                    <div class="w-12 h-12 mx-auto mb-2 rounded-xl bg-gradient-to-br from-indigo-500 to-violet-500 text-white flex items-center justify-center text-xl">
                        <i class="fas fa-plus"></i>
                    </div>
                    <div class="font-bold text-sm text-indigo-900">ফাইল বাছাই করতে ক্লিক করো</div>
                    <div class="text-xs text-gray-400 mt-1">অথবা এখানে টেনে এনে ছেড়ে দাও</div>
                    <input type="file" id="answerInput" multiple class="hidden" onchange="queueFiles(this.files); this.value='';">
                </div>

                <div class="mt-4 space-y-2" id="uploadList"></div>

                <div id="emptyHint" class="text-center text-xs text-gray-400 py-3 {{ $attempt->files->isNotEmpty() ? 'hidden' : '' }}">
                    এখনো কোনো ফাইল আপলোড করা হয়নি।
                </div>

                <div class="mt-4 p-3 rounded-xl bg-amber-50 text-amber-800 text-xs leading-relaxed">
                    <i class="fas fa-triangle-exclamation mr-1"></i>
                    সময় শেষ হলে আর আপলোড করা যাবে না। ততক্ষণে যতগুলো ফাইল আপলোড হয়েছে সেগুলোই <b>auto-submit</b> হয়ে যাবে।
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script>
    const csrfToken  = '{{ csrf_token() }}';
    const uploadUrl  = @json(route('user.quiz.upload', $attempt->id));
    const submitUrl  = @json(route('user.quiz.submit-files', $attempt->id));
    let remainingSeconds = {{ (int) $remainingSeconds }};
    let timerInterval = null;
    let timeUp = false;
    let activeUploads = 0;
    const uploadQueue = [];

    @php
        $existingFilesPayload = $attempt->files->map(function ($f) use ($attempt) {
            [$icon, $color] = file_type_icon($f->extension());
            return [
                'id'         => $f->id,
                'name'       => $f->original_name,
                'size'       => $f->humanSize(),
                'icon'       => $icon,
                'color'      => $color,
                'url'        => route('user.quiz.answer-file', [$attempt->id, $f->id]),
                'delete_url' => route('user.quiz.answer-file.delete', [$attempt->id, $f->id]),
            ];
        })->values();
    @endphp
    const existingFiles = {!! json_encode($existingFilesPayload, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!};

    function escapeHtml(str) { const d = document.createElement('div'); d.textContent = str ?? ''; return d.innerHTML; }
    function humanSize(b) { if (!b) return '—'; const u = ['B','KB','MB','GB']; const i = Math.min(Math.floor(Math.log(b)/Math.log(1024)), 3); return (b/Math.pow(1024,i)).toFixed(i>=2?2:0)+' '+u[i]; }
    function toast(icon, title) { Swal.fire({ toast:true, position:'top-end', icon, title, showConfirmButton:false, timer:2500 }); }

    /* ===== Timer ===== */
    function updateTimer() {
        const s = Math.max(0, remainingSeconds);
        const h = Math.floor(s / 3600), m = Math.floor((s % 3600) / 60), sec = s % 60;
        const el = document.getElementById('timerDisplay');
        el.textContent = (h ? String(h).padStart(2,'0') + ':' : '') + String(m).padStart(2,'0') + ':' + String(sec).padStart(2,'0');
        el.classList.toggle('is-low', s <= 300);
    }

    function startTimer() {
        updateTimer();
        timerInterval = setInterval(() => {
            remainingSeconds--;
            updateTimer();
            if (remainingSeconds <= 0) { clearInterval(timerInterval); onTimeUp(); }
        }, 1000);
    }

    function onTimeUp() {
        timeUp = true;
        document.getElementById('dropZone').classList.add('is-disabled');
        document.getElementById('submitBtn').disabled = true;
        uploadQueue.length = 0;

        // চলমান আপলোড থাকলে সেগুলো শেষ হওয়া পর্যন্ত একটু অপেক্ষা, তারপর auto-submit
        const waitThenSubmit = () => activeUploads > 0 ? setTimeout(waitThenSubmit, 1000) : doSubmit(true);
        Swal.fire({ icon:'warning', title:'সময় শেষ!', text:'তোমার আপলোড করা ফাইলগুলো জমা দেওয়া হচ্ছে...', allowOutsideClick:false, showConfirmButton:false });
        waitThenSubmit();
    }

    /* ===== Question file preview ===== */
    function previewFile(row, scroll = true) {
        const url = row.dataset.previewUrl;
        if (!url) return;
        document.querySelectorAll('.fq-file').forEach(r => r.classList.remove('is-active'));
        row.classList.add('is-active');

        const box = document.getElementById('previewBox');
        box.innerHTML = row.dataset.kind === 'pdf'
            ? `<iframe src="${url}#toolbar=1&view=FitH"></iframe>`
            : `<img src="${url}" alt="">`;
        document.getElementById('previewTitle').innerHTML = '<i class="fas fa-eye mr-1"></i> ' + escapeHtml(row.querySelector('.fq-name').textContent);
        document.getElementById('previewOpenNew').href = url;
        const card = document.getElementById('previewCard');
        card.style.display = 'block';
        if (scroll) card.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }

    /* ===== Answer upload (একটার পর একটা, প্রতিটার আলাদা progress) ===== */
    function renderUploadedRow(file) {
        const el = document.createElement('div');
        el.className = 'fq-file';
        el.dataset.fileId = file.id;
        el.innerHTML = `
            <i class="fas ${file.icon} fq-ico" style="color:${file.color}"></i>
            <a href="${file.url}" target="_blank" class="fq-name hover:underline" title="${escapeHtml(file.name)}">${escapeHtml(file.name)}</a>
            <span class="fq-size">${file.size}</span>
            <button type="button" class="fq-btn fq-btn-del" onclick="deleteAnswer(this, '${file.delete_url}')" title="মুছে ফেলো">
                <i class="fas fa-trash"></i>
            </button>`;
        return el;
    }

    function refreshEmptyHint() {
        document.getElementById('emptyHint').classList.toggle('hidden', document.querySelectorAll('#uploadList .fq-file').length > 0);
    }

    function queueFiles(fileList) {
        if (timeUp) return;
        Array.from(fileList).forEach(file => {
            const row = document.createElement('div');
            row.className = 'fq-file flex-wrap';
            row.innerHTML = `
                <i class="fas fa-spinner fa-spin fq-ico text-indigo-500"></i>
                <span class="fq-name">${escapeHtml(file.name)}</span>
                <span class="fq-size">${humanSize(file.size)}</span>
                <div class="w-full"><div class="fq-progress"><div></div></div>
                <div class="text-[11px] text-gray-400 mt-1 fq-status">অপেক্ষায়...</div></div>`;
            document.getElementById('uploadList').appendChild(row);
            uploadQueue.push({ file, row });
        });
        refreshEmptyHint();
        processQueue();
    }

    function processQueue() {
        if (activeUploads > 0 || uploadQueue.length === 0 || timeUp) return;
        const { file, row } = uploadQueue.shift();
        activeUploads++;

        const fd = new FormData();
        fd.append('file', file);

        const xhr = new XMLHttpRequest();
        xhr.open('POST', uploadUrl);
        xhr.setRequestHeader('X-CSRF-TOKEN', csrfToken);
        xhr.setRequestHeader('Accept', 'application/json');

        const bar = row.querySelector('.fq-progress > div');
        const status = row.querySelector('.fq-status');

        xhr.upload.onprogress = e => {
            if (e.lengthComputable) {
                const pct = Math.round(e.loaded / e.total * 100);
                bar.style.width = pct + '%';
                status.textContent = `আপলোড হচ্ছে... ${pct}%`;
            }
        };

        xhr.onload = () => {
            activeUploads--;
            let data = {};
            try { data = JSON.parse(xhr.responseText); } catch (e) {}

            if (xhr.status >= 200 && xhr.status < 300 && data.success) {
                row.replaceWith(renderUploadedRow(data.file));
            } else {
                let msg = data.message || (data.errors ? Object.values(data.errors)[0][0] : 'আপলোড ব্যর্থ হয়েছে।');
                if (xhr.status === 413) msg = 'ফাইলটা সার্ভারের আপলোড লিমিটের চেয়ে বড়।';
                if (xhr.status === 419) msg = 'সেশন শেষ হয়ে গেছে, পেজটা রিফ্রেশ করো।';
                row.querySelector('.fq-ico').className = 'fas fa-circle-exclamation fq-ico text-red-500';
                bar.style.background = '#ef4444';
                status.className = 'text-[11px] text-red-500 mt-1';
                status.textContent = msg;
                const rm = document.createElement('button');
                rm.className = 'fq-btn fq-btn-del'; rm.innerHTML = '<i class="fas fa-times"></i>';
                rm.onclick = () => { row.remove(); refreshEmptyHint(); };
                row.insertBefore(rm, row.querySelector('.w-full'));
                if (data.finished && data.redirect) { window.location.href = data.redirect; return; }
            }
            refreshEmptyHint();
            processQueue();
        };

        xhr.onerror = () => {
            activeUploads--;
            status.className = 'text-[11px] text-red-500 mt-1';
            status.textContent = 'নেটওয়ার্ক সমস্যা — আবার চেষ্টা করো।';
            processQueue();
        };

        xhr.send(fd);
    }

    function deleteAnswer(btn, url) {
        Swal.fire({ title:'ফাইলটা মুছে ফেলবে?', icon:'question', showCancelButton:true, confirmButtonText:'হ্যাঁ, মুছে ফেলো', cancelButtonText:'না', confirmButtonColor:'#dc2626' })
        .then(r => {
            if (!r.isConfirmed) return;
            fetch(url, { method:'DELETE', headers:{ 'X-CSRF-TOKEN': csrfToken, 'Accept':'application/json' } })
                .then(async res => ({ ok: res.ok, data: await res.json() }))
                .then(({ ok, data }) => {
                    if (ok && data.success) { btn.closest('.fq-file').remove(); refreshEmptyHint(); toast('success', 'মুছে ফেলা হয়েছে'); }
                    else toast('error', data.message || 'মোছা যায়নি');
                });
        });
    }

    /* ===== Submit ===== */
    function confirmSubmit() {
        if (activeUploads > 0 || uploadQueue.length > 0) {
            Swal.fire({ icon:'info', title:'একটু অপেক্ষা করো', text:'ফাইল আপলোড এখনো চলছে।' });
            return;
        }
        const count = document.querySelectorAll('#uploadList .fq-file[data-file-id]').length;
        if (count === 0) {
            Swal.fire({ icon:'warning', title:'কোনো ফাইল নেই', text:'জমা দেওয়ার আগে অন্তত ১টা উত্তরের ফাইল আপলোড করো।' });
            return;
        }
        Swal.fire({
            title: 'উত্তর জমা দেবে?',
            html: `তুমি <b>${count}</b>টা ফাইল জমা দিচ্ছ। জমা দেওয়ার পর আর পরিবর্তন করা যাবে না।`,
            icon: 'question', showCancelButton: true,
            confirmButtonText: 'হ্যাঁ, জমা দাও', cancelButtonText: 'না', confirmButtonColor: '#4f46e5',
        }).then(r => { if (r.isConfirmed) doSubmit(false); });
    }

    function doSubmit(auto) {
        clearInterval(timerInterval);
        document.getElementById('submitBtn').disabled = true;
        fetch(submitUrl, { method:'POST', headers:{ 'X-CSRF-TOKEN': csrfToken, 'Accept':'application/json' } })
            .then(async res => ({ ok: res.ok, data: await res.json() }))
            .then(({ ok, data }) => {
                if (data.redirect) { window.location.href = data.redirect; return; }
                document.getElementById('submitBtn').disabled = false;
                if (!auto) startTimer();
                Swal.fire({ icon:'error', title: data.message || 'জমা দেওয়া যায়নি।' });
            })
            .catch(() => { document.getElementById('submitBtn').disabled = false; Swal.fire({ icon:'error', title:'নেটওয়ার্ক সমস্যা' }); });
    }

    // বড় ফাইল আপলোড চলার সময় ভুলে পেজ ছেড়ে গেলে সতর্ক করা
    window.addEventListener('beforeunload', e => {
        if (activeUploads > 0 || uploadQueue.length > 0) { e.preventDefault(); e.returnValue = ''; }
    });

    existingFiles.forEach(f => document.getElementById('uploadList').appendChild(renderUploadedRow(f)));
    refreshEmptyHint();
    startTimer();

    // প্রথম PDF/ছবি নিজে থেকেই preview তে খুলে দেওয়া
    const firstPreview = document.querySelector('.fq-file[data-preview-url]:not([data-preview-url=""])');
    if (firstPreview) previewFile(firstPreview, false);
</script>
@endsection
