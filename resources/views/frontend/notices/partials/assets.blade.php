{{-- Notice board: card styles + slider modal + script. প্রতি পেজে একবার include করুন। --}}
<style>
    .nb-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:24px}
    @media (max-width:991px){.nb-grid{grid-template-columns:repeat(2,minmax(0,1fr))}}
    @media (max-width:575px){.nb-grid{grid-template-columns:1fr}}

    .nb-card{background:#fff;border-radius:18px;overflow:hidden;cursor:pointer;border:1px solid #ede9fe;box-shadow:0 6px 22px rgba(91,33,182,.07);transition:transform .25s,box-shadow .25s;display:flex;flex-direction:column;outline:none}
    .nb-card:hover,.nb-card:focus-visible{transform:translateY(-6px);box-shadow:0 18px 40px rgba(91,33,182,.16)}
    .nb-thumb{position:relative;aspect-ratio:4/3;background:linear-gradient(135deg,#f5f3ff,#ede9fe);overflow:hidden}
    .nb-thumb img,.nb-thumb canvas{position:absolute;inset:0;width:100%;height:100%;object-fit:cover;object-position:top;transition:transform .5s}
    .nb-card:hover .nb-thumb img,.nb-card:hover .nb-thumb canvas{transform:scale(1.06)}
    .nb-thumb canvas{z-index:1;background:#fff}
    .nb-thumb-ph{position:absolute;inset:0;display:flex;align-items:center;justify-content:center;font-size:54px;color:#a78bfa}
    .nb-date{position:absolute;top:14px;left:14px;z-index:2;background:#fff;border-radius:12px;padding:6px 10px;text-align:center;line-height:1;box-shadow:0 6px 16px rgba(0,0,0,.12);min-width:52px}
    .nb-date .d{display:block;font-family:var(--font-heading);font-weight:800;font-size:22px;color:var(--c7-purple)}
    .nb-date .m{display:block;font-size:11px;font-weight:700;text-transform:uppercase;color:var(--c7-gray-text);margin-top:3px;letter-spacing:.5px}
    .nb-new{position:absolute;top:14px;right:14px;z-index:2;background:linear-gradient(135deg,#f97316,#c2410c);color:#fff;font-size:12px;font-weight:700;padding:4px 11px;border-radius:20px;box-shadow:0 4px 12px rgba(194,65,12,.35);animation:nbPulse 2s infinite}
    @keyframes nbPulse{0%,100%{transform:scale(1)}50%{transform:scale(1.08)}}
    .nb-overlay{position:absolute;inset:0;z-index:3;background:linear-gradient(to top,rgba(76,29,149,.75),rgba(76,29,149,0) 60%);display:flex;align-items:flex-end;justify-content:center;padding-bottom:18px;opacity:0;transition:opacity .3s}
    .nb-overlay span{color:#fff;font-weight:600;font-size:14px;background:rgba(255,255,255,.18);backdrop-filter:blur(4px);padding:7px 16px;border-radius:30px;border:1px solid rgba(255,255,255,.35)}
    .nb-card:hover .nb-overlay{opacity:1}
    .nb-body{padding:16px 18px 18px;display:flex;flex-direction:column;gap:10px;flex:1}
    .nb-title{font-family:var(--font-heading);font-size:18px;font-weight:700;color:var(--c7-navy-text,#1e1b4b);margin:0;line-height:1.45;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden}
    .nb-meta{display:flex;justify-content:space-between;align-items:center;font-size:13px;color:var(--c7-gray-text);margin-top:auto;padding-top:10px;border-top:1px dashed #e9e5f8}
    .nb-meta i{color:var(--c7-purple);margin-right:3px}
    .nb-files{display:flex;gap:10px}

    .nb-viewall-row{display:flex;justify-content:flex-end;margin-top:26px}
    .nb-viewall{display:inline-flex;align-items:center;gap:10px;padding:12px 26px;border-radius:40px;background:linear-gradient(135deg,var(--c7-purple),var(--c7-purple-dark));color:#fff !important;font-weight:600;text-decoration:none;box-shadow:0 10px 24px rgba(124,58,237,.3);transition:.25s}
    .nb-viewall:hover{transform:translateY(-2px);box-shadow:0 14px 30px rgba(124,58,237,.4)}
    .nb-viewall i{transition:transform .25s}
    .nb-viewall:hover i{transform:translateX(4px)}

    /* ---------- Modal slider ---------- */
    #noticeModal .modal-content{background:#0f0b1f;border:0;border-radius:18px;overflow:hidden;color:#fff}
    #noticeModal .nm-head{display:flex;align-items:center;gap:14px;padding:14px 18px;background:rgba(255,255,255,.04);border-bottom:1px solid rgba(255,255,255,.08)}
    #noticeModal .nm-ic{width:40px;height:40px;min-width:40px;border-radius:12px;background:linear-gradient(135deg,var(--c7-purple),var(--c7-purple-dark));display:flex;align-items:center;justify-content:center}
    #noticeModal .nm-title{font-family:var(--font-heading);font-weight:700;font-size:18px;margin:0;line-height:1.3;color:#fff}
    #noticeModal .nm-date{font-size:12px;color:#c4b5fd}
    #noticeModal .nm-actions{margin-left:auto;display:flex;gap:8px;align-items:center}
    #noticeModal .nm-btn{width:38px;height:38px;border-radius:10px;border:1px solid rgba(255,255,255,.15);background:rgba(255,255,255,.06);color:#fff;display:inline-flex;align-items:center;justify-content:center;text-decoration:none;transition:.2s}
    #noticeModal .nm-btn:hover{background:var(--c7-purple)}
    #noticeModal .nm-counter{font-size:13px;color:#ddd6fe;background:rgba(255,255,255,.08);padding:6px 12px;border-radius:20px;white-space:nowrap}
    #noticeModal .nm-stage{position:relative;height:calc(100vh - 200px);min-height:320px}
    #noticeModal .swiper{width:100%;height:100%}
    #noticeModal .swiper-slide{display:flex;align-items:center;justify-content:center;padding:14px;overflow:auto}
    #noticeModal .swiper-zoom-container{max-width:100%;max-height:100%}
    #noticeModal .swiper-slide img,#noticeModal .swiper-slide canvas{max-width:100%;max-height:100%;object-fit:contain;border-radius:6px;box-shadow:0 10px 40px rgba(0,0,0,.5);background:#fff}
    #noticeModal .nm-page-tag{position:absolute;bottom:22px;left:50%;transform:translateX(-50%);font-size:12px;background:rgba(0,0,0,.6);padding:4px 12px;border-radius:20px;white-space:nowrap;max-width:90%;overflow:hidden;text-overflow:ellipsis}
    #noticeModal .nm-loading{display:flex;flex-direction:column;align-items:center;gap:10px;color:#c4b5fd;font-size:14px}
    #noticeModal .nm-spin{width:42px;height:42px;border:4px solid rgba(196,181,253,.25);border-top-color:#a78bfa;border-radius:50%;animation:nmSpin .8s linear infinite}
    @keyframes nmSpin{to{transform:rotate(360deg)}}
    #noticeModal .swiper-button-next,#noticeModal .swiper-button-prev{width:46px;height:46px;border-radius:50%;background:rgba(255,255,255,.12);color:#fff;backdrop-filter:blur(4px)}
    #noticeModal .swiper-button-next:after,#noticeModal .swiper-button-prev:after{font-size:18px;font-weight:700}
    #noticeModal .swiper-button-disabled{opacity:.2}
    #noticeModal .nm-thumbs{padding:10px 14px;background:rgba(255,255,255,.03);border-top:1px solid rgba(255,255,255,.08)}
    #noticeModal .nm-thumbs .swiper-slide{width:64px;height:64px;padding:0;border-radius:10px;overflow:hidden;opacity:.45;cursor:pointer;border:2px solid transparent;background:#1e1b33;transition:.2s}
    #noticeModal .nm-thumbs .swiper-slide-thumb-active{opacity:1;border-color:#a78bfa}
    #noticeModal .nm-thumbs img,#noticeModal .nm-thumbs canvas{width:100%;height:100%;object-fit:cover;object-position:top;border-radius:0;box-shadow:none}
    #noticeModal .nm-thumbs .pg{font-size:11px;color:#c4b5fd;display:flex;flex-direction:column;align-items:center;justify-content:center;height:100%}
    @media (max-width:575px){
        #noticeModal .nm-stage{height:calc(100vh - 210px)}
        #noticeModal .nm-title{font-size:15px}
        #noticeModal .swiper-button-next,#noticeModal .swiper-button-prev{display:none}
        #noticeModal .nm-counter{display:none}
    }
</style>

<div class="modal fade" id="noticeModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content">
            <div class="nm-head">
                <div class="nm-ic"><i class="fa-solid fa-bullhorn"></i></div>
                <div class="min-w-0">
                    <h5 class="nm-title" id="nmTitle"></h5>
                    <div class="nm-date"><i class="fa-regular fa-calendar me-1"></i><span id="nmDate"></span></div>
                </div>
                <div class="nm-actions">
                    <span class="nm-counter" id="nmCounter"></span>
                    <a class="nm-btn" id="nmDownload" href="#" target="_blank" download title="ডাউনলোড"><i class="fa-solid fa-download"></i></a>
                    <button type="button" class="nm-btn" data-bs-dismiss="modal" title="বন্ধ করুন"><i class="fa-solid fa-xmark"></i></button>
                </div>
            </div>
            <div class="nm-stage">
                <div class="swiper" id="nmMain">
                    <div class="swiper-wrapper"></div>
                    <div class="swiper-button-prev"></div>
                    <div class="swiper-button-next"></div>
                </div>
            </div>
            <div class="nm-thumbs">
                <div class="swiper" id="nmThumbs"><div class="swiper-wrapper"></div></div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.min.js"></script>
<script>
// bootstrap ও Swiper layout এর শেষে লোড হয় — তাই DOMContentLoaded এ init
document.addEventListener('DOMContentLoaded', function () {
    if (window.__noticeBoardInit) return;
    window.__noticeBoardInit = true;

    const PDFJS = window.pdfjsLib;
    if (PDFJS) PDFJS.GlobalWorkerOptions.workerSrc = 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.worker.min.js';

    const pdfCache = {};
    const loadPdf = url => pdfCache[url] || (pdfCache[url] = PDFJS.getDocument(url).promise);

    // একটা PDF পাতা canvas এ আঁকা — width অনুযায়ী scale
    async function renderPage(url, pageNo, canvas, targetWidth) {
        const pdf  = await loadPdf(url);
        const page = await pdf.getPage(pageNo);
        const base = page.getViewport({ scale: 1 });
        const dpr  = Math.min(window.devicePixelRatio || 1, 2);
        const scale = (targetWidth / base.width) * dpr;
        const vp   = page.getViewport({ scale });
        canvas.width = vp.width;
        canvas.height = vp.height;
        await page.render({ canvasContext: canvas.getContext('2d'), viewport: vp }).promise;
    }

    // কার্ডের PDF thumbnail (প্রথম পাতা) — দেখা গেলে তখন render
    const thumbObserver = 'IntersectionObserver' in window ? new IntersectionObserver(entries => {
        entries.forEach(en => {
            if (!en.isIntersecting) return;
            thumbObserver.unobserve(en.target);
            const c = en.target;
            if (!PDFJS) return;
            renderPage(c.dataset.pdf, 1, c, c.parentElement.clientWidth || 400)
                .then(() => c.nextElementSibling && c.nextElementSibling.remove())
                .catch(() => c.remove());
        });
    }, { rootMargin: '200px' }) : null;
    document.querySelectorAll('.nb-pdf-thumb').forEach(c => thumbObserver ? thumbObserver.observe(c) : c.remove());

    // ------------- Modal slider -------------
    const modalEl  = document.getElementById('noticeModal');
    const modal    = new bootstrap.Modal(modalEl);
    const mainWrap = modalEl.querySelector('#nmMain .swiper-wrapper');
    const thWrap   = modalEl.querySelector('#nmThumbs .swiper-wrapper');
    const counter  = document.getElementById('nmCounter');
    const dlBtn    = document.getElementById('nmDownload');
    let mainSwiper = null, thumbSwiper = null, slides = [], token = 0;

    const esc = s => String(s ?? '').replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));

    function destroy() {
        mainSwiper && mainSwiper.destroy(true, true);
        thumbSwiper && thumbSwiper.destroy(true, true);
        mainSwiper = thumbSwiper = null;
        mainWrap.innerHTML = '';
        thWrap.innerHTML = '';
    }

    // ফাইল লিস্ট → slide লিস্ট (PDF হলে প্রতি পাতা আলাদা slide)
    async function buildSlides(files) {
        const out = [];
        for (const f of files) {
            if (f.type === 'pdf' && PDFJS) {
                try {
                    const pdf = await loadPdf(f.url);
                    for (let p = 1; p <= pdf.numPages; p++) out.push({ kind: 'pdf', url: f.url, page: p, pages: pdf.numPages, name: f.name });
                } catch (e) {
                    out.push({ kind: 'error', url: f.url, name: f.name });
                }
            } else if (f.type === 'image') {
                out.push({ kind: 'image', url: f.url, name: f.name });
            } else {
                out.push({ kind: 'error', url: f.url, name: f.name });
            }
        }
        return out;
    }

    function slideLabel(s) {
        return s.kind === 'pdf' ? `${s.name} — পৃষ্ঠা ${s.page}/${s.pages}` : (s.name || '');
    }

    function renderSlideAt(i) {
        const s = slides[i];
        if (!s || s.kind !== 'pdf' || s.done) return;
        s.done = true;
        const slideEl = mainWrap.children[i];
        const canvas = slideEl.querySelector('canvas');
        const stage = modalEl.querySelector('.nm-stage');
        const w = Math.min(stage.clientWidth - 40, 1100);
        renderPage(s.url, s.page, canvas, w)
            .then(() => slideEl.querySelector('.nm-loading')?.remove())
            .catch(() => { slideEl.querySelector('.nm-loading').innerHTML = '<i class="fa-solid fa-triangle-exclamation fa-2x"></i>পৃষ্ঠা লোড করা যায়নি'; });

        // thumbnail ও আঁকা
        const tc = thWrap.children[i]?.querySelector('canvas');
        if (tc && !tc.dataset.done) { tc.dataset.done = 1; renderPage(s.url, s.page, tc, 80).then(() => tc.nextElementSibling?.remove()).catch(() => {}); }
    }

    function update() {
        if (!mainSwiper) return;
        const i = mainSwiper.activeIndex;
        counter.textContent = `${i + 1} / ${slides.length}`;
        dlBtn.href = slides[i]?.url || '#';
        [i, i + 1, i - 1].forEach(renderSlideAt);
    }

    async function open(data) {
        const my = ++token;
        destroy();
        document.getElementById('nmTitle').textContent = data.title || '';
        document.getElementById('nmDate').textContent = data.date || '';
        counter.textContent = '';
        mainWrap.innerHTML = '<div class="swiper-slide"><div class="nm-loading"><div class="nm-spin"></div>লোড হচ্ছে...</div></div>';
        modal.show();

        const built = await buildSlides(data.files || []);
        if (my !== token) return; // এর মধ্যে অন্য নোটিশ খোলা হয়েছে
        slides = built;

        if (!slides.length) {
            mainWrap.innerHTML = '<div class="swiper-slide"><div class="nm-loading"><i class="fa-regular fa-folder-open fa-2x"></i>কোনো ফাইল নেই</div></div>';
            return;
        }

        mainWrap.innerHTML = slides.map(s => {
            let inner;
            if (s.kind === 'image') inner = `<div class="swiper-zoom-container"><img src="${esc(s.url)}" alt="${esc(s.name)}"></div>`;
            else if (s.kind === 'pdf') inner = `<div class="swiper-zoom-container"><canvas></canvas></div><div class="nm-loading" style="position:absolute"><div class="nm-spin"></div>পৃষ্ঠা ${s.page} লোড হচ্ছে...</div>`;
            else inner = `<div class="nm-loading"><i class="fa-solid fa-file-circle-exclamation fa-2x"></i>ফাইলটি এখানে দেখানো যাচ্ছে না<a class="btn btn-sm btn-light mt-2" href="${esc(s.url)}" target="_blank">ফাইল খুলুন</a></div>`;
            return `<div class="swiper-slide">${inner}<span class="nm-page-tag">${esc(slideLabel(s))}</span></div>`;
        }).join('');

        thWrap.innerHTML = slides.map(s => {
            if (s.kind === 'image') return `<div class="swiper-slide"><img src="${esc(s.url)}" alt=""></div>`;
            if (s.kind === 'pdf') return `<div class="swiper-slide"><canvas></canvas><div class="pg" style="position:absolute;inset:0"><i class="fa-regular fa-file-pdf"></i>${s.page}</div></div>`;
            return `<div class="swiper-slide"><div class="pg"><i class="fa-solid fa-file"></i></div></div>`;
        }).join('');
        modalEl.querySelector('.nm-thumbs').style.display = slides.length > 1 ? '' : 'none';

        thumbSwiper = new Swiper('#nmThumbs', { slidesPerView: 'auto', spaceBetween: 8, freeMode: true, watchSlidesProgress: true });
        mainSwiper = new Swiper('#nmMain', {
            spaceBetween: 20,
            observer: true,
            observeParents: true,
            keyboard: { enabled: true },
            zoom: { maxRatio: 3 },
            navigation: { nextEl: '#nmMain .swiper-button-next', prevEl: '#nmMain .swiper-button-prev' },
            thumbs: { swiper: thumbSwiper },
            on: { slideChange: update },
        });
        update();
    }

    function openFromCard(card) {
        try { open(JSON.parse(card.dataset.notice)); } catch (e) { console.error(e); }
    }

    document.addEventListener('click', e => {
        const card = e.target.closest('.nb-card[data-notice]');
        if (card) openFromCard(card);
    });
    document.addEventListener('keydown', e => {
        if ((e.key === 'Enter' || e.key === ' ') && e.target.matches && e.target.matches('.nb-card[data-notice]')) {
            e.preventDefault();
            openFromCard(e.target);
        }
    });
    modalEl.addEventListener('hidden.bs.modal', () => { token++; destroy(); slides = []; });
});
</script>
