@extends('layouts.app')

@section('title', $category->name . ' — Sport Quiz')

@section('content')
<div class="mb-8">
    <a href="{{ url('/') }}" class="text-sm text-gray-500 hover:text-gray-300 transition-colors">&larr; Back to categories</a>
</div>

<div class="mb-8">
    <h1 class="text-3xl font-bold">{{ $category->name }} Quiz</h1>
    <p class="text-gray-400 mt-1">{{ $category->description }}</p>
    <div class="flex items-center gap-4 mt-3 text-sm text-gray-500">
        <span>{{ count($questions) }} questions</span>
        <span id="timer" class="text-indigo-400 font-mono">00:00</span>
    </div>
</div>

<form method="POST" action="{{ url('/quiz/' . $category->slug) }}" id="quiz-form">
    @csrf

    <div class="space-y-6">
        @foreach ($questions as $index => $question)
            <div class="p-5 rounded-xl border border-gray-800 bg-gray-900/50">
                <div class="flex items-start gap-3 mb-4">
                    <span class="flex-shrink-0 w-7 h-7 rounded-full bg-indigo-500/20 text-indigo-400 text-sm font-semibold flex items-center justify-center">
                        {{ $index + 1 }}
                    </span>
                    <div>
                        <p class="font-medium text-gray-100">{{ $question->question_text }}</p>
                        <span class="text-xs text-gray-600 mt-1 inline-block uppercase tracking-wider">
                            {{ $question->difficulty }}
                        </span>
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-2 ml-10">
                    @foreach ($question->answers as $answer)
                        <label class="quiz-option flex items-center gap-3 p-3 rounded-lg border border-gray-800 bg-gray-900 hover:border-gray-600 cursor-pointer">
                            <input type="radio"
                                   name="answers[{{ $question->id }}]"
                                   value="{{ $answer->id }}"
                                   class="w-4 h-4 text-indigo-500 focus:ring-indigo-500 focus:ring-offset-gray-900"
                                   required>
                            <span class="text-sm text-gray-300">{{ $answer->answer_text }}</span>
                        </label>
                    @endforeach
                </div>
            </div>
        @endforeach
    </div>

    @if ($errors->any())
        <div class="mt-6 p-4 rounded-lg border border-red-800 bg-red-900/30 text-red-300 text-sm">
            <p class="font-medium mb-1">Please fix the following:</p>
            <ul class="list-disc list-inside">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="mt-8 flex justify-end">
        <button type="submit"
                class="px-8 py-3 bg-indigo-600 hover:bg-indigo-500 text-white font-medium rounded-lg transition-colors text-sm">
            Submit Answers
        </button>
    </div>
</form>

<script>
    // Simple elapsed timer
    const startTime = Date.now();
    const timerEl = document.getElementById('timer');
    setInterval(() => {
        const elapsed = Math.floor((Date.now() - startTime) / 1000);
        const mins = String(Math.floor(elapsed / 60)).padStart(2, '0');
        const secs = String(elapsed % 60).padStart(2, '0');
        timerEl.textContent = mins + ':' + secs;
    }, 1000);

    // Append elapsed time as hidden field on submit
    document.getElementById('quiz-form').addEventListener('submit', function () {
        const elapsed = Math.floor((Date.now() - startTime) / 1000);
        const input = document.createElement('input');
        input.type = 'hidden';
        input.name = 'time_taken_seconds';
        input.value = elapsed;
        this.appendChild(input);
    });
</script>
@endSection
