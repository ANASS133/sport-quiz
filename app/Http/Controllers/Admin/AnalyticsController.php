<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\QuizAnswer;
use App\Models\QuizResult;
use Illuminate\Contracts\View\View;

class AnalyticsController extends Controller
{
    public function __invoke(): View
    {
        $summary = [
            'attempts' => QuizResult::count(),
            'average_score' => (int) round(QuizResult::avg('score_percentage') ?? 0),
            'average_time' => (int) round(QuizResult::avg('time_taken_seconds') ?? 0),
            'perfect_scores' => QuizResult::where('score_percentage', 100)->count(),
        ];

        $popularCategories = Category::withCount('quizResults')
            ->withAvg('quizResults', 'score_percentage')
            ->orderByDesc('quiz_results_count')
            ->orderBy('name')
            ->limit(10)
            ->get();

        $hardestCategories = Category::whereHas('quizResults')
            ->withCount('quizResults')
            ->withAvg('quizResults', 'score_percentage')
            ->orderBy('quiz_results_avg_score_percentage')
            ->limit(10)
            ->get();

        $mostMissedQuestions = QuizAnswer::query()
            ->select('question_id', 'question_text')
            ->selectRaw('COUNT(*) as attempts')
            ->selectRaw('SUM(CASE WHEN is_correct = 0 THEN 1 ELSE 0 END) as misses')
            ->selectRaw('ROUND((SUM(CASE WHEN is_correct = 0 THEN 1 ELSE 0 END) * 100.0) / COUNT(*), 2) as miss_rate')
            ->groupBy('question_id', 'question_text')
            ->orderByDesc('misses')
            ->orderByDesc('miss_rate')
            ->limit(10)
            ->get();

        $scoreBands = [
            '90-100%' => QuizResult::where('score_percentage', '>=', 90)->count(),
            '70-89%' => QuizResult::whereBetween('score_percentage', [70, 89.99])->count(),
            '50-69%' => QuizResult::whereBetween('score_percentage', [50, 69.99])->count(),
            '0-49%' => QuizResult::where('score_percentage', '<', 50)->count(),
        ];

        $recentTrend = QuizResult::query()
            ->selectRaw('DATE(completed_at) as date')
            ->selectRaw('COUNT(*) as attempts')
            ->selectRaw('ROUND(AVG(score_percentage), 2) as average_score')
            ->where('completed_at', '>=', now()->subDays(13)->startOfDay())
            ->groupByRaw('DATE(completed_at)')
            ->orderBy('date')
            ->get();

        return view('admin.analytics.index', compact(
            'summary',
            'popularCategories',
            'hardestCategories',
            'mostMissedQuestions',
            'scoreBands',
            'recentTrend',
        ));
    }
}
