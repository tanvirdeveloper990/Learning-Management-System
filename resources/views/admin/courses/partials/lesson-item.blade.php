<div class="lesson-card content-item" data-id="{{ $lesson->id }}" data-type="lesson">
    <div class="lesson-card-header">
        <div class="d-flex align-items-center gap-2">
            <i class="fa fa-grip-vertical drag-handle content-drag-handle"></i>
            <span class="content-type-tag tag-lesson">LESSON</span>
            <i class="fa fa-book text-muted"></i>
            <input type="text" class="lesson-name-input" value="{{ $lesson->name }}"
                onblur="renameLesson({{ $lesson->id }}, this)"
                onkeydown="if(event.key==='Enter'){this.blur()}">
            <span class="badge {{ $lesson->status ? 'bg-success' : 'bg-secondary' }} ms-1">
                {{ $lesson->status ? 'Active' : 'Inactive' }}
            </span>
            <span class="text-muted small ms-1">{{ $lesson->modules->count() }} module(s)</span>
        </div>
        <div class="d-flex gap-1">
            <button type="button" class="icon-btn icon-btn-delete" title="Delete Lesson" onclick="deleteLesson({{ $lesson->id }})">
                <i class="fa fa-trash"></i>
            </button>
            <button type="button" class="icon-btn icon-btn-collapse" title="Expand/Collapse"
                data-bs-toggle="collapse" data-bs-target="#lessonBody{{ $lesson->id }}">
                <i class="fa fa-chevron-down"></i>
            </button>
        </div>
    </div>

    <div id="lessonBody{{ $lesson->id }}" class="collapse">
        <div class="lesson-card-body">

            <!-- ===== Existing Modules List ===== -->
            <div class="module-list" data-lesson-id="{{ $lesson->id }}">
                @forelse ($lesson->modules as $module)
                    @include('admin.courses.partials.module-item', ['module' => $module])
                @empty
                    <p class="text-muted small mt-3 mb-0">No modules yet. Add some below.</p>
                @endforelse
            </div>

            <!-- ===== Bulk Add Modules Area ===== -->
            <div class="mt-3 pt-3 border-top">
                <h6 class="fw-bold small text-muted mb-2">
                    <i class="fa fa-plus-circle me-1"></i> Add New Modules
                </h6>

                <div id="newModuleRows-{{ $lesson->id }}"></div>

                <div class="d-flex gap-2 mt-2">
                    <button type="button" class="btn btn-outline-purple btn-sm rounded-pill px-3"
                        onclick="addModuleRow({{ $lesson->id }})">
                        <i class="fa fa-plus me-1"></i> Add Another Module
                    </button>
                    <button type="button" class="btn btn-gradient-submit btn-sm rounded-pill px-3"
                        onclick="saveAllModules({{ $lesson->id }})">
                        <i class="fa fa-save me-1"></i> Save Modules
                    </button>
                </div>
            </div>

        </div>
    </div>
</div>