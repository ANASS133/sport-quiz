@php
    $question = $question ?? null;
    $defaultAnswers = ['', '', '', ''];
    $correctIndex = 0;

    if ($question && $question->exists) {
        $answers = $question->answers->values();
        foreach ($answers as $i => $a) {
            $defaultAnswers[$i] = $a->answer_text;
            if ($a->is_correct) {
                $correctIndex = $i;
            }
        }
    }
@endphp

<div class="space-y-4">
    <div>
        <label for="question_text" class="block text-sm font-medium text-gray-700">Question</label>
        <textarea name="question_text" id="question_text" rows="2" required
                  class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('question_text', $question?->question_text) }}</textarea>
        @error('question_text') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="difficulty" class="block text-sm font-medium text-gray-700">Difficulty</label>
        <select name="difficulty" id="difficulty" required
                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
            @foreach (['easy', 'medium', 'hard'] as $level)
                <option value="{{ $level }}" @selected(old('difficulty', $question?->difficulty) === $level)>
                    {{ ucfirst($level) }}
                </option>
            @endforeach
        </select>
        @error('difficulty') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <p class="block text-sm font-medium text-gray-700 mb-2">
            Answers <span class="text-gray-400">(pick the radio for the correct one)</span>
        </p>
        @error('answers') <p class="mb-2 text-sm text-red-600">{{ $message }}</p> @enderror
        @error('correct') <p class="mb-2 text-sm text-red-600">{{ $message }}</p> @enderror

        <div class="space-y-2">
            @for ($i = 0; $i < 4; $i++)
                <div class="flex items-center gap-2">
                    <input type="radio" name="correct" value="{{ $i }}" id="correct_{{ $i }}"
                           @checked((int) old('correct', $correctIndex) === $i)
                           class="text-indigo-600 focus:ring-indigo-500" />
                    <input type="text" name="answers[{{ $i }}]" required
                           value="{{ old('answers.'.$i, $defaultAnswers[$i]) }}"
                           placeholder="Answer #{{ $i + 1 }}"
                           class="flex-1 rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" />
                </div>
                @error('answers.'.$i) <p class="text-sm text-red-600">{{ $message }}</p> @enderror
            @endfor
        </div>
    </div>
</div>
