<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div class="flex items-center gap-3">
                <span class="flex h-10 w-10 items-center justify-center rounded-lg text-2xl ring-1 {{ $categoryTheme['badge'] }}">
                    <i class="{{ $categoryTheme['icon'] }}" aria-hidden="true"></i>
                </span>
                <div>
                    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                        {{ $category->name }} Quiz
                    </h2>
                    <p class="text-sm text-gray-500">{{ $category->description }}</p>
                </div>
            </div>
            <span id="timer" class="self-start rounded-full bg-white px-3 py-1 text-sm font-mono text-gray-600 shadow-sm ring-1 ring-gray-200 sm:self-auto">
                {{ ($timeLimitSeconds ?? 0) > 0 ? gmdate($timeLimitSeconds >= 3600 ? 'H:i:s' : 'i:s', $timeLimitSeconds) : '00:00' }}
            </span>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if ($errors->any())
                <div class="rounded-lg border border-red-200 bg-red-50 text-red-700 shadow-sm">
                    <div class="p-4">
                        <p class="font-medium mb-1 text-sm">Please correct the following:</p>
                        <ul class="list-disc list-inside text-sm space-y-0.5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endif

            @if ($questions->isEmpty())
                <div class="rounded-lg border border-gray-200 bg-white shadow-sm">
                    <div class="p-8 text-center text-gray-500">
                        <p class="text-lg font-medium text-gray-800">No questions available for this category yet.</p>
                        <p class="mt-2 text-sm">Add questions in the database, then come back to start this quiz.</p>
                    </div>
                </div>
            @else
                <div class="rounded-lg border border-gray-200 bg-white shadow-sm">
                    <div class="p-6">
                        <div class="flex items-center justify-between text-sm">
                            <span class="font-medium text-gray-700">
                                Question <span id="current-question-number">1</span> of {{ $questions->count() }}
                            </span>
                            <span class="rounded-full px-3 py-1 text-xs font-semibold ring-1 {{ $categoryTheme['soft'] }}">
                                {{ $questions->count() }} questions
                            </span>
                        </div>
                        <div class="mt-4 h-2 overflow-hidden rounded-full bg-gray-100">
                            <div id="quiz-progress"
                                 class="h-full rounded-full transition-all duration-500 ease-out {{ $categoryTheme['progress'] }}"
                                 style="width: {{ 100 / max($questions->count(), 1) }}%"></div>
                        </div>
                    </div>
                </div>

                <form method="POST" action="{{ route('quiz.process', $category) }}" id="quiz-form">
                    @csrf

                    <div class="space-y-6">
                        @foreach ($questions as $index => $question)
                            <section class="quiz-question {{ $index === 0 ? '' : 'hidden' }}"
                                     data-question-index="{{ $index }}">
                                <div class="rounded-lg border border-gray-200 bg-white shadow-sm transition-all duration-200">
                                    <div class="p-6">
                                        <div class="flex items-start gap-4 mb-6">
                                            <span class="flex h-9 w-9 flex-shrink-0 items-center justify-center rounded-full bg-gray-900 text-sm font-semibold text-white">
                                                {{ $index + 1 }}
                                            </span>
                                            <div class="min-w-0 flex-1">
                                                <p class="text-lg font-semibold leading-relaxed text-gray-900">
                                                    {{ $question->question_text }}
                                                </p>
                                                <span class="mt-2 inline-flex rounded-full px-2.5 py-1 text-xs font-semibold uppercase tracking-wide
                                                    {{ $question->difficulty === 'easy' ? 'bg-green-100 text-green-700' : '' }}
                                                    {{ $question->difficulty === 'medium' ? 'bg-yellow-100 text-yellow-700' : '' }}
                                                    {{ $question->difficulty === 'hard' ? 'bg-red-100 text-red-700' : '' }}">
                                                    {{ $question->difficulty }}
                                                </span>
                                            </div>
                                        </div>

                                        <div class="space-y-3">
                                            @foreach ($question->answers->values() as $answerIndex => $answer)
                                                <label class="answer-option group flex cursor-pointer items-center gap-4 rounded-lg border border-gray-200 bg-white p-4 shadow-sm transition-all duration-150 hover:-translate-y-0.5 hover:border-indigo-300 hover:bg-indigo-50 hover:shadow-md active:scale-[0.99]"
                                                       data-answer-index="{{ $answerIndex + 1 }}">
                                                    <input type="radio"
                                                           name="answers[{{ $question->id }}]"
                                                           value="{{ $answer->id }}"
                                                           class="sr-only answer-input">
                                                    <span class="flex h-8 w-8 flex-shrink-0 items-center justify-center rounded-full border border-gray-300 bg-gray-50 text-sm font-semibold text-gray-600 transition-colors group-hover:border-indigo-300 group-hover:text-indigo-700">
                                                        {{ $answerIndex + 1 }}
                                                    </span>
                                                    <span class="text-sm font-medium text-gray-700">
                                                        {{ $answer->answer_text }}
                                                    </span>
                                                </label>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            </section>
                        @endforeach
                    </div>

                    <p id="quiz-selection-error" class="mt-4 hidden rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                        Please select an answer before continuing.
                    </p>

                    <div class="mt-8 flex items-center justify-between gap-3">
                        <x-secondary-button id="previous-question" type="button">
                            {{ __('Previous') }}
                        </x-secondary-button>

                        <div class="flex items-center gap-3">
                            <x-secondary-button id="next-question" type="button">
                                {{ __('Next question') }}
                            </x-secondary-button>
                            <x-primary-button id="submit-quiz" class="hidden">
                                {{ __('Submit Quiz') }}
                            </x-primary-button>
                        </div>
                    </div>
                </form>
            @endif
        </div>
    </div>

    @if ($questions->isNotEmpty())
        <script>
            const quizStartTime = Date.now();
            const timeLimitSeconds = @json($timeLimitSeconds ?? 0);
            const timerEl = document.getElementById('timer');
            const form = document.getElementById('quiz-form');
            const questionCards = Array.from(document.querySelectorAll('.quiz-question'));
            const answerInputs = Array.from(document.querySelectorAll('.answer-input'));
            const progressEl = document.getElementById('quiz-progress');
            const currentQuestionNumberEl = document.getElementById('current-question-number');
            const previousButton = document.getElementById('previous-question');
            const nextButton = document.getElementById('next-question');
            const submitButton = document.getElementById('submit-quiz');
            const selectionError = document.getElementById('quiz-selection-error');
            let currentIndex = 0;

            function formatDuration(totalSeconds) {
                const hours = Math.floor(totalSeconds / 3600);
                const mins = String(Math.floor((totalSeconds % 3600) / 60)).padStart(2, '0');
                const secs = String(totalSeconds % 60).padStart(2, '0');

                return hours > 0 ? String(hours).padStart(2, '0') + ':' + mins + ':' + secs : mins + ':' + secs;
            }

            function setElapsedInput(seconds) {
                let input = form.querySelector('input[name="time_taken_seconds"]');

                if (! input) {
                    input = document.createElement('input');
                    input.type = 'hidden';
                    input.name = 'time_taken_seconds';
                    form.appendChild(input);
                }

                input.value = seconds;
            }

            function updateTimer() {
                const elapsed = Math.floor((Date.now() - quizStartTime) / 1000);

                if (timeLimitSeconds > 0) {
                    const remaining = Math.max(timeLimitSeconds - elapsed, 0);
                    timerEl.textContent = formatDuration(remaining);

                    if (remaining === 0) {
                        clearInterval(timerInterval);
                        form.dataset.timeExpired = '1';
                        setElapsedInput(timeLimitSeconds);
                        form.submit();
                    }

                    return;
                }

                timerEl.textContent = formatDuration(elapsed);
            }

            const timerInterval = setInterval(updateTimer, 1000);
            updateTimer();

            function currentCard() {
                return questionCards[currentIndex];
            }

            function currentQuestionAnswered() {
                return Boolean(currentCard().querySelector('.answer-input:checked'));
            }

            function syncAnswerStates() {
                document.querySelectorAll('.answer-option').forEach((option) => {
                    const input = option.querySelector('.answer-input');
                    const numberBadge = option.querySelector('span');
                    const selected = input.checked;

                    option.classList.toggle('border-indigo-500', selected);
                    option.classList.toggle('bg-indigo-50', selected);
                    option.classList.toggle('shadow-md', selected);
                    option.classList.toggle('ring-2', selected);
                    option.classList.toggle('ring-indigo-100', selected);
                    numberBadge.classList.toggle('border-indigo-500', selected);
                    numberBadge.classList.toggle('bg-indigo-600', selected);
                    numberBadge.classList.toggle('text-white', selected);
                });
            }

            function showQuestion(index) {
                currentIndex = index;

                questionCards.forEach((card, cardIndex) => {
                    card.classList.toggle('hidden', cardIndex !== currentIndex);
                });

                const progress = ((currentIndex + 1) / questionCards.length) * 100;
                progressEl.style.width = progress + '%';
                currentQuestionNumberEl.textContent = String(currentIndex + 1);
                previousButton.disabled = currentIndex === 0;
                nextButton.classList.toggle('hidden', currentIndex === questionCards.length - 1);
                submitButton.classList.toggle('hidden', currentIndex !== questionCards.length - 1);
                selectionError.classList.add('hidden');
            }

            answerInputs.forEach((input) => {
                input.addEventListener('change', syncAnswerStates);
            });

            nextButton.addEventListener('click', () => {
                if (! currentQuestionAnswered()) {
                    selectionError.classList.remove('hidden');
                    return;
                }

                showQuestion(Math.min(currentIndex + 1, questionCards.length - 1));
            });

            previousButton.addEventListener('click', () => {
                showQuestion(Math.max(currentIndex - 1, 0));
            });

            document.addEventListener('keydown', (event) => {
                if (event.altKey || event.ctrlKey || event.metaKey || event.shiftKey) {
                    return;
                }

                if (! ['1', '2', '3', '4'].includes(event.key)) {
                    return;
                }

                const option = currentCard().querySelector(`[data-answer-index="${event.key}"] .answer-input`);

                if (option) {
                    option.checked = true;
                    option.dispatchEvent(new Event('change', { bubbles: true }));
                }
            });

            form.addEventListener('submit', function (event) {
                if (this.dataset.timeExpired !== '1' && ! currentQuestionAnswered()) {
                    event.preventDefault();
                    selectionError.classList.remove('hidden');
                    return;
                }

                const elapsed = Math.floor((Date.now() - quizStartTime) / 1000);
                setElapsedInput(timeLimitSeconds > 0 ? Math.min(elapsed, timeLimitSeconds) : elapsed);
            });

            showQuestion(0);
        </script>
    @endif
</x-app-layout>
