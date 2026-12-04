{{-- ================= Course-wise Live Class (Manage Course → Live Class ট্যাব) ================= --}}
@php
    $lcStats = [
        'total'    => $liveClasses->count(),
        'upcoming' => $liveClasses->filter(fn($c) => $c->status() === 'upcoming')->count(),
        'live'     => $liveClasses->filter(fn($c) => $c->status() === 'live')->count(),
        'nolink'   => $liveClasses->filter(fn($c) => $c->status() !== 'ended' && !$c->meeting_link)->count(),
    ];
    $firstClass = $liveClasses->sortBy('start_at')->first();
    $lastClass  = $liveClasses->sortByDesc('end_at')->first();
    $lcDefaults = [
        'enroll_start' => $lastLiveClass?->enroll_start?->format('Y-m-d'),
        'enroll_end'   => $lastLiveClass?->enroll_end?->format('Y-m-d'),
    ];
@endphp

<div class="section-card mb-4">
    <div class="section-head justify-content-between flex-wrap">
        <div class="d-flex align-items-center gap-3">
            <span class="section-badge" style="background:linear-gradient(135deg,#ef4444,#b91c1c);"><i class="fa fa-tower-broadcast"></i></span>
            <div>
                <h6 class="mb-0 fw-bold">Live Classes</h6>
                <small class="text-muted">
                    @if ($firstClass)
                        <i class="fa fa-calendar-days me-1"></i>
                        {{ $firstClass->start_at->format('d M Y') }} থেকে {{ $lastClass->end_at->format('d M Y') }} পর্যন্ত মোট {{ $lcStats['total'] }}টা লাইভ ক্লাস
                    @else
                        এই কোর্সে এখনো কোনো লাইভ ক্লাস নেই
                    @endif
                </small>
            </div>
        </div>
        <button type="button" class="btn btn-gradient-submit btn-sm rounded-pill px-3" onclick="openLiveClassModal()">
            <i class="fa fa-plus me-1"></i> New Live Class
        </button>
    </div>

    <div class="lc-stats">
        <div class="lc-stat"><div class="n" style="color:#4338ca">{{ $lcStats['total'] }}</div><div class="l">Total</div></div>
        <div class="lc-stat"><div class="n" style="color:#d97706">{{ $lcStats['upcoming'] }}</div><div class="l">Upcoming</div></div>
        <div class="lc-stat"><div class="n" style="color:#dc2626">{{ $lcStats['live'] }}</div><div class="l">Live Now</div></div>
        <div class="lc-stat"><div class="n" style="color:{{ $lcStats['nolink'] ? '#9a3412' : '#16a34a' }}">{{ $lcStats['nolink'] }}</div><div class="l">Link Missing</div></div>
    </div>

    <div class="table-responsive">
        <table class="table lc-table mb-0 align-middle">
            <thead>
                <tr>
                    <th>Class</th>
                    <th>Schedule</th>
                    <th>Enrollment Window <i class="fa fa-circle-info text-muted" title="এই তারিখের মধ্যে যারা কোর্স কিনেছে শুধু তারাই ক্লাসটা দেখবে"></i></th>
                    <th class="text-center">Students</th>
                    <th>Meeting Link</th>
                    <th>Status</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
            @forelse ($liveClasses as $lc)
                @php
                    $st = $lc->status();
                    [$pName, $pIcon, $pColor] = $lc->platform();
                    $lcPayload = [
                        'id'           => $lc->id,
                        'title'        => $lc->title,
                        'description'  => $lc->description,
                        'meeting_link' => $lc->meeting_link,
                        'status'       => (int) $lc->status,
                        'class_date'   => $lc->start_at->format('Y-m-d'),
                        'start_time'   => $lc->start_at->format('H:i'),
                        'end_time'     => $lc->end_at->format('H:i'),
                        'enroll_start' => $lc->enroll_start->format('Y-m-d'),
                        'enroll_end'   => $lc->enroll_end->format('Y-m-d'),
                    ];
                @endphp
                <tr class="{{ $st === 'ended' ? 'lc-ended' : '' }} {{ !$lc->status ? 'lc-hidden' : '' }}">
                    <td style="min-width:200px;">
                        <div class="fw-bold" style="font-size:14px;">{{ $lc->title }}</div>
                        @if ($lc->description)
                            <div class="text-muted small text-truncate" style="max-width:260px;" title="{{ $lc->description }}">{{ $lc->description }}</div>
                        @endif
                        @if (!$lc->status)
                            <span class="badge bg-secondary mt-1">Hidden</span>
                        @endif
                    </td>
                    <td style="min-width:170px;">
                        <div class="fw-semibold small"><i class="fa fa-calendar me-1 text-primary"></i>{{ $lc->start_at->format('d M Y, D') }}</div>
                        <div class="text-muted small"><i class="fa fa-clock me-1"></i>{{ $lc->start_at->format('h:i A') }} – {{ $lc->end_at->format('h:i A') }}</div>
                    </td>
                    <td style="min-width:170px;">
                        <span class="lc-window">{{ $lc->enroll_start->format('d M Y') }} <i class="fa fa-arrow-right mx-1"></i> {{ $lc->enroll_end->format('d M Y') }}</span>
                    </td>
                    <td class="text-center">
                        <span class="lc-count"><i class="fa fa-user-graduate me-1"></i>{{ $lc->eligibleStudentsCount() }}</span>
                    </td>
                    <td style="min-width:180px;">
                        @if ($lc->meeting_link)
                            <a href="{{ $lc->meeting_link }}" target="_blank" class="lc-link" title="{{ $lc->meeting_link }}">
                                <i class="fa {{ $pIcon }}" style="color:{{ $pColor }}"></i> {{ $pName }}
                            </a>
                            <button type="button" class="btn btn-link btn-sm p-0 ms-1 text-muted" title="Change link"
                                onclick="openLinkModal({{ $lc->id }}, @js($lc->title), @js($lc->meeting_link))"><i class="fa fa-pen"></i></button>
                        @elseif ($st !== 'ended')
                            <button type="button" class="lc-addlink" onclick="openLinkModal({{ $lc->id }}, @js($lc->title), '')">
                                <i class="fa fa-link"></i> Add Link
                            </button>
                        @else
                            <span class="text-muted small">—</span>
                        @endif
                    </td>
                    <td>
                        @if ($st === 'live')
                            <span class="lc-badge lc-live"><span class="lc-dot"></span> Live Now</span>
                        @elseif ($st === 'upcoming')
                            <span class="lc-badge lc-up"><i class="fa fa-hourglass-start"></i> {{ $lc->start_at->diffForHumans() }}</span>
                        @else
                            <span class="lc-badge lc-done"><i class="fa fa-check"></i> Ended</span>
                        @endif
                    </td>
                    <td class="text-end" style="white-space:nowrap;">
                        <button type="button" class="icon-btn icon-btn-edit" title="Edit" onclick='openLiveClassModal(@json($lcPayload))'>
                            <i class="fa fa-pen"></i>
                        </button>
                        <button type="button" class="icon-btn icon-btn-delete" title="Delete" onclick="deleteLiveClass({{ $lc->id }})">
                            <i class="fa fa-trash"></i>
                        </button>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7">
                        <div class="empty-state border-0">
                            <i class="fa fa-tower-broadcast fa-2x mb-2" style="color:#fca5a5;"></i>
                            <p class="text-muted mb-2">এখনো কোনো লাইভ ক্লাস তৈরি করা হয়নি।</p>
                            <button type="button" class="btn btn-outline-purple btn-sm rounded-pill px-3" onclick="openLiveClassModal()">
                                <i class="fa fa-plus me-1"></i> প্রথম লাইভ ক্লাস তৈরি করুন
                            </button>
                        </div>
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- ============ Live Class Create / Edit Modal ============ -->
<div class="modal fade" id="liveClassModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form id="liveClassForm" novalidate>
                <div class="modal-header bg-gradient-purple text-white">
                    <h5 class="modal-title" id="liveClassModalTitle"><i class="fa fa-tower-broadcast me-2"></i>New Live Class</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" id="lc_id">
                    <div class="alert alert-danger py-2 small d-none" id="lc_error"></div>

                    <div class="row g-3">
                        <div class="col-md-8">
                            <label class="form-label">Class Title <span class="text-danger">*</span></label>
                            <input type="text" id="lc_title" class="form-control custom-field" placeholder="যেমন: গণিত — ভগ্নাংশ (লাইভ ক্লাস ১)">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Visibility</label>
                            <select id="lc_status" class="form-select custom-field">
                                <option value="1">Active (ছাত্ররা দেখবে)</option>
                                <option value="0">Hidden</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Description <small class="text-muted fw-normal">(optional)</small></label>
                            <textarea id="lc_description" rows="2" class="form-control custom-field" placeholder="এই ক্লাসে কী পড়ানো হবে..."></textarea>
                        </div>

                        <div class="col-12"><div class="lc-form-section"><i class="fa fa-clock me-1"></i> Class Schedule — কখন থেকে কখন পর্যন্ত ক্লাস হবে</div></div>
                        <div class="col-md-4">
                            <label class="form-label">Date <span class="text-danger">*</span></label>
                            <input type="date" id="lc_class_date" class="form-control custom-field">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Start Time <span class="text-danger">*</span></label>
                            <input type="time" id="lc_start_time" class="form-control custom-field">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">End Time <span class="text-danger">*</span></label>
                            <input type="time" id="lc_end_time" class="form-control custom-field">
                        </div>

                        <div class="col-12">
                            <div class="lc-form-section"><i class="fa fa-users me-1"></i> Enrollment Window — কারা এই ক্লাস দেখবে</div>
                            <small class="text-muted d-block mt-1">এই দুই তারিখের মধ্যে যে ছাত্ররা কোর্সটা কিনেছে, শুধু তাদের <b>My Courses</b>-এ এই ক্লাসের schedule দেখাবে।</small>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Purchased From <span class="text-danger">*</span></label>
                            <input type="date" id="lc_enroll_start" class="form-control custom-field">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Purchased To <span class="text-danger">*</span></label>
                            <input type="date" id="lc_enroll_end" class="form-control custom-field">
                        </div>

                        <div class="col-12"><div class="lc-form-section"><i class="fa fa-video me-1"></i> Meeting Link</div></div>
                        <div class="col-12">
                            <input type="url" id="lc_meeting_link" class="form-control custom-field" placeholder="https://meet.google.com/xxx-xxxx-xxx">
                            <small class="text-muted">এখন না দিলেও চলবে — পরে টেবিল থেকে "Add Link" দিয়ে দিতে পারবেন। লিংক দিলেই ছাত্ররা Join বাটন পাবে।</small>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary rounded-pill" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-gradient-submit rounded-pill px-4" id="lc_submit">
                        <i class="fa fa-save me-1"></i> Save Live Class
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ============ Quick Meeting Link Modal ============ -->
<div class="modal fade" id="liveLinkModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="liveLinkForm">
                <div class="modal-header bg-gradient-purple text-white">
                    <h5 class="modal-title"><i class="fa fa-link me-2"></i>Meeting Link</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" id="ll_id">
                    <div class="fw-semibold mb-2" id="ll_title"></div>
                    <input type="url" id="ll_link" class="form-control custom-field" placeholder="https://meet.google.com/xxx-xxxx-xxx">
                    <small class="text-muted">Google Meet, Zoom, Teams, YouTube Live — যেকোনো লিংক। খালি রেখে সেভ করলে লিংক সরে যাবে।</small>
                    <div class="alert alert-danger py-2 small d-none mt-2" id="ll_error"></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary rounded-pill" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-gradient-submit rounded-pill px-4"><i class="fa fa-save me-1"></i> Save Link</button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    .lc-stats { display:flex; border-bottom:1px solid #f2f2f8; background:#fcfbff; flex-wrap:wrap; }
    .lc-stat { flex:1; min-width:110px; padding:12px 20px; border-right:1px solid #f2f2f8; }
    .lc-stat:last-child { border-right:none; }
    .lc-stat .n { font-size:20px; font-weight:800; }
    .lc-stat .l { font-size:10.5px; font-weight:700; color:#8b8aa6; text-transform:uppercase; letter-spacing:.5px; }

    .lc-table thead th { background:#f7f5ff; color:#5b3fb0; font-size:11px; font-weight:700; text-transform:uppercase; letter-spacing:.5px; padding:12px 14px; border-bottom:1px solid #ece8fb; white-space:nowrap; }
    .lc-table tbody td { padding:14px; border-bottom:1px solid #f3f1fa; }
    .lc-table tbody tr:hover { background:#fbfaff; }
    .lc-table tr.lc-ended td { opacity:.6; }
    .lc-table tr.lc-hidden td { background:#fafafa; }

    .lc-window { display:inline-flex; align-items:center; font-size:12px; font-weight:600; color:#334155; background:#f1f5f9; padding:4px 10px; border-radius:8px; white-space:nowrap; }
    .lc-window i { font-size:10px; color:#94a3b8; }
    .lc-count { display:inline-flex; align-items:center; font-size:12.5px; font-weight:700; color:#4338ca; background:#eef2ff; padding:4px 10px; border-radius:8px; }
    .lc-link { display:inline-flex; align-items:center; gap:6px; font-size:12.5px; font-weight:700; color:#1f2333; background:#f0fdf4; border:1px solid #bbf7d0; padding:4px 10px; border-radius:8px; text-decoration:none; }
    .lc-link:hover { background:#dcfce7; color:#14532d; }
    .lc-addlink { display:inline-flex; align-items:center; gap:6px; font-size:12px; font-weight:700; color:#9a3412; background:#fff7ed; border:1.5px dashed #fdba74; padding:4px 11px; border-radius:8px; }
    .lc-addlink:hover { background:#ffedd5; }

    .lc-badge { display:inline-flex; align-items:center; gap:6px; font-size:11.5px; font-weight:700; padding:5px 11px; border-radius:20px; white-space:nowrap; }
    .lc-up { background:#fef9c3; color:#854d0e; }
    .lc-done { background:#f1f5f9; color:#64748b; }
    .lc-live { background:#fee2e2; color:#b91c1c; }
    .lc-dot { width:8px; height:8px; border-radius:50%; background:#dc2626; animation:lcPulse 1.2s infinite; }
    @keyframes lcPulse { 0%{ box-shadow:0 0 0 0 rgba(220,38,38,.6);} 70%{ box-shadow:0 0 0 7px rgba(220,38,38,0);} 100%{ box-shadow:0 0 0 0 rgba(220,38,38,0);} }

    .lc-form-section { font-size:12px; font-weight:800; color:#6d28d9; text-transform:uppercase; letter-spacing:.5px; border-bottom:1px dashed #e9e3fb; padding-bottom:6px; margin-top:4px; }
</style>

<script>
(function () {
    const token = document.querySelector('meta[name="csrf-token"]')?.content || '{{ csrf_token() }}';
    const storeUrl = @json(route('admin.live-classes.store', $course->id));
    const defaults = @json($lcDefaults);

    const $ = id => document.getElementById(id);

    function showError(boxId, data) {
        const msg = data.errors ? Object.values(data.errors)[0][0] : (data.message || 'Something went wrong.');
        $(boxId).textContent = msg;
        $(boxId).classList.remove('d-none');
    }

    async function send(url, method, body) {
        const res = await fetch(url, {
            method,
            headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': token },
            body: body ? JSON.stringify(body) : undefined,
        });
        let data = {};
        try { data = await res.json(); } catch (e) {}
        return { ok: res.ok && data.success !== false, data };
    }

    function reloadOnTab() {
        location.hash = 'live-class';
        location.reload();
    }

    window.openLiveClassModal = function (lc = null) {
        $('lc_error').classList.add('d-none');
        $('lc_id').value = lc ? lc.id : '';
        $('liveClassModalTitle').innerHTML = '<i class="fa fa-tower-broadcast me-2"></i>' + (lc ? 'Edit Live Class' : 'New Live Class');
        $('lc_title').value = lc ? lc.title : '';
        $('lc_description').value = lc ? (lc.description || '') : '';
        $('lc_status').value = lc ? String(lc.status) : '1';
        $('lc_class_date').value = lc ? lc.class_date : '';
        $('lc_start_time').value = lc ? lc.start_time : '';
        $('lc_end_time').value = lc ? lc.end_time : '';
        $('lc_enroll_start').value = lc ? lc.enroll_start : (defaults.enroll_start || '');
        $('lc_enroll_end').value = lc ? lc.enroll_end : (defaults.enroll_end || '');
        $('lc_meeting_link').value = lc ? (lc.meeting_link || '') : '';
        new bootstrap.Modal($('liveClassModal')).show();
    };

    $('liveClassForm').addEventListener('submit', async function (e) {
        e.preventDefault();
        $('lc_error').classList.add('d-none');

        const id = $('lc_id').value;
        const body = {
            title: $('lc_title').value.trim(),
            description: $('lc_description').value.trim(),
            status: $('lc_status').value === '1',
            class_date: $('lc_class_date').value,
            start_time: $('lc_start_time').value,
            end_time: $('lc_end_time').value,
            enroll_start: $('lc_enroll_start').value,
            enroll_end: $('lc_enroll_end').value,
            meeting_link: $('lc_meeting_link').value.trim(),
        };

        const btn = $('lc_submit');
        btn.disabled = true;
        const { ok, data } = await send(id ? `/admin/live-classes/${id}` : storeUrl, id ? 'PUT' : 'POST', body);
        btn.disabled = false;

        if (ok) reloadOnTab(); else showError('lc_error', data);
    });

    window.openLinkModal = function (id, title, link) {
        $('ll_error').classList.add('d-none');
        $('ll_id').value = id;
        $('ll_title').textContent = title;
        $('ll_link').value = link || '';
        new bootstrap.Modal($('liveLinkModal')).show();
        setTimeout(() => $('ll_link').focus(), 300);
    };

    $('liveLinkForm').addEventListener('submit', async function (e) {
        e.preventDefault();
        const { ok, data } = await send(`/admin/live-classes/${$('ll_id').value}/link`, 'PATCH', { meeting_link: $('ll_link').value.trim() });
        if (ok) reloadOnTab(); else showError('ll_error', data);
    });

    window.deleteLiveClass = async function (id) {
        if (!confirm('এই লাইভ ক্লাসটা মুছে ফেলবেন?')) return;
        const { ok, data } = await send(`/admin/live-classes/${id}`, 'DELETE');
        if (ok) reloadOnTab(); else alert(data.message || 'Could not delete.');
    };
})();
</script>
