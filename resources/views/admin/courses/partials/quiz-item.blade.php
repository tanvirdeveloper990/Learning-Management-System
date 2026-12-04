@php
    // কুইজের ধরন: 'file' = File-based, 'normal' = MCQ/Written, '' = এখনো কোনো প্রশ্ন নেই
    $quizMode = $quiz->questions->isEmpty() ? '' : ($quiz->questions->contains('type', 'file') ? 'file' : 'normal');
@endphp
<div class="lesson-card quiz-card content-item" data-id="{{ $quiz->id }}" data-type="quiz" data-quiz-mode="{{ $quizMode }}">
    <div class="lesson-card-header flex-wrap gap-2">
        <div class="d-flex align-items-center gap-2 flex-wrap">
            <i class="fa fa-grip-vertical drag-handle content-drag-handle"></i>
            <span class="content-type-tag tag-quiz">QUIZ</span>
            @if ($quizMode === 'file')
                <span class="content-type-tag tag-filequiz" title="Students download the question files and upload their answer files">
                    <i class="fa fa-file-arrow-up"></i> FILE BASED
                </span>
            @endif
            <i class="fa fa-circle-question text-muted"></i>
            <input type="text" class="lesson-name-input quiz-title-input" value="{{ $quiz->title }}"
                onblur="updateQuizField({{ $quiz->id }})" onkeydown="if(event.key==='Enter'){this.blur()}">

            <input type="text" class="small-inline-field quiz-duration-input" value="{{ $quiz->duration }}"
                placeholder="Duration (min)" title="Time in minutes" onblur="updateQuizField({{ $quiz->id }})">

            <select class="small-inline-field quiz-access-select" onchange="updateQuizField({{ $quiz->id }})">
                <option value="free" {{ $quiz->access_status === 'free' ? 'selected' : '' }}>Free</option>
                <option value="paid" {{ $quiz->access_status === 'paid' ? 'selected' : '' }}>Paid</option>
            </select>

            <span class="text-muted small">{{ $quiz->questions->count() }} question(s)</span>
        </div>
        <div class="d-flex gap-1">
            <button type="button" class="icon-btn icon-btn-delete" title="Delete Quiz" onclick="deleteQuiz({{ $quiz->id }})">
                <i class="fa fa-trash"></i>
            </button>
            <button type="button" class="icon-btn icon-btn-collapse" title="Expand/Collapse"
                data-bs-toggle="collapse" data-bs-target="#quizBody{{ $quiz->id }}">
                <i class="fa fa-chevron-down"></i>
            </button>
        </div>
    </div>

    <div id="quizBody{{ $quiz->id }}" class="collapse">
        <div class="lesson-card-body">

            <!-- ===== Existing Questions List ===== -->
            <div class="question-list" data-quiz-id="{{ $quiz->id }}">
                @forelse ($quiz->questions as $index => $question)
                    @include('admin.courses.partials.question-item', ['question' => $question, 'index' => $index + 1])
                @empty
                    <p class="text-muted small mt-3 mb-0">No questions yet. Add some below.</p>
                @endforelse
            </div>

            <!-- ===== Bulk Add Questions Area ===== -->
            <div class="mt-3 pt-3 border-top">
                <h6 class="fw-bold small text-muted mb-2">
                    <i class="fa fa-plus-circle me-1"></i> Add New Questions
                </h6>

                <div id="newQuestionRows-{{ $quiz->id }}"></div>

                <div class="d-flex gap-2 mt-2">
                    <button type="button" class="btn btn-outline-purple btn-sm rounded-pill px-3"
                        onclick="addQuestionRow({{ $quiz->id }})">
                        <i class="fa fa-plus me-1"></i> Add Another Question
                    </button>
                    <button type="button" class="btn btn-gradient-submit btn-sm rounded-pill px-3"
                        onclick="saveAllQuestions({{ $quiz->id }}, this)">
                        <i class="fa fa-save me-1"></i> Save Questions
                    </button>
                </div>
            </div>

        </div>
    </div>
</div>