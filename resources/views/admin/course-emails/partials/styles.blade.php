<style>
    .ce-wrap { background:#f4f2ff; min-height:100vh; padding:24px 16px; }
    .ce-hero { background:linear-gradient(120deg,#1e3a8a 0%,#2563eb 55%,#7c3aed 100%); border-radius:18px; padding:20px 24px; margin-bottom:18px;
               display:flex; justify-content:space-between; align-items:center; gap:12px; flex-wrap:wrap; box-shadow:0 10px 25px rgba(37,99,235,.18); }
    .ce-hero-icon { width:44px; height:44px; border-radius:12px; background:rgba(255,255,255,.16); color:#fff; display:flex; align-items:center; justify-content:center; font-size:18px; }
    .ce-hero-sub { color:rgba(255,255,255,.8); font-size:12.5px; margin-top:2px; }
    .ce-hero a.ce-back { color:#fff; background:rgba(255,255,255,.15); padding:8px 14px; border-radius:10px; font-size:12.5px; font-weight:600; text-decoration:none; }

    .ce-card { background:#fff; border:1px solid #e4e1f5; border-radius:16px; box-shadow:0 4px 24px rgba(37,99,235,.06); overflow:hidden; }
    .ce-card-h { padding:14px 18px; border-bottom:1px solid #efecfa; font-weight:700; font-size:14px; color:#1f2333; display:flex; align-items:center; gap:8px; background:linear-gradient(90deg,#fbfaff,#fff); }
    .ce-card-h i { color:#7c3aed; }

    .ce-row { display:flex; gap:14px; padding:14px 18px; border-bottom:1px solid #f3f1fa; align-items:center; }
    .ce-row-top { align-items:flex-start; }
    .ce-label { width:80px; flex-shrink:0; font-size:12px; font-weight:800; color:#8b8aa6; text-transform:uppercase; letter-spacing:.5px; }
    .ce-row-top .ce-label { padding-top:8px; }
    .ce-field { flex:1; min-width:0; }
    .ce-sub { font-size:11px; font-weight:700; color:#8b8aa6; margin-bottom:4px; display:block; }
    .ce-input { width:100%; border:1.5px solid #e4e1f5; border-radius:10px; padding:9px 12px; font-size:14px; background:#fff; }
    .ce-input:focus { outline:none; border-color:#7c3aed; box-shadow:0 0 0 3px rgba(124,58,237,.12); }
    .ce-input-sm { padding:7px 10px; font-size:13px; }

    .ce-recipient-bar { margin-top:10px; font-size:13px; color:#64748b; display:flex; align-items:center; flex-wrap:wrap; gap:4px; }
    .ce-chip { display:inline-flex; align-items:center; gap:6px; background:#ede9fe; color:#5b21b6; font-weight:700; font-size:12.5px; padding:5px 12px; border-radius:99px; }
    .ce-recipient-panel { margin-top:10px; border:1px solid #e4e1f5; border-radius:12px; background:#fcfbff; }
    .ce-recipient-list { max-height:280px; overflow-y:auto; }
    .ce-recipient { display:flex; align-items:center; gap:10px; padding:8px 12px; border-bottom:1px solid #f1eefa; margin:0; cursor:pointer; font-size:13px; }
    .ce-recipient:last-child { border-bottom:none; }
    .ce-recipient:hover { background:#f5f2ff; }
    .ce-recipient.is-off { opacity:.55; cursor:not-allowed; }
    .ce-avatar { width:30px; height:30px; border-radius:50%; background:linear-gradient(135deg,#6366f1,#8b5cf6); color:#fff; font-weight:700; font-size:12px; display:flex; align-items:center; justify-content:center; flex-shrink:0; }
    .min-w-0 { min-width:0; }

    .ce-vars { display:flex; align-items:center; flex-wrap:wrap; gap:6px; }
    .ce-var { border:1px dashed #c4b5fd; background:#faf7ff; color:#6d28d9; font-size:11.5px; font-weight:700; border-radius:8px; padding:3px 9px; }
    .ce-var:hover { background:#ede9fe; }

    .ce-actions { display:flex; justify-content:space-between; align-items:center; gap:10px; flex-wrap:wrap; padding:14px 18px; background:#faf8ff; }
    .ce-btn { display:inline-flex; align-items:center; gap:7px; border:none; border-radius:10px; padding:10px 18px; font-size:13.5px; font-weight:700; text-decoration:none; transition:.15s; }
    .ce-btn:disabled { opacity:.5; cursor:not-allowed; }
    .ce-btn-sm { padding:6px 12px; font-size:12px; }
    .ce-btn-primary { background:linear-gradient(135deg,#2563eb,#7c3aed); color:#fff; box-shadow:0 4px 12px rgba(124,58,237,.25); }
    .ce-btn-primary:hover:not(:disabled) { transform:translateY(-1px); color:#fff; }
    .ce-btn-light { background:#f1eefc; color:#5b21b6; }
    .ce-btn-light:hover { background:#e4dcfb; color:#5b21b6; }
    .ce-btn-danger { background:#fef2f2; color:#dc2626; }

    .ce-step { display:flex; gap:10px; margin-bottom:10px; }
    .ce-step span { width:22px; height:22px; border-radius:50%; background:#ede9fe; color:#6d28d9; font-weight:800; font-size:11px; display:flex; align-items:center; justify-content:center; flex-shrink:0; margin-top:3px; }

    .ce-table thead th { background:#f7f5ff; color:#5b3fb0; font-size:11px; font-weight:700; text-transform:uppercase; letter-spacing:.5px; padding:12px 14px; border-bottom:1px solid #ece8fb; white-space:nowrap; }
    .ce-table tbody td { padding:12px 14px; border-bottom:1px solid #f3f1fa; }
    .ce-range { display:inline-flex; align-items:center; font-size:12px; font-weight:600; color:#334155; background:#f1f5f9; padding:4px 10px; border-radius:8px; white-space:nowrap; }
    .ce-range i { font-size:10px; color:#94a3b8; }
    .ce-mini-progress { height:6px; background:#ede9fe; border-radius:99px; overflow:hidden; }
    .ce-mini-progress > div { height:100%; background:linear-gradient(90deg,#22c55e,#16a34a); }
    .ce-badge { display:inline-flex; align-items:center; gap:5px; font-size:11.5px; font-weight:700; padding:4px 10px; border-radius:99px; white-space:nowrap; }
    .ce-badge-ok { background:#dcfce7; color:#15803d; }
    .ce-badge-warn { background:#ffedd5; color:#9a3412; }
    .ce-badge-pending { background:#fef9c3; color:#854d0e; }
    .ce-badge-fail { background:#fee2e2; color:#b91c1c; }
    .ce-badge-off { background:#f1f5f9; color:#64748b; font-size:10.5px; padding:2px 8px; }

    .ce-progress { height:12px; background:#ede9fe; border-radius:99px; overflow:hidden; }
    .ce-progress > div { height:100%; width:0; background:linear-gradient(90deg,#2563eb,#7c3aed); transition:width .3s; }

    .note-editor.note-frame { border:1.5px solid #e4e1f5 !important; border-radius:10px; }
    @media (max-width:768px) { .ce-row { flex-direction:column; align-items:stretch; gap:6px; } .ce-label { width:auto; } }
</style>
