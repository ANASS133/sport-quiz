<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\QuizResult;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class QuizResultController extends Controller
{
    public function index(Request $request): View
    {
        $query = QuizResult::query()
            ->when($request->filled('user_id'), fn ($query) => $query->where('user_id', $request->integer('user_id')))
            ->when($request->filled('category_id'), fn ($query) => $query->where('category_id', $request->integer('category_id')))
            ->when($request->filled('date_from'), fn ($query) => $query->whereDate('completed_at', '>=', $request->date('date_from')))
            ->when($request->filled('date_to'), fn ($query) => $query->whereDate('completed_at', '<=', $request->date('date_to')));

        $stats = [
            'total' => (clone $query)->count(),
            'average_score' => (int) round((clone $query)->avg('score_percentage') ?? 0),
            'best_score' => (int) round((clone $query)->max('score_percentage') ?? 0),
            'average_time' => (int) round((clone $query)->avg('time_taken_seconds') ?? 0),
        ];

        $results = $query
            ->with(['user:id,name,email', 'category:id,name'])
            ->latest('completed_at')
            ->paginate(20)
            ->withQueryString();

        $leaderboardFilter = function (Builder $query) use ($request): void {
            $query
                ->when($request->filled('category_id'), fn ($query) => $query->where('category_id', $request->integer('category_id')))
                ->when($request->filled('date_from'), fn ($query) => $query->whereDate('completed_at', '>=', $request->date('date_from')))
                ->when($request->filled('date_to'), fn ($query) => $query->whereDate('completed_at', '<=', $request->date('date_to')));
        };

        $leaderboard = User::query()
            ->when($request->filled('user_id'), fn ($query) => $query->whereKey($request->integer('user_id')))
            ->whereHas('quizResults', $leaderboardFilter)
            ->withCount(['quizResults as filtered_quiz_results_count' => $leaderboardFilter])
            ->withAvg(['quizResults as filtered_average_score' => $leaderboardFilter], 'score_percentage')
            ->orderByDesc('filtered_average_score')
            ->limit(10)
            ->get();

        return view('admin.results.index', [
            'results' => $results,
            'leaderboard' => $leaderboard,
            'stats' => $stats,
            'categories' => Category::orderBy('name')->get(['id', 'name']),
            'users' => User::orderBy('name')->get(['id', 'name', 'email']),
            'filters' => $request->only(['user_id', 'category_id', 'date_from', 'date_to']),
        ]);
    }
}
