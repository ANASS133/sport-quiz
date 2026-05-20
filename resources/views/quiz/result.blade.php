@php
    $score = (int) round($result->score_percentage);
    $wrongAnswers = max(0, $result->total_questions - $result->correct_answers);
    $passed = $score >= 50;
    $timeTaken = $result->time_taken_seconds
        ? gmdate($result->time_taken_seconds >= 3600 ? 'H:i:s' : 'i:s', $result->time_taken_seconds)
        : 'N/A';
    $performance = match (true) {
        $score < 50 => 'Rookie',
        $score < 75 => 'Solid Player',
        $score < 90 => 'All-Star',
        default => 'Legend',
    };
    $performanceClasses = match ($performance) {
        'Rookie' => 'bg-red-50 text-red-700 ring-red-200',
        'Solid Player' => 'bg-blue-50 text-blue-700 ring-blue-200',
        'All-Star' => 'bg-yellow-50 text-yellow-700 ring-yellow-200',
        default => 'bg-green-50 text-green-700 ring-green-200',
    };
    $ringColor = match ($result->category?->slug) {
        'football' => '#16a34a',
        'basketball' => '#f97316',
        'tennis' => '#84cc16',
        'formula-1' => '#dc2626',
        'olympics' => '#2563eb',
        default => '#4f46e5',
    };
@endphp

