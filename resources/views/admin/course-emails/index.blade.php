@extends('admin.layouts.app')
@section('title', 'Email Students')

@section('content')
@include('admin.course-emails.partials.styles')

<div class="pg ce-wrap">

    <div class="ce-hero">
        <div class="d-flex align-items-center gap-3">
            <span class="ce-hero-icon"><i class="fa fa-envelope-open-text"></i></span>
            <div>
                <h5 class="mb-0 fw-bold text-white">Email Students</h5>
                <div class="ce-hero-sub">একটা কোর্স নির্দিষ্ট তারিখের মধ্যে যারা কিনেছে, তাদের সবাইকে একসাথে ইমেইল পাঠান</div>
            </div>
        </div>
    </div>

    <div class="row g-3">
        {{-- ================= Compose ================= --}}
        <div class="col-xl-8">
            <div class="ce-card">
                <div class="ce-card-h"><i class="fa fa-pen-to-square"></i> New Email</div>

                <form id="composeForm" onsubmit="return false;">
                    {{-- To --}}
                    <div class="ce-row">
                        <div class="ce-label">To</div>
                        <div class="ce-field">
                            <div class="row g-2">
                                <div class="col-md-6">
                                    <label class="ce-sub">Course</label>
                                    <select id="product_id" class="ce-input">
                                        <option value="">— কোর্স বাছাই করুন —</option>
                                        @foreach ($courses as $c)
                                            <option value="{{ $c->id }}">{{ $c->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-3 col-6">
                                    <label class="ce-sub">Purchased From</label>
                                    <input type="date" id="purchased_from" class="ce-input">
                                </div>
                                <div class="col-md-3 col-6">
                                    <label class="ce-sub">Purchased To</label>
                                    <input type="date" id="purchased_to" class="ce-input" value="{{ now()->format('Y-m-d') }}">
                                </div>
                            </div>

                            <div id="recipientBar" class="ce-recipient-bar">
                                <i class="fa fa-circle-info"></i> কোর্স আর তারিখ বাছাই করলে প্রাপকদের তালিকা এখানে আসবে।
                            </div>

                            <div id="recipientPanel" class="ce-recipient-panel d-none">
                                <div class="d-flex gap-2 align-items-center p-2 border-bottom flex-wrap">
                                    <label class="d-flex align-items-center gap-2 mb-0 small fw-semibold">
                                        <input type="checkbox" id="selectAll" checked> সবাই
                                    </label>
                                    <input type="text" id="recipientSearch" class="ce-input ce-input-sm ms-auto" placeholder="নাম / ইমেইল / ফোন খুঁজুন" style="max-width:240px;">
                                </div>
                                <div class="ce-recipient-list" id="recipientList"></div>
                            </div>
                        </div>
                    </div>

                    {{-- Subject --}}
                    <div class="ce-row">
                        <div class="ce-label">Subject</div>
                        <div class="ce-field">
                            <input type="text" id="subject" class="ce-input" maxlength="255" placeholder="যেমন: আগামীকাল রাত ৮টায় লাইভ ক্লাস — {course}">
                        </div>
                    </div>

                    {{-- Description --}}
                    <div class="ce-row ce-row-top">
                        <div class="ce-label">Message</div>
                        <div class="ce-field">
                            <div class="ce-vars mb-2">
                                <span class="text-muted small me-1">প্রাপক অনুযায়ী বদলাবে:</span>
                                <button type="button" class="ce-var" onclick="insertVar('{name}')">{name} ছাত্রের নাম</button>
                                <button type="button" class="ce-var" onclick="insertVar('{course}')">{course} কোর্সের নাম</button>
                            </div>
                            <textarea id="body" class="summernote"><p>প্রিয় {name},</p><p><br></p><p>ধন্যবাদ।</p></textarea>
                        </div>
                    </div>

                    <div class="ce-actions">
                        <div class="d-flex gap-2 align-items-center flex-wrap">
                            <input type="email" id="test_email" class="ce-input ce-input-sm" style="max-width:240px;"
                                   value="{{ auth('admin')->user()->email ?? '' }}" placeholder="টেস্ট ইমেইলের ঠিকানা">
                            <button type="button" class="ce-btn ce-btn-light" id="testBtn" onclick="sendTest()">
                                <i class="fa fa-flask"></i> Send Test
                            </button>
                        </div>
                        <button type="button" class="ce-btn ce-btn-primary" id="sendBtn" onclick="sendCampaign()" disabled>
                            <i class="fa fa-paper-plane"></i> <span id="sendBtnText">Send Email</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>

        {{-- ================= Tips ================= --}}
        <div class="col-xl-4">
            <div class="ce-card">
                <div class="ce-card-h"><i class="fa fa-lightbulb" style="color:#f59e0b"></i> কীভাবে কাজ করে</div>
                <div class="p-3 small text-secondary lh-lg">
                    <div class="ce-step"><span>1</span> কোর্স আর <b>কেনার তারিখ</b> (From – To) বাছাই করুন। ঐ সময়ের মধ্যে যারা কোর্সটা কিনেছে (Paid), শুধু তারাই প্রাপক হবে।</div>
                    <div class="ce-step"><span>2</span> চাইলে তালিকা থেকে কাউকে বাদ দিন। যাদের আসল ইমেইল নেই (ডামি / খালি), তাদের পাঠানো হবে না।</div>
                    <div class="ce-step"><span>3</span> Subject আর Message লিখুন। <code>{name}</code> লিখলে প্রত্যেকের নিজের নাম বসবে।</div>
                    <div class="ce-step"><span>4</span> আগে <b>Send Test</b> দিয়ে নিজের ইনবক্সে দেখে নিন, তারপর <b>Send Email</b>।</div>
                    <div class="ce-step mb-0"><span>5</span> পাঠানোর সময় পেজটা খোলা রাখুন। বন্ধ হয়ে গেলে নিচের তালিকা থেকে <b>Continue</b> দিয়ে বাকিগুলো পাঠানো যাবে।</div>
                </div>
            </div>
        </div>
    </div>

    {{-- ================= History ================= --}}
    <div class="ce-card mt-3">
        <div class="ce-card-h"><i class="fa fa-clock-rotate-left"></i> Sent Emails</div>
        <div class="table-responsive">
            <table class="table ce-table mb-0 align-middle">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Subject</th>
                        <th>Course</th>
                        <th>Purchased Between</th>
                        <th class="text-center">Delivery</th>
                        <th>Status</th>
                        <th class="text-end">Action</th>
                    </tr>
                </thead>
                <tbody>
                @forelse ($campaigns as $c)
                    <tr>
                        <td style="min-width:120px;">
                            <div class="fw-semibold small">{{ $c->created_at->format('d M Y') }}</div>
                            <div class="text-muted small">{{ $c->created_at->format('h:i A') }}</div>
                        </td>
                        <td style="min-width:220px;">
                            <div class="fw-bold small">{{ Str::limit($c->subject, 70) }}</div>
                            <div class="text-muted small">by {{ $c->sender->name ?? '—' }}</div>
                        </td>
                        <td class="small" style="min-width:160px;">{{ $c->product->name ?? '—' }}</td>
                        <td><span class="ce-range">{{ $c->purchased_from->format('d M y') }} <i class="fa fa-arrow-right mx-1"></i> {{ $c->purchased_to->format('d M y') }}</span></td>
                        <td class="text-center" style="min-width:150px;">
                            <div class="ce-mini-progress"><div style="width: {{ $c->progressPercent() }}%"></div></div>
                            <div class="small mt-1">
                                <span class="text-success fw-bold">{{ $c->sent }}</span> /
                                {{ $c->total }}
                                @if ($c->failed) · <span class="text-danger fw-bold">{{ $c->failed }} failed</span>@endif
                            </div>
                        </td>
                        <td>
                            @if ($c->status === 'completed')
                                <span class="ce-badge {{ $c->failed ? 'ce-badge-warn' : 'ce-badge-ok' }}"><i class="fa {{ $c->failed ? 'fa-triangle-exclamation' : 'fa-check' }}"></i> {{ $c->failed ? 'Partly sent' : 'Sent' }}</span>
                            @else
                                <span class="ce-badge ce-badge-pending"><i class="fa fa-pause"></i> {{ $c->pendingCount() }} pending</span>
                            @endif
                        </td>
                        <td class="text-end" style="white-space:nowrap;">
                            @if ($c->status !== 'completed')
                                <button type="button" class="ce-btn ce-btn-sm ce-btn-primary" onclick="startProcessing(@js(route('admin.course-emails.process', $c->id)), {{ $c->total }}, @js(route('admin.course-emails.show', $c->id)))">
                                    <i class="fa fa-play"></i> Continue
                                </button>
                            @endif
                            <a href="{{ route('admin.course-emails.show', $c->id) }}" class="ce-btn ce-btn-sm ce-btn-light"><i class="fa fa-eye"></i> View</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center text-muted py-5"><i class="fa fa-inbox fa-2x d-block mb-2" style="color:#c4b5fd"></i>এখনো কোনো ইমেইল পাঠানো হয়নি।</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        @if ($campaigns->hasPages())
            <div class="p-3">{{ $campaigns->links() }}</div>
        @endif
    </div>
</div>

@include('admin.course-emails.partials.progress-modal')
@endsection

@section('script')
<script>
    const ceToken = '{{ csrf_token() }}';
    const ceRoutes = {
        recipients: @json(route('admin.course-emails.recipients')),
        test: @json(route('admin.course-emails.test')),
        store: @json(route('admin.course-emails.store')),
    };
    let ceStudents = [];

    const $id = (x) => document.getElementById(x);
    const esc = (s) => { const d = document.createElement('div'); d.textContent = s ?? ''; return d.innerHTML; };

    async function cePost(url, body) {
        const res = await fetch(url, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': ceToken },
            body: JSON.stringify(body || {}),
        });
        let data = {};
        try { data = await res.json(); } catch (e) {}
        if (!res.ok) {
            data.__error = data.errors ? Object.values(data.errors)[0][0] : (data.message || 'Something went wrong.');
        }
        return data;
    }

    function ceToast(icon, title) {
        Swal.fire({ toast: true, position: 'top-end', icon, title, showConfirmButton: false, timer: 3500 });
    }

    /* ===== To: recipients ===== */
    let loadTimer = null;
    ['product_id', 'purchased_from', 'purchased_to'].forEach(id => $id(id).addEventListener('change', () => {
        clearTimeout(loadTimer);
        loadTimer = setTimeout(loadRecipients, 200);
    }));

    async function loadRecipients() {
        const product_id = $id('product_id').value, purchased_from = $id('purchased_from').value, purchased_to = $id('purchased_to').value;
        ceStudents = [];
        $id('recipientPanel').classList.add('d-none');

        if (!product_id || !purchased_from || !purchased_to) {
            $id('recipientBar').innerHTML = '<i class="fa fa-circle-info"></i> কোর্স আর তারিখ বাছাই করলে প্রাপকদের তালিকা এখানে আসবে।';
            updateSendButton();
            return;
        }

        $id('recipientBar').innerHTML = '<i class="fa fa-spinner fa-spin"></i> প্রাপক খোঁজা হচ্ছে...';
        const data = await cePost(ceRoutes.recipients, { product_id, purchased_from, purchased_to });

        if (data.__error) {
            $id('recipientBar').innerHTML = `<span class="text-danger"><i class="fa fa-circle-exclamation"></i> ${esc(data.__error)}</span>`;
            updateSendButton();
            return;
        }

        ceStudents = data.students.map(s => ({ ...s, checked: s.deliverable }));
        renderRecipients();
    }

    function renderRecipients() {
        const q = $id('recipientSearch').value.trim().toLowerCase();
        const list = ceStudents.filter(s => !q || [s.name, s.email, s.phone].join(' ').toLowerCase().includes(q));

        $id('recipientList').innerHTML = list.length ? list.map(s => `
            <label class="ce-recipient ${s.deliverable ? '' : 'is-off'}">
                <input type="checkbox" ${s.checked ? 'checked' : ''} ${s.deliverable ? '' : 'disabled'} onchange="toggleRecipient(${s.id}, this.checked)">
                <span class="ce-avatar">${esc((s.name || '?').trim().charAt(0).toUpperCase())}</span>
                <span class="flex-grow-1 min-w-0">
                    <span class="d-block fw-semibold text-truncate">${esc(s.name || '—')}</span>
                    <span class="d-block text-muted small text-truncate">${esc(s.email || '—')} ${s.phone ? '· ' + esc(s.phone) : ''}</span>
                </span>
                <span class="text-end small flex-shrink-0">
                    ${s.deliverable ? '' : `<span class="ce-badge ce-badge-off">${esc(s.reason)}</span><br>`}
                    <span class="text-muted">${esc(s.purchased_at)}</span>
                </span>
            </label>`).join('') : '<div class="text-center text-muted small py-4">কাউকে পাওয়া যায়নি</div>';

        $id('recipientPanel').classList.toggle('d-none', ceStudents.length === 0);
        updateSummary();
    }

    function toggleRecipient(id, checked) {
        const s = ceStudents.find(x => x.id === id);
        if (s) s.checked = checked;
        updateSummary();
    }

    $id('selectAll').addEventListener('change', function () {
        ceStudents.forEach(s => { if (s.deliverable) s.checked = this.checked; });
        renderRecipients();
    });
    $id('recipientSearch').addEventListener('input', renderRecipients);

    function updateSummary() {
        const total = ceStudents.length;
        const selected = ceStudents.filter(s => s.checked).length;
        const skipped = ceStudents.filter(s => !s.deliverable).length;

        $id('recipientBar').innerHTML = total === 0
            ? '<span class="text-warning"><i class="fa fa-user-slash"></i> এই তারিখের মধ্যে কেউ কোর্সটা কেনেনি।</span>'
            : `<span class="ce-chip"><i class="fa fa-users"></i> ${selected} জন প্রাপক</span>
               <span class="text-muted small ms-2">মোট ${total} জন কিনেছে${skipped ? ` · ${skipped} জনের আসল ইমেইল নেই (বাদ)` : ''}</span>`;
        updateSendButton();
    }

    function updateSendButton() {
        const n = ceStudents.filter(s => s.checked).length;
        $id('sendBtn').disabled = n === 0;
        $id('sendBtnText').textContent = n ? `Send to ${n} student${n > 1 ? 's' : ''}` : 'Send Email';
    }

    /* ===== Message ===== */
    function bodyHtml() {
        return window.jQuery && $('#body').summernote ? $('#body').summernote('code') : $id('body').value;
    }

    function insertVar(v) {
        if (window.jQuery && $('#body').summernote) {
            $('#body').summernote('focus');
            $('#body').summernote('insertText', v);
        }
    }

    function payload() {
        return {
            product_id: $id('product_id').value,
            purchased_from: $id('purchased_from').value,
            purchased_to: $id('purchased_to').value,
            subject: $id('subject').value.trim(),
            body: bodyHtml(),
        };
    }

    function validateMessage(p) {
        if (!p.product_id) return 'কোর্স বাছাই করুন।';
        if (!p.subject) return 'Subject লিখুন।';
        const tmp = document.createElement('div'); tmp.innerHTML = p.body;
        if (!tmp.textContent.trim()) return 'Message লিখুন।';
        return null;
    }

    async function sendTest() {
        const p = payload();
        const err = validateMessage(p);
        if (err) return ceToast('warning', err);
        p.test_email = $id('test_email').value.trim();

        const btn = $id('testBtn');
        btn.disabled = true; btn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Sending...';
        const data = await cePost(ceRoutes.test, p);
        btn.disabled = false; btn.innerHTML = '<i class="fa fa-flask"></i> Send Test';

        if (data.__error) Swal.fire({ icon: 'error', title: 'টেস্ট ইমেইল যায়নি', text: data.__error });
        else ceToast('success', data.message);
    }

    async function sendCampaign() {
        const p = payload();
        const err = validateMessage(p);
        if (err) return ceToast('warning', err);

        p.user_ids = ceStudents.filter(s => s.checked).map(s => s.id);
        if (!p.user_ids.length) return ceToast('warning', 'অন্তত ১ জন প্রাপক বাছাই করুন।');

        const course = $id('product_id').selectedOptions[0].textContent.trim();
        const ok = await Swal.fire({
            icon: 'question',
            title: 'ইমেইল পাঠাবেন?',
            html: `<b>${p.user_ids.length}</b> জন ছাত্রকে পাঠানো হবে<br><small class="text-muted">${esc(course)}</small><br><br><b>${esc(p.subject)}</b>`,
            showCancelButton: true, confirmButtonText: 'হ্যাঁ, পাঠান', cancelButtonText: 'না', confirmButtonColor: '#4f46e5',
        });
        if (!ok.isConfirmed) return;

        $id('sendBtn').disabled = true;
        const data = await cePost(ceRoutes.store, p);
        if (data.__error) {
            $id('sendBtn').disabled = false;
            return Swal.fire({ icon: 'error', title: data.__error });
        }

        startProcessing(data.process_url, data.total, data.show_url);
    }
</script>
@include('admin.course-emails.partials.progress-script')
@endsection
