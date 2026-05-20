<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreQuestionRequest;
use App\Http\Requests\Admin\UpdateQuestionRequest;
use App\Models\Answer;
use App\Models\Category;
use App\Models\Question;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class QuestionController extends Controller
{
    public function index(Category $category): View
    {
        $questions = $category->questions()
            ->withCount('answers')
            ->orderByDesc('id')
            ->paginate(15);

        return view('admin.questions.index', compact('category', 'questions'));
    }

    public function create(Category $category): View
    {
        return view('admin.questions.create', compact('category'));
    }

    public function store(StoreQuestionRequest $request, Category $category): RedirectResponse
    {
        $data = $request->validated();

        DB::transaction(function () use ($category, $data) {
            $question = $category->questions()->create([
                'question_text' => $data['question_text'],
                'difficulty'    => $data['difficulty'],
            ]);

            foreach ($data['answers'] as $i => $text) {
                Answer::create([
                    'question_id' => $question->id,
                    'answer_text' => $text,
                    'is_correct'  => (int) $data['correct'] === $i,
                ]);
            }
        });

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
}