<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <span class="flex h-10 w-10 items-center justify-center rounded-lg text-2xl ring-1 {{ $categoryTheme['badge'] }}">
                <i class="{{ $categoryTheme['icon'] }}" aria-hidden="true"></i>
            </span>
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    {{ __('Quiz Results') }} - {{ $result->category?->name ?? __('Mixed Quiz') }}
                </h2>
                <p class="text-sm text-gray-500">Completed {{ $result->created_at?->format('M j, Y g:i A') }}</p>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="rounded-lg border border-gray-200 bg-white shadow-sm">
                <div class="grid gap-8 p-6 lg:grid-cols-[280px,1fr] lg:items-center">
                    <div class="flex flex-col items-center text-center">
                        <div class="relative mb-5 flex h-12 w-12 items-center justify-center">
                            <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-green-300 opacity-60"></span>
                            <span class="relative inline-flex h-12 w-12 items-center justify-center rounded-full bg-green-600 text-white shadow-sm">
                                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                </svg>
                            </span>
                        </div>

                        <div class="relative flex h-40 w-40 items-center justify-center rounded-full"
                             data-score-ring
                             data-score="{{ $score }}"
                             data-ring-color="{{ $ringColor }}"
                             style="background: conic-gradient({{ $ringColor }} 0deg, #e5e7eb 0deg);">
                            <div class="flex h-32 w-32 flex-col items-center justify-center rounded-full bg-white shadow-inner">
                                <span class="text-4xl font-bold text-gray-900" data-score-count>{{ $score }}%</span>
                                <span class="mt-1 text-xs font-semibold uppercase tracking-wide text-gray-500">Score</span>
                            </div>
                        </div>

                        <span class="mt-5 inline-flex rounded-full px-4 py-2 text-sm font-semibold ring-1 {{ $performanceClasses }}">
                            {{ $performance }}
                        </span>
                    </div>

                    <div>
                        <div class="mb-6">
                            <p class="text-sm font-medium uppercase tracking-wide text-gray-500">Final result</p>
                            <h3 class="mt-2 text-2xl font-bold text-gray-900">
                                @if ($passed)
                                    {{ __('Strong finish. Keep building your streak.') }}
                                @else
                                    {{ __('Good attempt. Review the misses and try again.') }}
                                @endif
                            </h3>
                            <p class="mt-2 text-sm text-gray-500">A passing score is 50% or above.</p>
                        </div>

                        <div class="h-3 overflow-hidden rounded-full bg-gray-100">
                            <div class="h-full rounded-full transition-all duration-700 ease-out {{ $categoryTheme['progress'] }}"
                                 data-progress-bar
                                 data-progress="{{ $score }}"
                                 style="width: 0%"></div>
                        </div>

                        <div class="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
                            <div class="rounded-lg border border-gray-200 bg-white p-5 shadow-sm transition-all duration-200 hover:-translate-y-0.5 hover:shadow-md">
                                <p class="text-2xl font-bold text-gray-900">{{ $result->correct_answers }}</p>
                                <p class="mt-1 text-xs font-semibold uppercase tracking-wide text-gray-500">Correct answers</p>
                            </div>
                            <div class="rounded-lg border border-gray-200 bg-white p-5 shadow-sm transition-all duration-200 hover:-translate-y-0.5 hover:shadow-md">
                                <p class="text-2xl font-bold text-gray-900">{{ $wrongAnswers }}</p>
                                <p class="mt-1 text-xs font-semibold uppercase tracking-wide text-gray-500">Wrong answers</p>
                            </div>
                            <div class="rounded-lg border border-gray-200 bg-white p-5 shadow-sm transition-all duration-200 hover:-translate-y-0.5 hover:shadow-md">
                                <p class="text-2xl font-bold text-gray-900">{{ $timeTaken }}</p>
                                <p class="mt-1 text-xs font-semibold uppercase tracking-wide text-gray-500">Time taken</p>
                            </div>
                            <div class="rounded-lg border border-gray-200 bg-white p-5 shadow-sm transition-all duration-200 hover:-translate-y-0.5 hover:shadow-md">
                                <p class="text-2xl font-bold text-gray-900">{{ $score }}%</p>
                                <p class="mt-1 text-xs font-semibold uppercase tracking-wide text-gray-500">Accuracy</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="rounded-lg border border-gray-200 bg-white shadow-sm">
                <div class="p-6">
                    <h3 class="text-lg font-semibold text-gray-800 mb-5">Question Breakdown</h3>

                    <div class="space-y-3">
                        @foreach ($breakdown as $item)
                            <div class="rounded-lg border p-4 shadow-sm transition-all duration-200 hover:-translate-y-0.5 hover:shadow-md {{ $item['is_correct'] ? 'border-green-200 bg-green-50' : 'border-red-200 bg-red-50' }}">
                                <div class="flex items-start gap-3">
                                    <span class="flex-shrink-0 mt-0.5">
                                        @if ($item['is_correct'])
                                            <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                            </svg>
                                        @else
                                            <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                            </svg>
                                        @endif
                                    </span>

                                    <div class="flex-1 min-w-0">
                                        <p class="text-sm font-medium {{ $item['is_correct'] ? 'text-green-800' : 'text-red-800' }}">
                                            {{ $item['question_text'] }}
                                        </p>
                                        <p class="text-xs mt-1 {{ $item['is_correct'] ? 'text-green-700' : 'text-red-700' }}">
                                            <span class="font-medium">Your answer:</span> {{ $item['your_answer'] }}
                                        </p>
                                        @if (! $item['is_correct'])
                                            <p class="text-xs mt-0.5 text-green-700">
                                                <span class="font-medium">Correct answer:</span> {{ $item['correct_answer'] }}
                                            </p>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="flex flex-col sm:flex-row gap-3 justify-center">
                @if ($result->category)
                    <a href="{{ route('quiz.show', $result->category) }}">
                        <x-secondary-button>
                            {{ __('Retry This Quiz') }}
                        </x-secondary-button>
                    </a>
                @endif
                <a href="{{ route('dashboard') }}">
                    <x-primary-button>
                        {{ __('Back to Dashboard') }}
                    </x-primary-button>
                </a>
            </div>
        </div>
    </div>

    <script>
        const scoreRing = document.querySelector('[data-score-ring]');
        const scoreCount = document.querySelector('[data-score-count]');
        const progressBars = document.querySelectorAll('[data-progress-bar]');

        if (scoreRing && scoreCount) {
            const target = Number(scoreRing.dataset.score || 0);
            const ringColor = scoreRing.dataset.ringColor || '#4f46e5';
            const duration = 900;
            const startTime = performance.now();

            function animateScore(now) {
                const progress = Math.min((now - startTime) / duration, 1);
                const current = Math.round(target * progress);
                const degrees = current * 3.6;

                scoreCount.textContent = current + '%';
                scoreRing.style.background = `conic-gradient(${ringColor} ${degrees}deg, #e5e7eb 0deg)`;

                if (progress < 1) {
                    requestAnimationFrame(animateScore);
                }
            }

            scoreCount.textContent = '0%';
            requestAnimationFrame(animateScore);
        }

        progressBars.forEach((bar) => {
            requestAnimationFrame(() => {
                bar.style.width = `${Number(bar.dataset.progress || 0)}%`;
            });
        });
    </script>
</x-app-layout>
