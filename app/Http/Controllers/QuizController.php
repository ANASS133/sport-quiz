<?php

namespace App\Http\Controllers;

use App\Models\Answer;
use App\Models\Category;
use App\Models\Question;
use App\Models\QuizResult;
use App\Support\SportCategoryThemes;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class QuizController extends Controller
{
    /**
     * Maximum number of questions that can be requested in a single quiz.
     */
    private const MAX_QUESTIONS = 50;

    /**
     * Default number of questions if not specified.
     */
    private const DEFAULT_COUNT = 10;

    /**
     * Fetch a random set of questions, optionally filtered by category.
     *
     * Query params:
     *   - category (string|null): category slug to filter by
     *   - count   (int): number of questions (default: 10, max: 50)
     */
    public function fetchQuestions(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'category' => ['nullable', 'string', 'exists:categories,slug'],
            'count'    => ['nullable', 'integer', 'min:1', 'max:'.self::MAX_QUESTIONS],
        ]);

        $count = (int) ($validated['count'] ?? self::DEFAULT_COUNT);

        $query = Question::with('answers:id,question_id,answer_text');

        if (! empty($validated['category'])) {
            $category = Category::where('slug', $validated['category'])->firstOrFail();
            $query->where('category_id', $category->id);
        }

        $questions = $query->inRandomOrder()->take($count)->get();

        // Strip is_correct from answers so the client can't cheat.
        $questions->each(function (Question $question): void {
            $question->answers->makeHidden('is_correct');
        });

        return response()->json([
            'data' => $questions,
            'meta' => [
                'count'   => $questions->count(),
                'request' => $count,
            ],
        ]);
    }

    /**
     * Submit quiz answers, calculate the score, and persist the result.
     *
     * Expected JSON body:
     * {
     *   "category_slug": "football",
     *   "time_taken_seconds": 120,
     *   "answers": [
     *     { "question_id": 1, "answer_id": 4 },
     *     { "question_id": 2, "answer_id": 7 }
     *   ]
     * }
     */
    public function submitQuiz(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'category_slug'      => ['required', 'string', 'exists:categories,slug'],
            'time_taken_seconds' => ['nullable', 'integer', 'min:0'],
            'answers'            => ['required', 'array', 'min:1'],
            'answers.*.question_id' => ['required', 'integer', 'exists:questions,id'],
            'answers.*.answer_id'   => ['required', 'integer', 'exists:answers,id'],
        ]);

        $category   = Category::where('slug', $validated['category_slug'])->firstOrFail();
        $submitted  = $validated['answers'];
        $totalCount = count($submitted);

        // Ensure all submitted questions belong to the declared category.
        $questionIds = array_column($submitted, 'question_id');
        $actualCategoryIds = Question::whereIn('id', $questionIds)
            ->pluck('category_id', 'id');

        foreach ($questionIds as $qid) {
            if (! isset($actualCategoryIds[$qid]) || $actualCategoryIds[$qid] != $category->id) {
                throw ValidationException::withMessages([
                    'answers' => "Question ID {$qid} does not belong to category '{$category->slug}'.",
                ]);
            }
        }

        // Build a lookup: question_id => submitted answer_id.
        $answerMap = [];
        foreach ($submitted as $entry) {
            $answerMap[(int) $entry['question_id']] = (int) $entry['answer_id'];
        }

        // Fetch correct answer IDs for the submitted questions.
        $correctIds = Answer::whereIn('question_id', $questionIds)
            ->where('is_correct', true)
            ->pluck('id', 'question_id');

        // Count how many submitted answers match the correct ones.
        $score = 0;
        foreach ($answerMap as $qid => $aid) {
            if (isset($correctIds[$qid]) && $correctIds[$qid] == $aid) {
                $score++;
            }
        }

        $percentage = $totalCount > 0
            ? round(($score / $totalCount) * 100, 2)
            : 0;

        $result = DB::transaction(function () use (
            $request, $category, $totalCount, $score, $percentage, $validated
        ): QuizResult {
            return QuizResult::create([
                'user_id'            => $request->user()?->id,
                'category_id'        => $category->id,
                'total_questions'    => $totalCount,
                'correct_answers'    => $score,
                'score_percentage'   => $percentage,
                'time_taken_seconds' => $validated['time_taken_seconds'] ?? null,
                'completed_at'       => now(),
            ]);
        });

        return response()->json([
            'data' => [
                'result_id'        => $result->id,
                'total_questions'  => $totalCount,
                'correct_answers'  => $score,
                'score_percentage' => $percentage,
                'completed_at'     => $result->completed_at,
            ],
        ], 201);
    }

    // -------------------------------------------------------------------
    // Web (Blade) endpoints
    // -------------------------------------------------------------------

    /**
     * Display the quiz category selection page.
     */
    public function quizIndex(): View
    {
        $categories = Category::withCount('questions')
            ->orderBy('name')
            ->get();

        $categoryThemes = SportCategoryThemes::all();

        return view('quiz.index', compact('categories', 'categoryThemes'));
    }

    /**
     * Display the quiz page with random questions for a given category.
     */
    public function showQuiz(Category $category): View
    {
        $questions = Question::where('category_id', $category->id)
            ->with('answers')
            ->inRandomOrder()
            ->take(self::DEFAULT_COUNT)
            ->get();

        $categoryTheme = SportCategoryThemes::for($category);

        return view('quiz.show', compact('category', 'questions', 'categoryTheme'));
    }

    /**
     * Process the submitted quiz form, calculate score, and show results.
     */
    public function processQuiz(Request $request, Category $category): View|RedirectResponse
    {
        // The form sends answers as answers[question_id] => answer_id
        $rawAnswers = $request->input('answers', []);

        if (empty($rawAnswers)) {
            return redirect()->back()->withErrors(['answers' => 'You must answer all questions.']);
        }

        $questionIds = array_keys($rawAnswers);
        $totalCount  = count($questionIds);

        // Ensure all submitted questions belong to this category.
        $actualCategoryIds = Question::whereIn('id', $questionIds)
            ->pluck('category_id', 'id');

        foreach ($questionIds as $qid) {
            if (! isset($actualCategoryIds[$qid]) || $actualCategoryIds[$qid] != $category->id) {
                return redirect()->back()->withErrors([
                    'answers' => "Question ID {$qid} does not belong to '{$category->name}'.",
                ]);
            }
        }

        // Build lookup: question_id => submitted answer_id.
        $answerMap = [];
        foreach ($rawAnswers as $qid => $aid) {
            $answerMap[(int) $qid] = (int) $aid;
        }

        // Fetch correct answer IDs.
        $correctIds = Answer::whereIn('question_id', $questionIds)
            ->where('is_correct', true)
            ->pluck('id', 'question_id');

        // Score.
        $score = 0;
        foreach ($answerMap as $qid => $aid) {
            if (isset($correctIds[$qid]) && $correctIds[$qid] == $aid) {
                $score++;
            }
        }

        $percentage = $totalCount > 0
            ? round(($score / $totalCount) * 100, 2)
            : 0;

        // Build per-question breakdown for the result view.
        $questions = Question::whereIn('id', $questionIds)
            ->with('answers')
            ->get()
            ->keyBy('id');

        $breakdown = [];
        foreach ($answerMap as $qid => $aid) {
            $question = $questions[$qid] ?? null;
            if (! $question) {
                continue;
            }

            $submittedAnswer = $question->answers->firstWhere('id', $aid);
            $correctAnswer   = $question->answers->firstWhere('is_correct', true);
            $isCorrect       = isset($correctIds[$qid]) && $correctIds[$qid] == $aid;

            $breakdown[] = [
                'question_text'  => $question->question_text,
                'your_answer'    => $submittedAnswer?->answer_text ?? 'N/A',
                'correct_answer' => $correctAnswer?->answer_text ?? 'N/A',
                'is_correct'     => $isCorrect,
            ];
        }

        // Persist.
        $result = DB::transaction(function () use (
            $request, $category, $totalCount, $score, $percentage
        ): QuizResult {
            return QuizResult::create([
                'user_id'            => $request->user()?->id,
                'category_id'        => $category->id,
                'total_questions'    => $totalCount,
                'correct_answers'    => $score,
                'score_percentage'   => $percentage,
                'time_taken_seconds' => (int) $request->input('time_taken_seconds', 0),
                'completed_at'       => now(),
            ]);
        });

        $result->load('category');
        $categoryTheme = SportCategoryThemes::for($category);

        return view('quiz.result', compact('result', 'breakdown', 'categoryTheme'));
    }
}
