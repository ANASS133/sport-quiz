<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreQuestionRequest;
use App\Http\Requests\Admin\UpdateQuestionRequest;
use App\Models\Answer;
use App\Models\Category;
use App\Models\Question;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class QuestionController extends Controller
{
    public function index(Request $request, Category $category): View
    {
        $questions = $category->questions()
            ->withCount('answers')
            ->when($request->filled('search'), function ($query) use ($request): void {
                $search = $request->string('search');

                $query->where(function ($query) use ($search): void {
                    $query->where('question_text', 'like', "%{$search}%")
                        ->orWhereHas('answers', fn ($query) => $query->where('answer_text', 'like', "%{$search}%"));
                });
            })
            ->when(
                in_array($request->string('difficulty')->toString(), ['easy', 'medium', 'hard'], true),
                fn ($query) => $query->where('difficulty', $request->string('difficulty')->toString()),
            )
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        return view('admin.questions.index', [
            'category' => $category,
            'questions' => $questions,
            'filters' => $request->only(['search', 'difficulty']),
        ]);
    }

    public function create(Category $category): View
    {
        return view('admin.questions.create', compact('category'));
    }

    public function store(StoreQuestionRequest $request, Category $category): RedirectResponse
    {
        $data = $request->validated();

        $question = $this->createQuestionWithAnswers($category, $data);

        return redirect()
            ->route('admin.categories.questions.index', $category)
            ->with('status', 'Question created.');
    }

    public function edit(Question $question): View
    {
        $question->load('answers', 'category');

        return view('admin.questions.edit', compact('question'));
    }

    public function update(UpdateQuestionRequest $request, Question $question): RedirectResponse
    {
        $data = $request->validated();

        DB::transaction(function () use ($question, $data) {
            $question->update([
                'question_text' => $data['question_text'],
                'difficulty'    => $data['difficulty'],
            ]);

            $question->answers()->delete();

            foreach ($data['answers'] as $i => $text) {
                Answer::create([
                    'question_id' => $question->id,
                    'answer_text' => $text,
                    'is_correct'  => (int) $data['correct'] === $i,
                ]);
            }
        });

        return redirect()
            ->route('admin.categories.questions.index', $question->category_id)
            ->with('status', 'Question updated.');
    }

    public function destroy(Question $question): RedirectResponse
    {
        $categoryId = $question->category_id;

        $question->delete();

        return redirect()
            ->route('admin.categories.questions.index', $categoryId)
            ->with('status', 'Question deleted.');
    }

    public function bulkDestroy(Request $request, Category $category): RedirectResponse
    {
        $validated = $request->validate([
            'question_ids' => ['required', 'array', 'min:1'],
            'question_ids.*' => ['integer', 'exists:questions,id'],
        ]);

        $questionIds = $category->questions()
            ->whereIn('id', $validated['question_ids'])
            ->pluck('id');

        $count = $questionIds->count();

        if ($count === 0) {
            return back()->with('status', 'No matching questions were selected.');
        }

        Question::whereIn('id', $questionIds)->delete();

        return back()->with('status', "{$count} questions deleted.");
    }

    public function import(Request $request, Category $category): RedirectResponse
    {
        $validated = $request->validate([
            'import_file' => ['required', 'file', 'max:5120'],
        ]);

        $file = $validated['import_file'];
        $extension = strtolower($file->getClientOriginalExtension());
        $rows = $extension === 'json'
            ? $this->parseJsonImport($file->getRealPath())
            : $this->parseCsvImport($file->getRealPath());

        $imported = 0;
        $errors = [];

        foreach ($rows as $index => $row) {
            $data = $this->normalizeImportRow($row);

            $validator = Validator::make($data, [
                'question_text' => ['required', 'string', 'max:1000'],
                'difficulty' => ['required', 'in:easy,medium,hard'],
                'answers' => ['required', 'array', 'size:4'],
                'answers.*' => ['required', 'string', 'max:500'],
                'correct' => ['required', 'integer', 'between:0,3'],
            ]);

            if ($validator->fails()) {
                $errors[] = 'Row '.($index + 1).': '.$validator->errors()->first();
                continue;
            }

            $this->createQuestionWithAnswers($category, $validator->validated());
            $imported++;
        }

        $status = "{$imported} questions imported.";
        if ($errors !== []) {
            $status .= ' Skipped '.count($errors).' row(s): '.implode(' ', array_slice($errors, 0, 3));
        }

        return back()->with('status', $status);
    }

    public function export(Category $category): StreamedResponse
    {
        $filename = $category->slug.'-questions-'.now()->format('Ymd-His').'.csv';

        return response()->streamDownload(function () use ($category): void {
            $handle = fopen('php://output', 'w');

            fputcsv($handle, [
                'question_text',
                'difficulty',
                'answer_1',
                'answer_2',
                'answer_3',
                'answer_4',
                'correct_answer',
            ]);

            $category->questions()
                ->with('answers')
                ->orderBy('id')
                ->chunk(100, function ($questions) use ($handle): void {
                    foreach ($questions as $question) {
                        $answers = $question->answers->values();
                        $correctIndex = $answers->search(fn (Answer $answer): bool => $answer->is_correct);

                        fputcsv($handle, [
                            $question->question_text,
                            $question->difficulty,
                            $answers[0]->answer_text ?? '',
                            $answers[1]->answer_text ?? '',
                            $answers[2]->answer_text ?? '',
                            $answers[3]->answer_text ?? '',
                            $correctIndex === false ? '' : $correctIndex + 1,
                        ]);
                    }
                });

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv',
        ]);
    }

    private function createQuestionWithAnswers(Category $category, array $data): Question
    {
        return DB::transaction(function () use ($category, $data): Question {
            $question = $category->questions()->create([
                'question_text' => $data['question_text'],
                'difficulty' => $data['difficulty'],
            ]);

            foreach ($data['answers'] as $i => $text) {
                Answer::create([
                    'question_id' => $question->id,
                    'answer_text' => $text,
                    'is_correct' => (int) $data['correct'] === $i,
                ]);
            }

            return $question;
        });
    }

    private function parseCsvImport(string $path): array
    {
        $handle = fopen($path, 'r');

        if ($handle === false) {
            return [];
        }

        $headers = fgetcsv($handle);

        if ($headers === false) {
            fclose($handle);

            return [];
        }

        $headers = array_map(
            fn ($header): string => Str::of((string) $header)->lower()->replace([' ', '-'], '_')->toString(),
            $headers,
        );

        $rows = [];

        while (($line = fgetcsv($handle)) !== false) {
            if (count(array_filter($line, fn ($value): bool => trim((string) $value) !== '')) === 0) {
                continue;
            }

            $rows[] = array_combine(
                $headers,
                array_slice(array_pad($line, count($headers), null), 0, count($headers)),
            );
        }

        fclose($handle);

        return $rows;
    }

    private function parseJsonImport(string $path): array
    {
        $decoded = json_decode((string) file_get_contents($path), true);

        if (! is_array($decoded)) {
            return [];
        }

        if (isset($decoded['questions']) && is_array($decoded['questions'])) {
            return $decoded['questions'];
        }

        return array_is_list($decoded) ? $decoded : [$decoded];
    }

    private function normalizeImportRow(array $row): array
    {
        $answers = $row['answers'] ?? null;
        $correctFromAnswer = null;

        if (is_string($answers)) {
            $decodedAnswers = json_decode($answers, true);
            $answers = is_array($decodedAnswers) ? $decodedAnswers : explode('|', $answers);
        }

        if (! is_array($answers)) {
            $answers = [
                $row['answer_1'] ?? $row['answer1'] ?? null,
                $row['answer_2'] ?? $row['answer2'] ?? null,
                $row['answer_3'] ?? $row['answer3'] ?? null,
                $row['answer_4'] ?? $row['answer4'] ?? null,
            ];
        }

        $normalizedAnswers = [];

        foreach (array_values($answers) as $index => $answer) {
            if (is_array($answer)) {
                $isCorrect = (bool) ($answer['correct'] ?? $answer['is_correct'] ?? false);

                if ($isCorrect && $correctFromAnswer === null) {
                    $correctFromAnswer = $index;
                }

                $normalizedAnswers[] = trim((string) ($answer['text'] ?? $answer['answer_text'] ?? ''));

                continue;
            }

            $normalizedAnswers[] = trim((string) $answer);
        }

        $answers = array_slice(array_pad($normalizedAnswers, 4, ''), 0, 4);
        $correct = array_key_exists('correct_index', $row)
            ? $this->normalizeZeroBasedCorrectIndex($row['correct_index'], $answers)
            : $this->normalizeCorrectIndex($row['correct'] ?? $row['correct_answer'] ?? $correctFromAnswer, $answers);

        return [
            'question_text' => trim((string) ($row['question_text'] ?? $row['question'] ?? $row['text'] ?? '')),
            'difficulty' => strtolower(trim((string) ($row['difficulty'] ?? 'medium'))),
            'answers' => $answers,
            'correct' => $correct,
        ];
    }

    private function normalizeZeroBasedCorrectIndex(mixed $value, array $answers): ?int
    {
        if (is_numeric($value)) {
            $number = (int) $value;

            if ($number >= 0 && $number <= 3) {
                return $number;
            }
        }

        return $this->normalizeCorrectIndex($value, $answers);
    }

    private function normalizeCorrectIndex(mixed $value, array $answers): ?int
    {
        if ($value === null || $value === '') {
            return null;
        }

        if (is_numeric($value)) {
            $number = (int) $value;

            if ($number >= 1 && $number <= 4) {
                return $number - 1;
            }

            if ($number >= 0 && $number <= 3) {
                return $number;
            }
        }

        $normalized = Str::of((string) $value)->trim()->lower()->toString();

        foreach ($answers as $index => $answer) {
            if (Str::of($answer)->trim()->lower()->toString() === $normalized) {
                return $index;
            }
        }

        return null;
    }
}
