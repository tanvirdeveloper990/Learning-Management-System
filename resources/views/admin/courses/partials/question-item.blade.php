<div class="module-row question-row" data-id="{{ $question->id }}">
    <div class="d-flex align-items-start gap-2 flex-grow-1">
        <i class="fa fa-grip-vertical drag-handle question-drag-handle mt-1"></i>
        <div class="flex-grow-1">
            @if ($question->type === 'file')
                <div class="fw-semibold small mb-2">
                    <span class="text-muted">Q{{ $index }}.</span>
                    <span class="access-badge access-filetype"><i class="fa fa-file-arrow-up me-1"></i>File Based</span>
                    <span class="text-muted fw-normal ms-1">{{ $question->files->count() }} file(s)</span>
                </div>

                @if ($question->question)
                    <div class="qfile-note-box mb-2"><i class="fa fa-note-sticky me-1 text-info"></i>{{ $question->question }}</div>
                @endif

                <div class="qfile-list mt-0">
                    @foreach ($question->files as $file)
                        @php [$icon, $color] = file_type_icon($file->extension()); @endphp
                        <div class="qfile-item">
                            <i class="fa {{ $icon }} qf-icon" style="color: {{ $color }}"></i>
                            <a class="qf-name" href="{{ route('admin.quiz-question-files.view', $file->id) }}" target="_blank">{{ $file->original_name }}</a>
                            <span class="qf-size">{{ $file->humanSize() }}</span>
                        </div>
                    @endforeach
                </div>
            @else
            <div class="fw-semibold small">
                <span class="text-muted">Q{{ $index }}.</span> {{ $question->question }}
            </div>
            @endif

            <div class="mt-2">
                @if ($question->type === 'file')
                    {{-- উপরে দেখানো হয়েছে --}}
                @elseif ($question->type === 'mcq')
                    <span class="access-badge access-paid">MCQ</span>
                    <ul class="quiz-option-list mt-2 mb-0">
                        @foreach ($question->options as $option)
                            <li class="{{ $option->is_correct ? 'correct-option' : '' }}">
                                @if ($option->is_correct)
                                    <i class="fa fa-check-circle"></i>
                                @else
                                    <i class="fa fa-circle-notch"></i>
                                @endif
                                {{ $option->option_text }}
                            </li>
                        @endforeach
                    </ul>
                @else
                    <span class="access-badge access-free">Written</span>
                    <div class="text-muted small mt-2">
                        <strong>Correct Answer:</strong> {{ $question->answer_text }}
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div class="d-flex gap-1">
        {{-- ✅ NEW: Edit button — question->options relation age theke eager loaded ase
             (CourseManageController e 'quizzes.questions.options' load kora hoy),
             tai shorashori @json($question) korle options soho pura object JS e chole jabe --}}
        <button type="button" class="icon-btn icon-btn-edit" title="Edit Question"
            onclick='openEditQuestionModal(@json($question))'>
            <i class="fa fa-pen"></i>
        </button>
        <button type="button" class="icon-btn icon-btn-delete" title="Delete Question" onclick="deleteQuestion({{ $question->id }})">
            <i class="fa fa-trash"></i>
        </button>
    </div>
</div>