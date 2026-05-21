<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Question;
use App\Models\QuizResult;
use App\Models\User;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $stats = [
            'users' => User::count(),
            'categories' => Category::count(),
            'questions' => Question::count(),
            'quiz_results' => QuizResult::count(),
            'average_score' => (int) round(QuizResult::avg('score_percentage') ?? 0),
        ];

        $recentResults = QuizResult::with(['user:id,name,email', 'category:id,name'])
            ->latest('completed_at')
            ->limit(5)
            ->get();

        $popularCategories = Category::withCount('quizResults')
            ->orderByDesc('quiz_results_count')
            ->orderBy('name')
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact(
            'stats',
            'recentResults',
            'popularCategories',
        ));
    }
}
