<!-- ============ Sending progress ============ -->
<div class="modal fade" id="ceProgressModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius:16px; overflow:hidden;">
            <div class="modal-body p-4 text-center">
                <div id="ceProgIcon" class="mb-2" style="font-size:38px; color:#7c3aed;"><i class="fa fa-paper-plane fa-beat-fade"></i></div>
                <h5 class="fw-bold mb-1" id="ceProgTitle">ইমেইল পাঠানো হচ্ছে...</h5>
                <p class="text-muted small mb-3" id="ceProgSub">পাঠানো শেষ না হওয়া পর্যন্ত পেজটা বন্ধ করবেন না।</p>

                <div class="ce-progress mb-2"><div id="ceProgBar"></div></div>
                <div class="d-flex justify-content-between small fw-semibold mb-3">
                    <span><span id="ceProgPct">0</span>%</span>
                    <span>
                        <span class="text-success"><i class="fa fa-check"></i> <span id="ceProgSent">0</span></span>
                        <span class="text-danger ms-2"><i class="fa fa-xmark"></i> <span id="ceProgFailed">0</span></span>
                        <span class="text-muted ms-2">/ <span id="ceProgTotal">0</span></span>
                    </span>
                </div>
                <div id="ceProgError" class="alert alert-warning small text-start d-none mb-3" style="word-break:break-word;"></div>

                <div class="d-flex gap-2 justify-content-center">
                    <button type="button" class="ce-btn ce-btn-light d-none" id="ceProgPause" onclick="ceStop = true">
                        <i class="fa fa-pause"></i> Pause
                    </button>
                    <button type="button" class="ce-btn ce-btn-light d-none" id="ceProgClose" onclick="location.reload()">
                        <i class="fa fa-xmark"></i> Close
                    </button>
                    <a href="#" class="ce-btn ce-btn-primary d-none" id="ceProgView"><i class="fa fa-list-check"></i> View Details</a>
                </div>
            </div>
        </div>
    </div>
</div>
