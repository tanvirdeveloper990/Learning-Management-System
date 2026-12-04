@extends('user.layouts.app')

@section('title', $quiz->title)

@section('content')

<div class="container mx-auto px-4 py-6 max-w-2xl" id="quizWrap" oncontextmenu="return false;">

    <!-- Timer + Progress -->
    <div class="bg-white rounded-2xl shadow p-4 mb-4 flex items-center justify-between">
        <div>
            <h2 class="font-bold text-gray-800">{{ $quiz->title }}</h2>
            <p class="text-xs text-gray-400">Question <span id="qCurrentNum">1</span> / {{ $totalQuestions }}</p>
        </div>
        <div class="text-right">
            <div class="text-2xl font-black text-red-500" id="timerDisplay">--:--</div>
            <div class="text-xs text-gray-400">Time Remaining</div>
        </div>
    </div>

    <!-- Progress bar -->
    <div class="w-full bg-gray-200 rounded-full h-2 mb-6">
        <div id="progressBar" class="bg-indigo-600 h-2 rounded-full transition-all" style="width:0%"></div>
    </div>

    <!-- Question Card -->
    <div class="bg-white rounded-2xl shadow p-6 min-h-[300px]" id="questionCard">
        <p class="text-gray-400 text-center py-20"><i class="fas fa-spinner fa-spin fa-2x"></i></p>
    </div>

    <div class="flex justify-end mt-4">
        <button id="nextBtn" onclick="submitAndNext()" class="px-6 py-2.5 rounded-xl bg-indigo-600 text-white font-semibold hover:bg-indigo-700 disabled:opacity-50" disabled>
            Next <i class="fas fa-arrow-right ml-1"></i>
        </button>
    </div>

</div>

@endsection

@section('scripts')
<script>
    const attemptId   = {{ $attempt->id }};
    const totalQuestions = {{ $totalQuestions }};
    const csrfToken   = '{{ csrf_token() }}';

    let currentIndex = 0;
    let currentQuestionId = null;
    let selectedOptionId = null;
    let timerInterval = null;
    let remainingSeconds = {{ $remainingSeconds }};

    // ===== Basic deterrent: right-click, devtools shortcut, text-select off =====
    document.addEventListener('contextmenu', e => e.preventDefault());
    document.addEventListener('keydown', function (e) {
        if (e.key === 'F12') e.preventDefault();
        if (e.ctrlKey && e.shiftKey && ['I','J','C'].includes(e.key)) e.preventDefault();
        if (e.ctrlKey && e.key === 'u') e.preventDefault();
    });
    document.body.style.userSelect = 'none';

    function startTimer() {
        updateTimerDisplay();
        timerInterval = setInterval(() => {
            remainingSeconds--;
            updateTimerDisplay();
            if (remainingSeconds <= 0) {
                clearInterval(timerInterval);
                forceFinish();
            }
        }, 1000);
    }

    function updateTimerDisplay() {
        const m = Math.floor(remainingSeconds / 60);
        const s = remainingSeconds % 60;
        document.getElementById('timerDisplay').textContent =
            String(m).padStart(2, '0') + ':' + String(s).padStart(2, '0');
    }

    function loadQuestion(index) {
        document.getElementById('questionCard').innerHTML = '<p class="text-gray-400 text-center py-20"><i class="fas fa-spinner fa-spin fa-2x"></i></p>';
        document.getElementById('nextBtn').disabled = true;

        fetch(`/my-courses/quiz/attempt/${attemptId}/question/${index}`, {
            headers: { 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' }
        })
        .then(res => res.json())
        .then(data => {
            if (data.finished) {
                forceFinish();
                return;
            }

            currentQuestionId = data.question_id;
            selectedOptionId = data.selected_option_id;
            document.getElementById('qCurrentNum').textContent = data.index + 1;
            document.getElementById('progressBar').style.width = ((data.index) / data.total * 100) + '%';

            let html = `<h3 class="font-semibold text-gray-800 text-lg mb-5">${data.question_text}</h3>`;

            if (data.type === 'mcq') {
                html += '<div class="space-y-3">';
                data.options.forEach(opt => {
                    const checked = (opt.id === data.selected_option_id) ? 'checked' : '';
                    html += `
                        <label class="flex items-center gap-3 border rounded-xl p-3 cursor-pointer hover:bg-indigo-50 option-label">
                            <input type="radio" name="mcqOption" value="${opt.id}" ${checked} onchange="selectOption(${opt.id})" class="w-4 h-4 text-indigo-600">
                            <span>${opt.text}</span>
                        </label>`;
                });
                html += '</div>';
            } else {
                html += `<textarea id="textAnswerInput" rows="4" class="w-full border rounded-xl p-3" placeholder="আপনার উত্তর লিখুন..." oninput="selectedOptionId = 'text'">${data.text_answer ?? ''}</textarea>`;
            }

            document.getElementById('questionCard').innerHTML = html;
            document.getElementById('nextBtn').disabled = false;
            document.getElementById('nextBtn').innerHTML = (data.index + 1 >= data.total)
                ? 'Submit Quiz <i class="fas fa-check ml-1"></i>'
                : 'Next <i class="fas fa-arrow-right ml-1"></i>';
        });
    }

    function selectOption(id) {
        selectedOptionId = id;
    }

    function submitAndNext() {
        const payload = { question_id: currentQuestionId };
        const textInput = document.getElementById('textAnswerInput');

        if (textInput) {
            payload.text_answer = textInput.value.trim();
        } else if (selectedOptionId) {
            payload.option_id = selectedOptionId;
        }

        fetch(`/my-courses/quiz/attempt/${attemptId}/answer`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' },
            body: JSON.stringify(payload),
        })
        .then(res => res.json())
        .then(data => {
            if (data.finished) {
                forceFinish();
                return;
            }
            currentIndex++;
            selectedOptionId = null;
            if (currentIndex >= totalQuestions) {
                forceFinish();
            } else {
                loadQuestion(currentIndex);
            }
        });
    }

    function forceFinish() {
        clearInterval(timerInterval);
        fetch(`/my-courses/quiz/attempt/${attemptId}/finish`, {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' },
        })
        .then(res => res.json())
        .then(data => {
            window.location.href = data.redirect;
        });
    }

    startTimer();
    loadQuestion(0);
</script>
@endsection