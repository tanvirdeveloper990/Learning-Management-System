{{-- লাইভ ক্লাস কার্ডের স্টাইল + সময় অনুযায়ী Join বাটন/স্ট্যাটাস আপডেট (পেজ রিলোড ছাড়াই) --}}
<style>
    .lc-item { display:flex; gap:14px; padding:14px; border:1px solid #eef0f7; border-radius:14px; background:#fff; transition:.15s; }
    .lc-item + .lc-item { margin-top:10px; }
    .lc-item:hover { border-color:#c7d2fe; }
    .lc-item.lc-live { border-color:#fca5a5; background:linear-gradient(135deg,#fff,#fff5f5); box-shadow:0 4px 16px rgba(220,38,38,.08); }
    .lc-item.lc-ended { opacity:.65; }
    .lc-date { width:56px; flex-shrink:0; text-align:center; border-radius:12px; overflow:hidden; border:1px solid #e0e7ff; background:#fff; align-self:flex-start; }
    .lc-date .m { background:linear-gradient(135deg,#6366f1,#8b5cf6); color:#fff; font-size:10.5px; font-weight:800; text-transform:uppercase; padding:3px 0; }
    .lc-live .lc-date .m { background:linear-gradient(135deg,#ef4444,#dc2626); }
    .lc-date .d { font-size:20px; font-weight:900; color:#1e1b4b; line-height:1.2; padding-top:3px; }
    .lc-date .w { font-size:10px; color:#94a3b8; font-weight:700; padding-bottom:4px; }
    .lc-body { flex:1; min-width:0; }
    .lc-course { font-size:11px; font-weight:700; color:#6366f1; margin-bottom:2px; overflow:hidden; text-overflow:ellipsis; white-space:nowrap; }
    .lc-title { font-size:14px; font-weight:700; color:#1f2333; }
    .lc-meta { font-size:12px; color:#64748b; margin-top:3px; display:flex; flex-wrap:wrap; gap:4px; }
    .lc-desc { font-size:12px; color:#64748b; margin-top:6px; white-space:pre-line; }
    .lc-actions { display:flex; align-items:center; flex-wrap:wrap; gap:8px; margin-top:10px; }
    .lc-pill { display:inline-flex; align-items:center; gap:6px; font-size:11.5px; font-weight:700; padding:4px 10px; border-radius:99px; }
    .lc-pill-up { background:#fef9c3; color:#854d0e; }
    .lc-pill-live { background:#fee2e2; color:#b91c1c; }
    .lc-pill-done { background:#f1f5f9; color:#64748b; }
    .lc-dot { width:8px; height:8px; border-radius:50%; background:#dc2626; animation:lcPulse 1.2s infinite; }
    @keyframes lcPulse { 0%{ box-shadow:0 0 0 0 rgba(220,38,38,.6);} 70%{ box-shadow:0 0 0 7px rgba(220,38,38,0);} 100%{ box-shadow:0 0 0 0 rgba(220,38,38,0);} }
    .lc-join { display:inline-flex; align-items:center; gap:6px; font-size:12.5px; font-weight:800; color:#fff; padding:7px 14px; border-radius:10px;
               background:linear-gradient(135deg,#16a34a,#15803d); box-shadow:0 4px 12px rgba(22,163,74,.25); transition:.15s; }
    .lc-join:hover { transform:translateY(-1px); color:#fff; }
    .lc-join.is-hidden { display:none; }
    .lc-note { font-size:11.5px; color:#94a3b8; }
</style>
<script>
    (function () {
        const fmt = (ms) => {
            const m = Math.round(ms / 60000);
            if (m < 60) return `${m} মিনিট পরে`;
            const h = Math.floor(m / 60);
            if (h < 24) return `${h} ঘণ্টা ${m % 60 ? (m % 60) + ' মিনিট ' : ''}পরে`;
            return `${Math.floor(h / 24)} দিন পরে`;
        };

        function tick() {
            const now = Date.now();
            document.querySelectorAll('.lc-item[data-start]').forEach(el => {
                const start = +el.dataset.start, end = +el.dataset.end;
                const state = el.querySelector('[data-role=state]');
                const join = el.querySelector('[data-role=join]');

                el.classList.remove('lc-upcoming', 'lc-live', 'lc-ended');
                if (now > end) {
                    el.classList.add('lc-ended');
                    state.innerHTML = '<span class="lc-pill lc-pill-done"><i class="fas fa-check"></i> শেষ হয়েছে</span>';
                } else if (now >= start) {
                    el.classList.add('lc-live');
                    state.innerHTML = '<span class="lc-pill lc-pill-live"><span class="lc-dot"></span> এখন লাইভ চলছে</span>';
                } else {
                    el.classList.add('lc-upcoming');
                    state.innerHTML = `<span class="lc-pill lc-pill-up"><i class="fas fa-hourglass-start"></i> ${fmt(start - now)}</span>`;
                }

                // লিংক থাকলে ক্লাস শেষ হওয়া পর্যন্ত Join বাটন দেখাবে
                if (join) join.classList.toggle('is-hidden', now > end);
            });
        }

        tick();
        setInterval(tick, 30000);
    })();
</script>
