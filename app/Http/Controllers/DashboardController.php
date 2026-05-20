<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $user = $request->user();

        $total_quizzes = $user->quizResults()->count();

        $average_score = (int) round($user->quizResults()->avg('score_percentage') ?? 0);

        $highest_score_record = $user->quizResults()
            ->with('category:id,name')
            ->orderByDesc('score_percentage')
            ->latest()
            ->first();

        $recent_attempts = $user->quizResults()
            ->with('category:id,name')
            ->latest()
            ->limit(5)
            ->get();

        return view('dashboard', compact(
            'total_quizzes',
            'average_score',
            'highest_score_record',
            'recent_attempts',
        ));
    }
}
