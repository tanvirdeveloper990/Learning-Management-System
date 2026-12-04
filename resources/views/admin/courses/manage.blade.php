@extends('admin.layouts.app')

@section('title', 'Manage Course - ' . $course->name)

@section('content')

<div class="container-fluid manage-page">

    <!-- Page Header -->
    <div class="page-hero mb-4">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div class="d-flex align-items-center gap-3">
                <div class="page-hero-icon"><i class="fa fa-diagram-project"></i></div>
                <div>
                    <h4 class="mb-0 fw-bold text-white">Manage: {{ $course->name }}</h4>
                    <small class="text-white-50">Build lessons, modules & quizzes for this course</small>
                </div>
            </div>
            <a href="{{ route('admin.courses.index') }}" class="btn btn-light btn-sm rounded-pill px-3 fw-semibold">
                <i class="fa fa-angle-left me-1"></i> Back to Courses
            </a>
        </div>
    </div>

    <!-- ===== Tabs: Course Content / Live Class ===== -->
    <ul class="nav nav-pills gap-2 mb-4" id="manageTabs" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" data-bs-toggle="pill" data-bs-target="#tab-content" type="button" role="tab" data-hash="content">
                <i class="fa fa-layer-group me-1"></i> Course Content
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" data-bs-toggle="pill" data-bs-target="#tab-live-class" type="button" role="tab" data-hash="live-class">
                <i class="fa fa-tower-broadcast me-1"></i> Live Class
                <span class="badge rounded-pill ms-1" style="background:rgba(0,0,0,.12); color:inherit;">{{ $liveClasses->count() }}</span>
            </button>
        </li>
    </ul>

    <div class="tab-content">
    <div class="tab-pane fade show active" id="tab-content" role="tabpanel">

    <!-- ===== Add New Lesson / Quiz (side by side) ===== -->
    <div class="row g-3 mb-4">
        <div class="col-lg-6">
            <div class="section-card h-100">
                <div class="section-head">
                    <span class="section-badge badge-indigo"><i class="fa fa-book"></i></span>
                    <div>
                        <h6 class="mb-0 fw-bold">Add New Lessons</h6>
                        <small class="text-muted">Adds to the end of Course Content — reorder below</small>
                    </div>
                </div>
                <div class="section-body">
                    <div id="newLessonRows"></div>
                    <div class="d-flex gap-2 mt-2">
                        <button type="button" class="btn btn-outline-purple btn-sm rounded-pill px-3" onclick="addLessonRow()">
                            <i class="fa fa-plus me-1"></i> Add Another Lesson
                        </button>
                        <button type="button" class="btn btn-gradient-submit btn-sm rounded-pill px-3" onclick="saveAllLessons()">
                            <i class="fa fa-save me-1"></i> Save Lessons
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="section-card h-100">
                <div class="section-head">
                    <span class="section-badge badge-orange"><i class="fa fa-circle-question"></i></span>
                    <div>
                        <h6 class="mb-0 fw-bold">Add New Quizzes</h6>
                        <small class="text-muted">Adds to the end of Course Content — reorder below</small>
                    </div>
                </div>
                <div class="section-body">
                    <div id="newQuizRows"></div>
                    <div class="d-flex gap-2 mt-2">
                        <button type="button" class="btn btn-outline-purple btn-sm rounded-pill px-3" onclick="addQuizRow()">
                            <i class="fa fa-plus me-1"></i> Add Another Quiz
                        </button>
                        <button type="button" class="btn btn-gradient-submit btn-sm rounded-pill px-3" onclick="saveAllQuizzes()">
                            <i class="fa fa-save me-1"></i> Save Quizzes
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ===== Unified Course Content (Lessons + Quizzes, drag to arrange) ===== -->
    <div class="d-flex justify-content-between align-items-center mb-2">
        <h6 class="mb-0 fw-bold">
            Course Content
            <small class="text-muted fw-normal">
                (drag <i class="fa fa-grip-vertical"></i> any lesson or quiz to place it exactly where you want)
            </small>
        </h6>
    </div>

    @php
        // Lessons আর Quizzes দুইটাকে একসাথে merge করে serial অনুযায়ী sort করা হচ্ছে
        // যাতে দুইটা একই timeline-এ mix হয়ে দেখা যায়
        $courseContent = $course->lessons->concat($course->quizzes)->sortBy('serial')->values();
    @endphp

    <div id="contentList" data-course-id="{{ $course->id }}">
        @forelse ($courseContent as $item)
            @if ($item instanceof \App\Models\Lesson)
                @include('admin.courses.partials.lesson-item', ['lesson' => $item])
            @else
                @include('admin.courses.partials.quiz-item', ['quiz' => $item])
            @endif
        @empty
            <div class="empty-state">
                <i class="fa fa-layer-group fa-2x text-secondary mb-2"></i>
                <p class="text-muted mb-0">No lessons or quizzes added yet. Add some above to get started.</p>
            </div>
        @endforelse
    </div>

    </div>{{-- /#tab-content --}}

    <div class="tab-pane fade" id="tab-live-class" role="tabpanel">
        @include('admin.courses.partials.live-classes')
    </div>
    </div>{{-- /.tab-content --}}

<!-- ============ Module Edit Modal (single module edit) ============ -->
<div class="modal fade" id="moduleEditModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form id="moduleEditForm">
                <div class="modal-header bg-gradient-purple text-white">
                    <h5 class="modal-title">Edit Module</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" id="edit_module_id">

                    <div class="mb-3">
                        <label class="form-label">Module Name <span class="text-danger">*</span></label>
                        <input type="text" id="edit_module_name" class="form-control custom-field" required>
                    </div>

                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label">Type <span class="text-danger">*</span></label>
                            <select id="edit_module_type" class="form-select custom-field" onchange="toggleEditVideoField()">
                                <option value="video">Video</option>
                                <option value="audio">Audio</option>
                                <option value="file">File</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Duration</label>
                            <input type="text" id="edit_module_duration" class="form-control custom-field" placeholder="e.g. 12:30">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Access <span class="text-danger">*</span></label>
                            <select id="edit_module_access" class="form-select custom-field">
                                <option value="free">Free</option>
                                <option value="paid">Paid</option>
                            </select>
                        </div>

                        <div class="col-md-12" id="edit_video_link_wrapper">
                            <label class="form-label" id="edit_media_label">YouTube Video Link</label>
                            <div id="edit_media_field_container">
                                <input type="url" id="edit_module_video_link" class="form-control custom-field" placeholder="https://youtube.com/watch?v=...">
                            </div>
                        </div>

                        <div class="col-md-12">
                            <label class="form-label">Add More Files <small class="text-muted fw-normal">(optional)</small></label>
                            <div class="file-upload-zone" id="edit_module_file_zone">
                                <div class="file-rows-wrapper"></div>
                                <button type="button" class="btn-add-file" onclick="addFileInputRow(this)">
                                    <i class="fa fa-plus"></i> Add File
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary rounded-pill" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-gradient-submit rounded-pill">
                        <i class="fa fa-save me-1"></i> Update Module
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ============ Question Edit Modal (single question edit) ============ -->
<div class="modal fade" id="questionEditModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form id="questionEditForm">
                <div class="modal-header bg-gradient-purple text-white">
                    <h5 class="modal-title">Edit Question</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" id="edit_question_id">

                    <div class="mb-3">
                        <label class="form-label" id="edit_question_text_label">Question <span class="text-danger">*</span></label>
                        <textarea id="edit_question_text" class="form-control custom-field" rows="2"></textarea>
                    </div>

                    <div class="mb-3" style="max-width:320px;">
                        <label class="form-label">Answer Type</label>
                        <select id="edit_question_type" class="form-select custom-field" onchange="toggleEditQuestionType()">
                            <option value="mcq">Multiple Choice (MCQ)</option>
                            <option value="text">Written Answer</option>
                            <option value="file">File Based (Upload Answer)</option>
                        </select>
                    </div>

                    <div id="edit_question_answer_area"></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary rounded-pill" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-gradient-submit rounded-pill">
                        <i class="fa fa-save me-1"></i> Update Question
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@section('style')
<style>
    .manage-page { padding-bottom: 20px; }

    .page-hero {
        background: linear-gradient(120deg, #7b3fe4 0%, #a855f7 55%, #ec4899 100%);
        border-radius: 18px; padding: 22px 26px;
        box-shadow: 0 10px 25px rgba(123,63,228,0.25);
    }
    .page-hero-icon {
        width: 48px; height: 48px; border-radius: 14px;
        background: rgba(255,255,255,0.18);
        display: flex; align-items: center; justify-content: center;
        color: #fff; font-size: 20px;
    }

    .nav-pills .nav-link {
        border-radius: 999px; font-weight: 600; font-size: 14px;
        color: #6b7280; background: #fff; border: 1px solid #e5e7eb; padding: 8px 18px;
    }
    .nav-pills .nav-link.active {
        background: linear-gradient(135deg, #7b3fe4, #ec4899); color: #fff; border-color: transparent;
    }

    .section-card {
        background: #fff; border-radius: 16px;
        box-shadow: 0 4px 18px rgba(17,24,39,0.06);
        border: 1px solid #f0f0f5; overflow: hidden;
    }
    .section-head {
        display: flex; align-items: center; gap: 14px;
        padding: 16px 20px; border-bottom: 1px solid #f2f2f8;
        background: linear-gradient(90deg, #fbfaff, #ffffff);
    }
    .section-body { padding: 20px; }
    .section-badge {
        width: 38px; height: 38px; border-radius: 11px;
        display: flex; align-items: center; justify-content: center;
        color: #fff; font-size: 15px; flex-shrink: 0;
        box-shadow: 0 6px 14px rgba(0,0,0,0.12);
    }
    .badge-indigo { background: linear-gradient(135deg, #6366f1, #4338ca); }
    .badge-teal   { background: linear-gradient(135deg, #2dd4bf, #0f766e); }
    .badge-orange { background: linear-gradient(135deg, #fb923c, #ea580c); }

    .form-label { font-weight: 600; font-size: 13px; color: #374151; margin-bottom: 5px; }
    .custom-field {
        border: 1.5px solid #e5e7eb; border-radius: 9px; padding: 8px 12px;
        font-size: 14px; background: #fafafc; transition: all .15s ease-in-out;
    }
    .custom-field:focus {
        border-color: #a855f7; box-shadow: 0 0 0 3px rgba(168,85,247,0.15); background: #fff;
    }

    .btn-gradient-submit {
        background: linear-gradient(135deg, #7b3fe4, #ec4899);
        color: #fff; border: none; font-weight: 600;
        box-shadow: 0 4px 12px rgba(123,63,228,0.25);
    }
    .btn-gradient-submit:hover { color: #fff; transform: translateY(-1px); }
    .btn-outline-purple {
        border: 1.5px solid #a855f7; color: #7b3fe4; font-weight: 600; background: #fff;
    }
    .btn-outline-purple:hover { background: #f5f0ff; color: #7b3fe4; }

    /* Dynamic add-more row */
    .dynamic-row {
        display: flex; align-items: center; gap: 10px;
        background: #fafafc; border: 1.5px dashed #e5e7eb; border-radius: 12px;
        padding: 12px; margin-bottom: 10px;
    }
    .dynamic-row .remove-row-btn {
        width: 32px; height: 32px; border-radius: 8px; border: none;
        background: #fdeeee; color: #dc3545; flex-shrink: 0;
        display: flex; align-items: center; justify-content: center;
    }
    .dynamic-row .remove-row-btn:hover { background: #dc3545; color: #fff; }

    .module-dynamic-row {
        background: #fafafc; border: 1.5px dashed #e5e7eb; border-radius: 12px;
        padding: 14px; margin-bottom: 12px; position: relative;
    }

    /* Lesson card */
    .lesson-card {
        background: #fff; border: 1px solid #f0f0f5; border-radius: 14px;
        box-shadow: 0 3px 12px rgba(17,24,39,0.05); margin-bottom: 12px; overflow: hidden;
    }
    .lesson-card-header {
        display: flex; align-items: center; justify-content: space-between;
        padding: 14px 18px; background: linear-gradient(90deg, #fbfaff, #fff);
        cursor: pointer;
    }
    .lesson-card-body { padding: 0 18px 18px; border-top: 1px solid #f2f2f8; }
    .drag-handle { cursor: grab; color: #b0b0c0; }
    .drag-handle:active { cursor: grabbing; }

    .lesson-name-input {
        border: none; background: transparent; font-weight: 700; font-size: 15px;
        color: #111827; padding: 2px 4px; border-radius: 6px; width: 220px;
    }
    .lesson-name-input:focus { outline: none; background: #f5f0ff; }

    .icon-btn {
        width: 32px; height: 32px; border-radius: 8px; border: none;
        display: inline-flex; align-items: center; justify-content: center; font-size: 13px;
    }
    .icon-btn-edit   { background: #fef4e6; color: #d98c1f; }
    .icon-btn-edit:hover { background: #d98c1f; color: #fff; }
    .icon-btn-delete { background: #fdeeee; color: #dc3545; }
    .icon-btn-delete:hover { background: #dc3545; color: #fff; }
    .icon-btn-collapse { background: #eef1ff; color: #4338ca; }
    .icon-btn-collapse:hover { background: #4338ca; color: #fff; }

    /* Module row */
    .module-row {
        display: flex; align-items: center; justify-content: space-between;
        padding: 10px 14px; border: 1px solid #f0f0f5; border-radius: 10px;
        margin-top: 8px; background: #fcfcfe;
    }
    .module-type-icon {
        width: 34px; height: 34px; border-radius: 9px;
        display: flex; align-items: center; justify-content: center; color: #fff; font-size: 14px;
        flex-shrink: 0;
    }
    .type-video { background: linear-gradient(135deg, #6366f1, #4338ca); }
    .type-audio { background: linear-gradient(135deg, #ec4899, #be185d); }
    .type-file  { background: linear-gradient(135deg, #fb923c, #ea580c); }

    .access-badge { padding: 3px 10px; border-radius: 20px; font-size: 11px; font-weight: 700; }
    .access-free { background: #e6f9ed; color: #17a34a; }
    .access-paid { background: #fdf2e6; color: #d98c1f; }

    .file-chip {
        display: inline-flex; align-items: center; gap: 4px;
        background: #eef1ff; color: #4338ca; padding: 2px 8px; border-radius: 12px;
        font-size: 11px; margin: 2px 2px 0 0;
    }
    .file-chip .remove-file { cursor: pointer; font-weight: bold; }

    .empty-state {
        text-align: center; padding: 40px 20px; background: #fff;
        border-radius: 14px; border: 1px dashed #e5e7eb;
    }

    /* ===== Add-more File Upload Rows ===== */
    .file-upload-zone {
        border: 1.5px dashed #d7d7e6; border-radius: 12px;
        padding: 12px; background: #fcfcff;
    }
    .file-rows-wrapper:empty { margin-bottom: 0; }
    .file-rows-wrapper { display: flex; flex-direction: column; gap: 8px; margin-bottom: 8px; }

    .file-input-row {
        display: flex; align-items: center; gap: 10px;
        background: #fff; border: 1px solid #eceef5; border-radius: 9px;
        padding: 6px 8px 6px 6px;
    }
    .file-browse-btn {
        display: inline-flex; align-items: center; gap: 6px;
        background: linear-gradient(135deg, #eef1ff, #fdf2f8);
        color: #6d28d9; font-weight: 600; font-size: 12.5px;
        padding: 7px 12px; border-radius: 8px; cursor: pointer;
        white-space: nowrap; transition: all .15s ease-in-out;
        border: 1px solid #e5e0fb;
    }
    .file-browse-btn:hover { background: linear-gradient(135deg, #e0e5ff, #fbe4ef); }
    .file-row-name {
        flex-grow: 1; font-size: 13px; color: #9ca3af;
        overflow: hidden; text-overflow: ellipsis; white-space: nowrap;
    }
    .file-row-name.has-file { color: #16a34a; font-weight: 600; }
    .remove-file-row {
        width: 26px; height: 26px; border-radius: 7px; border: none; flex-shrink: 0;
        background: #fdeeee; color: #dc3545; display: flex; align-items: center; justify-content: center;
        font-size: 11px;
    }
    .remove-file-row:hover { background: #dc3545; color: #fff; }

    .btn-add-file {
        display: inline-flex; align-items: center; gap: 6px;
        background: #fff; border: 1.5px dashed #a855f7; color: #7b3fe4;
        font-weight: 600; font-size: 12.5px; border-radius: 8px;
        padding: 6px 14px; transition: all .15s ease-in-out;
    }
    .btn-add-file:hover { background: #f5f0ff; }

    /* ===== General UX polish ===== */
    .lesson-card { transition: box-shadow .15s ease-in-out; }
    .lesson-card:hover { box-shadow: 0 6px 18px rgba(17,24,39,0.08); }

    .module-dynamic-row { transition: border-color .15s ease-in-out; }
    .module-dynamic-row:hover { border-color: #c9b8f7; }

    .module-row { transition: background .15s ease-in-out; }
    .module-row:hover { background: #f7f5ff; }

    .section-body label.form-label { display: flex; align-items: center; gap: 4px; }

    /* Sticky-ish save bar feel for module bulk add */
    .module-add-actions {
        display: flex; align-items: center; justify-content: space-between;
        flex-wrap: wrap; gap: 10px; margin-top: 10px;
    }
    .module-row-counter {
        display: inline-flex; align-items: center; gap: 6px;
        background: #f3e8ff; color: #7b3fe4; font-size: 11.5px; font-weight: 700;
        padding: 3px 10px; border-radius: 20px; position: absolute; top: 10px; left: 14px;
    }
    .module-dynamic-row { padding-top: 34px; }

    /* ===== Quiz-specific styles ===== */
    .small-inline-field {
        border: 1.5px solid #e5e7eb; border-radius: 8px;
        padding: 5px 10px; font-size: 12.5px; background: #fff; width: 110px;
    }
    .small-inline-field:focus { outline: none; border-color: #a855f7; }

    .quiz-card .lesson-card-header { align-items: center; }

    .mcq-options-wrapper { display: flex; flex-direction: column; gap: 8px; }
    .mcq-option-row {
        display: flex; align-items: center; gap: 10px;
        background: #fff; border: 1px solid #eceef5; border-radius: 9px; padding: 8px 10px;
    }
    .mcq-option-row .option-correct-radio { width: 16px; height: 16px; accent-color: #16a34a; flex-shrink: 0; }
    .mcq-option-row .option-text-field { flex-grow: 1; padding: 6px 10px; font-size: 13.5px; }

    .quiz-option-list { list-style: none; padding: 0; margin: 0; display: flex; flex-direction: column; gap: 4px; }
    .quiz-option-list li {
        font-size: 13px; color: #6b7280; display: flex; align-items: center; gap: 6px;
        padding: 4px 8px; border-radius: 6px;
    }
    .quiz-option-list li i { font-size: 11px; }
    .quiz-option-list li.correct-option {
        color: #16a34a; font-weight: 700; background: #f0fdf4;
    }

    /* ===== Unified content type tags ===== */
    .content-type-tag {
        font-size: 10px; font-weight: 800; letter-spacing: .5px;
        padding: 3px 8px; border-radius: 6px; flex-shrink: 0;
    }
    .tag-lesson { background: #eef1ff; color: #4338ca; }
    .tag-quiz   { background: #fef4e6; color: #d98c1f; }

    .content-item { position: relative; }

    /* ===== File-based quiz question ===== */
    .tag-filequiz { background: #e0f2fe; color: #0369a1; }
    .access-filetype { background: #e0f2fe; color: #0369a1; }

    .qfile-dropzone {
        border: 2px dashed #c4b5fd; border-radius: 14px; background: linear-gradient(135deg, #faf7ff, #f5f9ff);
        padding: 22px 16px; text-align: center; cursor: pointer; transition: all .15s ease-in-out;
    }
    .qfile-dropzone:hover, .qfile-dropzone.is-dragover { border-color: #7c3aed; background: #f3edff; }
    .qfile-dropzone .dz-icon {
        width: 46px; height: 46px; border-radius: 12px; margin: 0 auto 8px;
        background: linear-gradient(135deg, #8b5cf6, #6366f1); color: #fff;
        display: flex; align-items: center; justify-content: center; font-size: 18px;
    }
    .qfile-dropzone .dz-title { font-weight: 700; font-size: 13.5px; color: #3b2a6b; }
    .qfile-dropzone .dz-sub { font-size: 12px; color: #8b8aa6; margin-top: 2px; }

    .qfile-list { display: flex; flex-direction: column; gap: 8px; margin-top: 10px; }
    .qfile-item {
        display: flex; align-items: center; gap: 10px; background: #fff;
        border: 1px solid #eceef5; border-radius: 10px; padding: 8px 10px;
    }
    .qfile-item .qf-icon { font-size: 20px; width: 24px; text-align: center; flex-shrink: 0; }
    .qfile-item .qf-name { flex-grow: 1; min-width: 0; font-size: 13px; font-weight: 600; color: #1f2333;
        overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
    .qfile-item .qf-size { font-size: 11.5px; color: #8b8aa6; flex-shrink: 0; }
    .qfile-item a.qf-name:hover { color: #6d28d9; text-decoration: underline; }

    .qfile-note-box {
        background: #f8fafc; border-left: 3px solid #0ea5e9; border-radius: 8px;
        padding: 8px 12px; font-size: 13px; color: #334155; white-space: pre-line;
    }
    .question-type-field option:disabled { color: #c0c0c0; }
</style>
@endsection

@section('script')
<script src="https://cdnjs.cloudflare.com/ajax/libs/Sortable/1.15.0/Sortable.min.js"></script>

<script>
    // ট্যাব মনে রাখা (#live-class দিয়ে রিলোড হলে Live Class ট্যাবই খুলবে)
    document.querySelectorAll('#manageTabs [data-hash]').forEach(btn => {
        btn.addEventListener('shown.bs.tab', () => history.replaceState(null, '', '#' + btn.dataset.hash));
        if (location.hash === '#' + btn.dataset.hash) bootstrap.Tab.getOrCreateInstance(btn).show();
    });

    const courseId = {{ $course->id }};
    const csrfToken = '{{ csrf_token() }}';

    const routes = {
        lessonBulkStore: `/admin/courses/${courseId}/lessons/bulk`,
        lessonUpdate:   (id) => `/admin/lessons/${id}`,
        lessonDestroy:  (id) => `/admin/lessons/${id}`,

        moduleBulkStore: (lessonId) => `/admin/lessons/${lessonId}/modules/bulk`,
        moduleUpdate:   (id) => `/admin/modules/${id}`,
        moduleDestroy:  (id) => `/admin/modules/${id}`,
        moduleUpdateOrder: `/admin/modules/update-order`,
        moduleFileDestroy: (id) => `/admin/module-files/${id}`,

        quizBulkStore: `/admin/courses/${courseId}/quizzes/bulk`,
        quizUpdate:   (id) => `/admin/quizzes/${id}`,
        quizDestroy:  (id) => `/admin/quizzes/${id}`,

        questionBulkStore: (quizId) => `/admin/quizzes/${quizId}/questions/bulk`,
        questionUpdate: (id) => `/admin/quiz-questions/${id}`,
        questionDestroy:   (id) => `/admin/quiz-questions/${id}`,
        questionUpdateOrder: `/admin/quiz-questions/update-order`,

        contentUpdateOrder: `/admin/course-content/update-order`,
    };

    /* ==================================================================
       LESSON: BULK ADD ROWS
    ================================================================== */
    let lessonRowCount = 0;

    function addLessonRow() {
        lessonRowCount++;
        const wrapper = document.getElementById('newLessonRows');
        const row = document.createElement('div');
        row.className = 'dynamic-row';
        row.dataset.rowId = lessonRowCount;
        row.innerHTML = `
            <i class="fa fa-book text-muted"></i>
            <input type="text" class="form-control custom-field lesson-name-field" placeholder="Enter lesson name">
            <button type="button" class="remove-row-btn" onclick="this.closest('.dynamic-row').remove()">
                <i class="fa fa-times"></i>
            </button>
        `;
        wrapper.appendChild(row);
    }
    // Start with one row by default
    addLessonRow();

    function saveAllLessons() {
        const rows = document.querySelectorAll('#newLessonRows .lesson-name-field');
        const lessons = Array.from(rows)
            .map(input => input.value.trim())
            .filter(name => name.length > 0)
            .map(name => ({ name }));

        if (lessons.length === 0) {
            alert('Please enter at least one lesson name.');
            return;
        }

        fetch(routes.lessonBulkStore, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json',
            },
            body: JSON.stringify({ lessons }),
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                location.reload();
            }
        })
        .catch(() => alert('Something went wrong while saving lessons.'));
    }

    /* ==================================================================
       LESSON: RENAME / DELETE
    ================================================================== */
    function renameLesson(id, inputEl) {
        const name = inputEl.value.trim();
        if (!name) return;

        fetch(routes.lessonUpdate(id), {
            method: 'PUT',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json',
            },
            body: JSON.stringify({ name }),
        }).catch(() => alert('Failed to rename lesson.'));
    }

    function deleteLesson(id) {
        if (!confirm('This will delete the lesson and all its modules. Are you sure?')) return;

        fetch(routes.lessonDestroy(id), {
            method: 'DELETE',
            headers: { 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' },
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                document.querySelector(`.lesson-card[data-id="${id}"]`)?.remove();
            }
        })
        .catch(() => alert('Something went wrong.'));
    }

    /* ==================================================================
       LESSON: DRAG & DROP is now handled by the unified Course Content
       Sortable instance further below (works across lessons + quizzes)
    ================================================================== */

    /* ==================================================================
       MODULE: BULK ADD ROWS (per lesson)
    ================================================================== */
    let moduleRowCounters = {}; // { lessonId: count }

    function addModuleRow(lessonId) {
        if (!moduleRowCounters[lessonId]) moduleRowCounters[lessonId] = 0;
        const index = moduleRowCounters[lessonId]++;

        const wrapper = document.getElementById(`newModuleRows-${lessonId}`);
        const row = document.createElement('div');
        row.className = 'module-dynamic-row';
        row.dataset.rowIndex = index;

        row.innerHTML = `
            <span class="module-row-counter"><i class="fa fa-cube"></i> Module #${index + 1}</span>
            <button type="button" class="remove-row-btn position-absolute" style="top:8px; right:10px;"
                onclick="this.closest('.module-dynamic-row').remove()">
                <i class="fa fa-times"></i>
            </button>

            <div class="row g-2">
                <div class="col-md-6">
                    <label class="form-label">Module Name <span class="text-danger">*</span></label>
                    <input type="text" class="form-control custom-field module-name-field" placeholder="e.g. Introduction to Algebra">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Type</label>
                    <select class="form-select custom-field module-type-field" onchange="toggleModuleRowFields(this)">
                        <option value="video">Video</option>
                        <option value="audio">Audio</option>
                        <option value="file">File</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Access</label>
                    <select class="form-select custom-field module-access-field">
                        <option value="free">Free</option>
                        <option value="paid" selected>Paid</option>
                    </select>
                </div>

                <div class="col-md-6 module-media-wrapper">
                    <label class="form-label module-media-label">YouTube Video Link</label>
                    <input type="url" class="form-control custom-field module-video-link-field" placeholder="https://youtube.com/watch?v=...">
                </div>

                <div class="col-md-6">
                    <label class="form-label">Duration <small class="text-muted fw-normal">(e.g. 12:30)</small></label>
                    <input type="text" class="form-control custom-field module-duration-field" placeholder="12:30">
                </div>

                <div class="col-md-12">
                    <label class="form-label">Files <small class="text-muted fw-normal">(optional — add one or more)</small></label>
                    <div class="file-upload-zone">
                        <div class="file-rows-wrapper"></div>
                        <button type="button" class="btn-add-file" onclick="addFileInputRow(this)">
                            <i class="fa fa-plus"></i> Add File
                        </button>
                    </div>
                </div>
            </div>
        `;
        wrapper.appendChild(row);
    }

    /* ---- Add-more style file row (used inside module rows & edit modal) ---- */
    function addFileInputRow(triggerBtn) {
        const zone = triggerBtn.closest('.file-upload-zone');
        const rowsWrapper = zone.querySelector('.file-rows-wrapper');

        const row = document.createElement('div');
        row.className = 'file-input-row';
        row.innerHTML = `
            <label class="file-browse-btn">
                <i class="fa fa-paperclip"></i> Choose File
                <input type="file" class="module-file-input d-none" onchange="updateFileRowLabel(this)">
            </label>
            <span class="file-row-name">No file selected</span>
            <button type="button" class="remove-file-row" onclick="this.closest('.file-input-row').remove()">
                <i class="fa fa-times"></i>
            </button>
        `;
        rowsWrapper.appendChild(row);
    }

    function updateFileRowLabel(inputEl) {
        const nameSpan = inputEl.closest('.file-input-row').querySelector('.file-row-name');
        const file = inputEl.files[0];
        nameSpan.textContent = file ? file.name : 'No file selected';
        nameSpan.classList.toggle('has-file', !!file);
    }

    function toggleModuleRowFields(selectEl) {
        const row = selectEl.closest('.module-dynamic-row');
        const wrapper = row.querySelector('.module-media-wrapper');
        const type = selectEl.value;

        if (type === 'video') {
            wrapper.style.display = 'block';
            wrapper.innerHTML = `
                <label class="form-label module-media-label">YouTube Video Link</label>
                <input type="url" class="form-control custom-field module-video-link-field" placeholder="https://youtube.com/watch?v=...">
            `;
        } else if (type === 'audio') {
            wrapper.style.display = 'block';
            wrapper.innerHTML = `
                <label class="form-label module-media-label">Upload Audio File</label>
                <div class="file-upload-zone">
                    <div class="file-rows-wrapper"></div>
                    <button type="button" class="btn-add-file" onclick="addFileInputRow(this)">
                        <i class="fa fa-music"></i> Choose Audio File
                    </button>
                </div>
            `;
        } else {
            // type === 'file' -> this dedicated slot isn't needed, the general Files section below covers it
            wrapper.style.display = 'none';
            wrapper.innerHTML = '';
        }
    }

    function saveAllModules(lessonId) {
        const wrapper = document.getElementById(`newModuleRows-${lessonId}`);
        const rows = wrapper.querySelectorAll('.module-dynamic-row');

        if (rows.length === 0) {
            alert('Please add at least one module.');
            return;
        }

        const formData = new FormData();
        let validCount = 0;

        rows.forEach((row, i) => {
            const name = row.querySelector('.module-name-field').value.trim();
            if (!name) return;

            const type = row.querySelector('.module-type-field').value;
            const access = row.querySelector('.module-access-field').value;
            const videoLinkField = row.querySelector('.module-video-link-field');
            const videoLink = videoLinkField ? videoLinkField.value.trim() : '';
            const duration = row.querySelector('.module-duration-field').value.trim();
            const fileInputs = row.querySelectorAll('.module-file-input');

            formData.append(`modules[${validCount}][name]`, name);
            formData.append(`modules[${validCount}][type]`, type);
            formData.append(`modules[${validCount}][access_status]`, access);
            if (videoLink) formData.append(`modules[${validCount}][video_link]`, videoLink);
            if (duration) formData.append(`modules[${validCount}][duration]`, duration);

            fileInputs.forEach(input => {
                if (input.files[0]) {
                    formData.append(`modules[${validCount}][files][]`, input.files[0]);
                }
            });

            validCount++;
        });

        if (validCount === 0) {
            alert('Please enter at least one module name.');
            return;
        }

        fetch(routes.moduleBulkStore(lessonId), {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json',
            },
            body: formData,
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                location.reload();
            }
        })
        .catch(() => alert('Something went wrong while saving modules.'));
    }

    /* ==================================================================
       MODULE: EDIT (single, via modal)
    ================================================================== */
    function toggleEditVideoField() {
        const type = document.getElementById('edit_module_type').value;
        const wrapper = document.getElementById('edit_video_link_wrapper');
        const label = document.getElementById('edit_media_label');
        const container = document.getElementById('edit_media_field_container');

        if (type === 'video') {
            wrapper.style.display = 'block';
            label.textContent = 'YouTube Video Link';
            container.innerHTML = `<input type="url" id="edit_module_video_link" class="form-control custom-field" placeholder="https://youtube.com/watch?v=...">`;
        } else if (type === 'audio') {
            wrapper.style.display = 'block';
            label.textContent = 'Upload Audio File';
            container.innerHTML = `
                <div class="file-upload-zone" id="edit_module_media_zone">
                    <div class="file-rows-wrapper"></div>
                    <button type="button" class="btn-add-file" onclick="addFileInputRow(this)">
                        <i class="fa fa-music"></i> Choose Audio File
                    </button>
                </div>
            `;
        } else {
            wrapper.style.display = 'none';
            container.innerHTML = '';
        }
    }

    function openEditModuleModal(module) {
        document.getElementById('edit_module_id').value = module.id;
        document.getElementById('edit_module_name').value = module.name;
        document.getElementById('edit_module_type').value = module.type;
        document.getElementById('edit_module_duration').value = module.duration || '';
        document.getElementById('edit_module_access').value = module.access_status;

        // Build the correct media field (video link / audio upload / hidden) for this module's type
        toggleEditVideoField();

        // If it's a video, prefill the link now that the input exists in the DOM
        const videoLinkInput = document.getElementById('edit_module_video_link');
        if (videoLinkInput) videoLinkInput.value = module.video_link || '';

        // Reset the "add more files" rows every time modal opens
        document.querySelector('#edit_module_file_zone .file-rows-wrapper').innerHTML = '';

        new bootstrap.Modal(document.getElementById('moduleEditModal')).show();
    }

    document.getElementById('moduleEditForm').addEventListener('submit', function (e) {
        e.preventDefault();

        const id = document.getElementById('edit_module_id').value;
        const formData = new FormData();
        formData.append('name', document.getElementById('edit_module_name').value);
        formData.append('type', document.getElementById('edit_module_type').value);
        formData.append('duration', document.getElementById('edit_module_duration').value);
        formData.append('access_status', document.getElementById('edit_module_access').value);
        const videoLinkInput = document.getElementById('edit_module_video_link');
        formData.append('video_link', videoLinkInput ? videoLinkInput.value : '');
        formData.append('_method', 'PUT');

        // Files from the media zone (audio upload, if type=audio) + the general "add more files" zone
        document.querySelectorAll('#edit_module_media_zone .module-file-input, #edit_module_file_zone .module-file-input').forEach(input => {
            if (input.files[0]) formData.append('files[]', input.files[0]);
        });

        fetch(routes.moduleUpdate(id), {
            method: 'POST', // using POST + _method=PUT for multipart support
            headers: { 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' },
            body: formData,
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) location.reload();
        })
        .catch(() => alert('Failed to update module.'));
    });

    /* ==================================================================
       MODULE: DELETE
    ================================================================== */
    function deleteModule(id) {
        if (!confirm('Delete this module and its files?')) return;

        fetch(routes.moduleDestroy(id), {
            method: 'DELETE',
            headers: { 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' },
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                document.querySelector(`.module-row[data-id="${id}"]`)?.remove();
            }
        })
        .catch(() => alert('Something went wrong.'));
    }

    function deleteModuleFile(fileId, chipEl) {
        if (!confirm('Remove this file?')) return;

        fetch(routes.moduleFileDestroy(fileId), {
            method: 'DELETE',
            headers: { 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' },
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) chipEl.remove();
        });
    }

    /* ==================================================================
       MODULE: DRAG & DROP REORDER (within each lesson)
    ================================================================== */
    document.querySelectorAll('.module-list').forEach(container => {
        new Sortable(container, {
            handle: '.module-drag-handle',
            animation: 150,
            onEnd: function () {
                const order = Array.from(container.querySelectorAll('.module-row')).map(el => el.dataset.id);
                fetch(routes.moduleUpdateOrder, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({ order }),
                });
            },
        });
    });

    /* ==================================================================
       QUIZ: BULK ADD ROWS
    ================================================================== */
    let quizRowCount = 0;

    function addQuizRow() {
        quizRowCount++;
        const wrapper = document.getElementById('newQuizRows');
        const row = document.createElement('div');
        row.className = 'dynamic-row';
        row.innerHTML = `
            <i class="fa fa-circle-question text-muted"></i>
            <input type="text" class="form-control custom-field quiz-title-field" placeholder="Enter quiz title" style="flex:2;">
            <input type="text" class="form-control custom-field quiz-duration-field" placeholder="Duration e.g. 20 min" style="flex:1;">
            <select class="form-select custom-field quiz-access-field" style="flex:1;">
                <option value="free">Free</option>
                <option value="paid" selected>Paid</option>
            </select>
            <button type="button" class="remove-row-btn" onclick="this.closest('.dynamic-row').remove()">
                <i class="fa fa-times"></i>
            </button>
        `;
        wrapper.appendChild(row);
    }
    addQuizRow();

    function saveAllQuizzes() {
        const rows = document.querySelectorAll('#newQuizRows .dynamic-row');
        const quizzes = [];

        rows.forEach(row => {
            const title = row.querySelector('.quiz-title-field').value.trim();
            if (!title) return;
            quizzes.push({
                title,
                duration: row.querySelector('.quiz-duration-field').value.trim() || null,
                access_status: row.querySelector('.quiz-access-field').value,
            });
        });

        if (quizzes.length === 0) {
            alert('Please enter at least one quiz title.');
            return;
        }

        fetch(routes.quizBulkStore, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json',
            },
            body: JSON.stringify({ quizzes }),
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) location.reload();
        })
        .catch(() => alert('Something went wrong while saving quizzes.'));
    }

    /* ==================================================================
       QUIZ: INLINE UPDATE (title / duration / access)
    ================================================================== */
    function updateQuizField(quizId) {
        const card = document.querySelector(`.quiz-card[data-id="${quizId}"]`);
        const title = card.querySelector('.quiz-title-input').value.trim();
        const duration = card.querySelector('.quiz-duration-input').value.trim();
        const access = card.querySelector('.quiz-access-select').value;

        if (!title) return;

        fetch(routes.quizUpdate(quizId), {
            method: 'PUT',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json',
            },
            body: JSON.stringify({ title, duration, access_status: access }),
        }).catch(() => alert('Failed to update quiz.'));
    }

    /* ==================================================================
       QUIZ: DELETE
    ================================================================== */
    function deleteQuiz(id) {
        if (!confirm('This will delete the quiz and all its questions. Are you sure?')) return;

        fetch(routes.quizDestroy(id), {
            method: 'DELETE',
            headers: { 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' },
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                document.querySelector(`.quiz-card[data-id="${id}"]`)?.remove();
            }
        })
        .catch(() => alert('Something went wrong.'));
    }

    /* ==================================================================
       UNIFIED: DRAG & DROP REORDER (Lessons + Quizzes together)
    ================================================================== */
    const contentList = document.getElementById('contentList');
    if (contentList) {
        new Sortable(contentList, {
            handle: '.content-drag-handle',
            animation: 150,
            onEnd: function () {
                const order = Array.from(contentList.querySelectorAll('.content-item')).map(el => ({
                    id: el.dataset.id,
                    type: el.dataset.type,
                }));

                fetch(routes.contentUpdateOrder, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({ order }),
                });
            },
        });
    }

    /* ==================================================================
       MCQ OPTIONS: shared dynamic helpers (used by BOTH "Add New Question"
       rows and the "Edit Question" modal — options are no longer fixed at 4)
    ================================================================== */

    // একটা MCQ option row বানায় — groupName দিয়ে radio গুলো একই group এ থাকে
    function buildMcqOptionRow(groupName, checked, value = '') {
        const safeValue = (value || '').replace(/"/g, '&quot;');
        return `
            <div class="mcq-option-row">
                <input type="radio" name="correct-${groupName}" class="option-correct-radio" ${checked ? 'checked' : ''}>
                <input type="text" class="form-control custom-field option-text-field" placeholder="Option text" value="${safeValue}">
                <button type="button" class="remove-file-row" onclick="removeMcqOption(this)" title="Remove option">
                    <i class="fa fa-times"></i>
                </button>
            </div>
        `;
    }

    // "Add Option" বাটনে ক্লিক করলে নতুন option row যোগ হবে
    function addMcqOptionRow(wrapperEl, groupName) {
        wrapperEl.insertAdjacentHTML('beforeend', buildMcqOptionRow(groupName, false));
    }

    // কোনো option মুছে ফেলতে — কিন্তু সবসময় ন্যূনতম ২টা option থাকতেই হবে
    function removeMcqOption(btn) {
        const wrapper = btn.closest('.mcq-options-wrapper');
        const rows = wrapper.querySelectorAll('.mcq-option-row');
        if (rows.length <= 2) {
            alert('একটা MCQ প্রশ্নে অন্তত ২টা option থাকতেই হবে।');
            return;
        }
        btn.closest('.mcq-option-row').remove();
    }

    /* ==================================================================
       QUESTION: BULK ADD ROWS (per quiz) — MCQ / Written / File Based
       ✅ File Based: প্রশ্নের ফাইল (PDF / image / docx / xls — যেকোনো, কোনো লিমিট নেই) + নোট।
          ছাত্র কুইজ start করে ফাইল ডাউনলোড করবে, তারপর নিজের উত্তরের ফাইল আপলোড করবে।
       ⚠️ একই কুইজে File Based আর MCQ/Written মেশানো যায় না।
    ================================================================== */
    let questionRowCounters = {};

    // নতুন প্রশ্নের জন্য যে ফাইলগুলো বাছাই করা হয়েছে (row uniqueId => File[])
    const pendingQuestionFiles = {};

    const fileIconMap = [
        [['pdf'], 'fa-file-pdf', '#dc2626'],
        [['jpg','jpeg','png','gif','webp','bmp','svg','jfif','heic'], 'fa-file-image', '#7c3aed'],
        [['doc','docx','odt','rtf'], 'fa-file-word', '#2563eb'],
        [['xls','xlsx','csv','ods'], 'fa-file-excel', '#16a34a'],
        [['ppt','pptx','odp'], 'fa-file-powerpoint', '#ea580c'],
        [['zip','rar','7z'], 'fa-file-zipper', '#a16207'],
    ];

    function fileIcon(name) {
        const ext = (name.split('.').pop() || '').toLowerCase();
        const hit = fileIconMap.find(([exts]) => exts.includes(ext));
        return hit ? [hit[1], hit[2]] : ['fa-file', '#64748b'];
    }

    function humanSize(bytes) {
        if (!bytes) return '—';
        const units = ['B', 'KB', 'MB', 'GB'];
        let i = Math.min(Math.floor(Math.log(bytes) / Math.log(1024)), units.length - 1);
        return (bytes / Math.pow(1024, i)).toFixed(i >= 2 ? 2 : 0) + ' ' + units[i];
    }

    function escapeHtml(str) {
        const d = document.createElement('div');
        d.textContent = str ?? '';
        return d.innerHTML;
    }

    // কুইজের বর্তমান ধরন: 'file' | 'normal' | ''
    function getQuizMode(quizId) {
        const card = document.querySelector(`.quiz-card[data-id="${quizId}"]`);
        return card ? (card.dataset.quizMode || '') : '';
    }

    function addQuestionRow(quizId) {
        if (!questionRowCounters[quizId]) questionRowCounters[quizId] = 0;
        const index = questionRowCounters[quizId]++;
        const uniqueId = `q_${quizId}_${index}_${Date.now()}`;

        const wrapper = document.getElementById(`newQuestionRows-${quizId}`);

        // কুইজের ধরন অনুযায়ী কোন টাইপ বাছাই করা যাবে
        const mode = getQuizMode(quizId);
        const pendingTypes = Array.from(wrapper.querySelectorAll('.question-type-field')).map(s => s.value);
        const effectiveMode = mode || (pendingTypes.includes('file') ? 'file' : (pendingTypes.length ? 'normal' : ''));
        const lockNormal = effectiveMode === 'file';
        const lockFile   = effectiveMode === 'normal';

        const row = document.createElement('div');
        row.className = 'question-dynamic-row module-dynamic-row';
        row.dataset.uniqueId = uniqueId;

        row.innerHTML = `
            <span class="module-row-counter"><i class="fa fa-circle-question"></i> Question #${index + 1}</span>
            <button type="button" class="remove-row-btn position-absolute" style="top:8px; right:10px;"
                onclick="removeQuestionRow(this)">
                <i class="fa fa-times"></i>
            </button>

            <div class="mb-2" style="max-width:320px;">
                <label class="form-label">Answer Type</label>
                <select class="form-select custom-field question-type-field" onchange="toggleQuestionType(this)">
                    <option value="mcq" ${lockNormal ? 'disabled' : ''}>Multiple Choice (MCQ)</option>
                    <option value="text" ${lockNormal ? 'disabled' : ''}>Written Answer</option>
                    <option value="file" ${lockFile ? 'disabled' : ''} ${lockNormal ? 'selected' : ''}>File Based (Upload Answer)</option>
                </select>
                ${lockNormal ? '<small class="text-info d-block mt-1"><i class="fa fa-circle-info"></i> এটা File Based কুইজ, তাই শুধু File Based প্রশ্ন যোগ করা যাবে।</small>' : ''}
                ${lockFile ? '<small class="text-muted d-block mt-1"><i class="fa fa-circle-info"></i> File Based প্রশ্নের জন্য আলাদা কুইজ তৈরি করুন।</small>' : ''}
            </div>

            <div class="mb-2">
                <label class="form-label question-text-label">Question <span class="text-danger">*</span></label>
                <textarea class="form-control custom-field question-text-field" rows="2" placeholder="Enter question text"></textarea>
            </div>

            <div class="question-answer-area"></div>
        `;
        wrapper.appendChild(row);
        toggleQuestionType(row.querySelector('.question-type-field'));
    }

    function removeQuestionRow(btn) {
        const row = btn.closest('.question-dynamic-row');
        delete pendingQuestionFiles[row.dataset.uniqueId];
        row.remove();
    }

    // File Based প্রশ্নের ফাইল বাছাইয়ের জায়গা (drag & drop + click, একসাথে অনেক ফাইল)
    function buildFileDropzone(key, hint) {
        return `
            <label class="form-label">Question Files <span class="text-danger">*</span>
                <small class="text-muted fw-normal">(PDF, Image, DOCX, XLS — যেকোনো ফাইল, এক বা একাধিক)</small>
            </label>
            <div class="qfile-dropzone" data-key="${key}"
                 onclick="this.querySelector('input[type=file]').click()"
                 ondragover="event.preventDefault(); this.classList.add('is-dragover')"
                 ondragleave="this.classList.remove('is-dragover')"
                 ondrop="event.preventDefault(); this.classList.remove('is-dragover'); addPendingFiles('${key}', event.dataTransfer.files)">
                <div class="dz-icon"><i class="fa fa-cloud-arrow-up"></i></div>
                <div class="dz-title">Click to choose files or drag & drop here</div>
                <div class="dz-sub">${hint}</div>
                <input type="file" multiple class="d-none" onclick="event.stopPropagation()"
                       onchange="addPendingFiles('${key}', this.files); this.value='';">
            </div>
            <div class="qfile-list" id="qfileList-${key}"></div>
        `;
    }

    function addPendingFiles(key, fileList) {
        if (!pendingQuestionFiles[key]) pendingQuestionFiles[key] = [];
        Array.from(fileList).forEach(f => pendingQuestionFiles[key].push(f));
        renderPendingFiles(key);
    }

    function removePendingFile(key, idx) {
        pendingQuestionFiles[key].splice(idx, 1);
        renderPendingFiles(key);
    }

    function renderPendingFiles(key) {
        const list = document.getElementById(`qfileList-${key}`);
        if (!list) return;
        const files = pendingQuestionFiles[key] || [];
        list.innerHTML = files.map((f, i) => {
            const [icon, color] = fileIcon(f.name);
            return `
                <div class="qfile-item">
                    <i class="fa ${icon} qf-icon" style="color:${color}"></i>
                    <span class="qf-name">${escapeHtml(f.name)}</span>
                    <span class="qf-size">${humanSize(f.size)}</span>
                    <button type="button" class="remove-file-row" onclick="removePendingFile('${key}', ${i})" title="Remove">
                        <i class="fa fa-times"></i>
                    </button>
                </div>`;
        }).join('');
    }

    function toggleQuestionType(selectEl) {
        const row = selectEl.closest('.question-dynamic-row');
        const area = row.querySelector('.question-answer-area');
        const uniqueId = row.dataset.uniqueId;
        const textLabel = row.querySelector('.question-text-label');
        const textField = row.querySelector('.question-text-field');

        if (selectEl.value === 'file') {
            textLabel.innerHTML = 'Note / Instruction <small class="text-muted fw-normal">(ছাত্ররা কুইজ শুরু করার আগে এটা দেখবে)</small>';
            textField.placeholder = 'যেমন: সব প্রশ্নের উত্তর খাতায় লিখে ছবি তুলে / PDF করে আপলোড করো।';
            textField.rows = 3;
            area.innerHTML = buildFileDropzone(uniqueId, 'কোনো সাইজ লিমিট নেই');
            renderPendingFiles(uniqueId);
            return;
        }

        textLabel.innerHTML = 'Question <span class="text-danger">*</span>';
        textField.placeholder = 'Enter question text';
        textField.rows = 2;

        if (selectEl.value === 'mcq') {
            const optionsHtml = buildMcqOptionRow(uniqueId, true) + buildMcqOptionRow(uniqueId, false);
            area.innerHTML = `
                <label class="form-label">Options <small class="text-muted fw-normal">(select the radio for the correct answer)</small></label>
                <div class="mcq-options-wrapper" id="mcqWrap-${uniqueId}">${optionsHtml}</div>
                <button type="button" class="btn-add-file mt-2" onclick="addMcqOptionRow(document.getElementById('mcqWrap-${uniqueId}'), '${uniqueId}')">
                    <i class="fa fa-plus"></i> Add Option
                </button>
            `;
        } else {
            area.innerHTML = `
                <label class="form-label">Correct Answer <span class="text-danger">*</span></label>
                <textarea class="form-control custom-field answer-text-field" rows="2" placeholder="Type the correct answer"></textarea>
            `;
        }
    }

    // বড় ফাইল আপলোডের সময় বাটনে progress দেখানোর জন্য XHR দিয়ে FormData পাঠানো
    function postFormWithProgress(url, formData, btn, method = 'POST') {
        return new Promise((resolve, reject) => {
            const xhr = new XMLHttpRequest();
            xhr.open('POST', url);
            xhr.setRequestHeader('X-CSRF-TOKEN', csrfToken);
            xhr.setRequestHeader('Accept', 'application/json');
            if (method !== 'POST') formData.append('_method', method);

            const original = btn ? btn.innerHTML : '';
            if (btn) btn.disabled = true;

            xhr.upload.onprogress = (e) => {
                if (btn && e.lengthComputable) {
                    btn.innerHTML = `<i class="fa fa-spinner fa-spin me-1"></i> Uploading ${Math.round(e.loaded / e.total * 100)}%`;
                }
            };
            xhr.onload = () => {
                if (btn) { btn.disabled = false; btn.innerHTML = original; }
                let data = {};
                try { data = JSON.parse(xhr.responseText); } catch (e) {}
                if (xhr.status === 413) data.message = 'ফাইলটা সার্ভারের আপলোড লিমিটের চেয়ে বড়।';
                resolve({ ok: xhr.status >= 200 && xhr.status < 300, data });
            };
            xhr.onerror = () => {
                if (btn) { btn.disabled = false; btn.innerHTML = original; }
                reject();
            };
            xhr.send(formData);
        });
    }

    function firstError(data) {
        if (data.message && !data.errors) return data.message;
        if (data.errors) return Object.values(data.errors)[0][0];
        return data.message || 'Something went wrong.';
    }

    function saveAllQuestions(quizId, btn = null) {
        btn = btn || event?.target?.closest('button');
        const wrapper = document.getElementById(`newQuestionRows-${quizId}`);
        const rows = wrapper.querySelectorAll('.question-dynamic-row');

        if (rows.length === 0) {
            alert('Please add at least one question.');
            return;
        }

        const formData = new FormData();
        let count = 0;
        const types = new Set();

        for (const row of rows) {
            const questionText = row.querySelector('.question-text-field').value.trim();
            const type = row.querySelector('.question-type-field').value;
            const p = `questions[${count}]`;

            if (type === 'file') {
                const files = pendingQuestionFiles[row.dataset.uniqueId] || [];
                if (files.length === 0) {
                    alert('File Based প্রশ্নে অন্তত ১টা প্রশ্নের ফাইল দিন।');
                    return;
                }
                formData.append(`${p}[type]`, 'file');
                formData.append(`${p}[question]`, questionText);
                files.forEach(f => formData.append(`${p}[files][]`, f));
                types.add('file');
                count++;
                continue;
            }

            if (!questionText) continue;

            if (type === 'mcq') {
                const optionRows = row.querySelectorAll('.mcq-option-row');
                let hasCorrect = false;
                let optCount = 0;

                optionRows.forEach(optRow => {
                    const text = optRow.querySelector('.option-text-field').value.trim();
                    const isChecked = optRow.querySelector('.option-correct-radio').checked;
                    if (text) {
                        formData.append(`${p}[options][${optCount}][text]`, text);
                        formData.append(`${p}[options][${optCount}][is_correct]`, isChecked ? 1 : 0);
                        optCount++;
                        if (isChecked) hasCorrect = true;
                    }
                });

                if (optCount < 2) {
                    alert(`"${questionText}" needs at least 2 options.`);
                    return;
                }
                if (!hasCorrect) {
                    alert(`Please mark the correct answer for "${questionText}".`);
                    return;
                }
            } else {
                const answerText = row.querySelector('.answer-text-field').value.trim();
                if (!answerText) {
                    alert(`Please provide the correct answer for "${questionText}".`);
                    return;
                }
                formData.append(`${p}[answer_text]`, answerText);
            }

            formData.append(`${p}[type]`, type);
            formData.append(`${p}[question]`, questionText);
            types.add('normal');
            count++;
        }

        if (count === 0) {
            alert('Please enter at least one question.');
            return;
        }

        if (types.size > 1) {
            alert('একই কুইজে File Based আর MCQ/Written প্রশ্ন একসাথে রাখা যাবে না।');
            return;
        }

        postFormWithProgress(routes.questionBulkStore(quizId), formData, btn)
            .then(({ ok, data }) => {
                if (ok && data.success) {
                    location.reload();
                } else {
                    alert(firstError(data));
                }
            })
            .catch(() => alert('Something went wrong while saving questions.'));
    }

    /* ==================================================================
       QUESTION: EDIT (single, via modal)
    ================================================================== */
    let editingQuestion = null;

    function toggleEditQuestionType(existingOptions = null) {
        const type = document.getElementById('edit_question_type').value;
        const area = document.getElementById('edit_question_answer_area');
        const label = document.getElementById('edit_question_text_label');

        label.innerHTML = type === 'file'
            ? 'Note / Instruction <small class="text-muted fw-normal">(ছাত্ররা কুইজ শুরু করার আগে এটা দেখবে)</small>'
            : 'Question <span class="text-danger">*</span>';

        if (type === 'file') {
            pendingQuestionFiles['edit'] = [];
            const existing = (editingQuestion && editingQuestion.files) ? editingQuestion.files : [];
            const existingHtml = existing.map(f => {
                const [icon, color] = fileIcon(f.original_name || '');
                return `
                    <div class="qfile-item" data-file-id="${f.id}">
                        <i class="fa ${icon} qf-icon" style="color:${color}"></i>
                        <a class="qf-name" href="/admin/quiz-question-files/${f.id}" target="_blank">${escapeHtml(f.original_name)}</a>
                        <span class="qf-size">${humanSize(f.size)}</span>
                        <button type="button" class="remove-file-row" onclick="deleteQuestionFile(${f.id}, this)" title="Delete file">
                            <i class="fa fa-trash"></i>
                        </button>
                    </div>`;
            }).join('');

            area.innerHTML = `
                <label class="form-label">Current Files</label>
                <div class="qfile-list mt-0 mb-3" id="editExistingFiles">${existingHtml || '<small class="text-muted">No files</small>'}</div>
                ${buildFileDropzone('edit', 'নতুন ফাইল যোগ করতে চাইলে এখানে দিন')}
            `;
            return;
        }

        if (type === 'mcq') {
            let optionsHtml = '';
            if (existingOptions && existingOptions.length > 0) {
                existingOptions.forEach(opt => {
                    optionsHtml += buildMcqOptionRow('edit', !!opt.is_correct, opt.option_text || '');
                });
            } else {
                optionsHtml = buildMcqOptionRow('edit', true) + buildMcqOptionRow('edit', false);
            }

            area.innerHTML = `
                <label class="form-label">Options <small class="text-muted fw-normal">(select the radio for the correct answer)</small></label>
                <div class="mcq-options-wrapper" id="mcqWrap-edit">${optionsHtml}</div>
                <button type="button" class="btn-add-file mt-2" onclick="addMcqOptionRow(document.getElementById('mcqWrap-edit'), 'edit')">
                    <i class="fa fa-plus"></i> Add Option
                </button>
            `;
        } else {
            area.innerHTML = `
                <label class="form-label">Correct Answer <span class="text-danger">*</span></label>
                <textarea id="edit_answer_text_field" class="form-control custom-field" rows="2" placeholder="Type the correct answer"></textarea>
            `;
        }
    }

    // existing question object (id, question, type, answer_text, options[], files[]) niye modal open kore
    function openEditQuestionModal(question) {
        editingQuestion = question;
        document.getElementById('edit_question_id').value = question.id;
        document.getElementById('edit_question_text').value = question.question || '';

        // File Based ↔ MCQ/Written বদলানো যায় না — শুধু একই গ্রুপের টাইপ বাছাই করা যাবে
        const typeSelect = document.getElementById('edit_question_type');
        const isFile = question.type === 'file';
        Array.from(typeSelect.options).forEach(opt => {
            opt.disabled = isFile ? opt.value !== 'file' : opt.value === 'file';
        });
        typeSelect.value = question.type;

        toggleEditQuestionType(question.type === 'mcq' ? question.options : null);

        if (question.type === 'text') {
            document.getElementById('edit_answer_text_field').value = question.answer_text || '';
        }

        new bootstrap.Modal(document.getElementById('questionEditModal')).show();
    }

    function deleteQuestionFile(fileId, btn) {
        if (!confirm('এই ফাইলটা মুছে ফেলবেন?')) return;

        fetch(`/admin/quiz-question-files/${fileId}`, {
            method: 'DELETE',
            headers: { 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' },
        })
        .then(async res => ({ ok: res.ok, data: await res.json() }))
        .then(({ ok, data }) => {
            if (ok && data.success) {
                btn.closest('.qfile-item').remove();
                if (editingQuestion?.files) {
                    editingQuestion.files = editingQuestion.files.filter(f => f.id !== fileId);
                }
            } else {
                alert(data.message || 'Could not delete file.');
            }
        })
        .catch(() => alert('Something went wrong.'));
    }

    document.getElementById('questionEditForm').addEventListener('submit', async function (e) {
        e.preventDefault();

        const submitBtn = this.querySelector('button[type=submit]');
        const id   = document.getElementById('edit_question_id').value;
        const type = document.getElementById('edit_question_type').value;
        const body = {
            question: document.getElementById('edit_question_text').value.trim(),
            type: type,
        };

        if (type !== 'file' && !body.question) {
            alert('প্রশ্নের লেখাটা লিখুন।');
            return;
        }

        if (type === 'mcq') {
            const options = [];
            document.querySelectorAll('#mcqWrap-edit .mcq-option-row').forEach(row => {
                const text = row.querySelector('.option-text-field').value.trim();
                const isChecked = row.querySelector('.option-correct-radio').checked;
                if (text) options.push({ text, is_correct: isChecked });
            });

            if (options.length < 2) { alert('MCQ প্রশ্নে অন্তত ২টা option দিন।'); return; }
            if (!options.some(o => o.is_correct)) { alert('সঠিক answer টা select করুন।'); return; }

            body.options = options;
        } else if (type === 'text') {
            body.answer_text = document.getElementById('edit_answer_text_field').value.trim();
            if (!body.answer_text) { alert('সঠিক answer লিখুন।'); return; }
        }

        try {
            const res = await fetch(routes.questionUpdate(id), {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json',
                },
                body: JSON.stringify(body),
            });
            const data = await res.json();
            if (!data.success) { alert(firstError(data)); return; }

            // File Based: নতুন ফাইল থাকলে আলাদা করে আপলোড
            const newFiles = pendingQuestionFiles['edit'] || [];
            if (type === 'file' && newFiles.length) {
                const fd = new FormData();
                newFiles.forEach(f => fd.append('files[]', f));
                const up = await postFormWithProgress(`/admin/quiz-questions/${id}/files`, fd, submitBtn);
                if (!up.ok || !up.data.success) { alert(firstError(up.data)); return; }
            }

            location.reload();
        } catch (err) {
            alert('Failed to update question.');
        }
    });

    /* ==================================================================
       QUESTION: DELETE
    ================================================================== */
    function deleteQuestion(id) {
        if (!confirm('Delete this question?')) return;

        fetch(routes.questionDestroy(id), {
            method: 'DELETE',
            headers: { 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' },
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                document.querySelector(`.question-row[data-id="${id}"]`)?.remove();
            }
        })
        .catch(() => alert('Something went wrong.'));
    }

    /* ==================================================================
       QUESTION: DRAG & DROP REORDER (within each quiz)
    ================================================================== */
    document.querySelectorAll('.question-list').forEach(container => {
        new Sortable(container, {
            handle: '.question-drag-handle',
            animation: 150,
            onEnd: function () {
                const order = Array.from(container.querySelectorAll('.question-row')).map(el => el.dataset.id);
                fetch(routes.questionUpdateOrder, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({ order }),
                });
            },
        });
    });
</script>
@endsection