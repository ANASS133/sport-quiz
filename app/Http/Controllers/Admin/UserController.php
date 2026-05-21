<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $users = User::query()
            ->withCount('quizResults')
            ->withAvg('quizResults', 'score_percentage')
            ->when($request->filled('search'), function ($query) use ($request): void {
                $search = $request->string('search');

                $query->where(function ($query) use ($search): void {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->when($request->string('role')->toString() === 'admin', fn ($query) => $query->where('is_admin', true))
            ->when($request->string('role')->toString() === 'user', fn ($query) => $query->where('is_admin', false))
            ->when($request->string('status')->toString() === 'blocked', fn ($query) => $query->where('is_blocked', true))
            ->when($request->string('status')->toString() === 'active', fn ($query) => $query->where('is_blocked', false))
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        return view('admin.users.index', [
            'users' => $users,
            'filters' => $request->only(['search', 'role', 'status']),
        ]);
    }

    public function show(User $user): View
    {
        $stats = [
            'total_quizzes' => $user->quizResults()->count(),
            'average_score' => (int) round($user->quizResults()->avg('score_percentage') ?? 0),
            'best_score' => (int) round($user->quizResults()->max('score_percentage') ?? 0),
            'average_time' => (int) round($user->quizResults()->avg('time_taken_seconds') ?? 0),
        ];

        $results = $user->quizResults()
            ->with('category:id,name')
            ->latest('completed_at')
            ->paginate(10);

        return view('admin.users.show', compact('user', 'stats', 'results'));
    }

    public function promote(User $user): RedirectResponse
    {
        $user->forceFill(['is_admin' => true])->save();

        return back()->with('status', 'User promoted to admin.');
    }

    public function demote(Request $request, User $user): RedirectResponse
    {
        if ($request->user()->is($user)) {
            return back()->with('status', 'You cannot demote your own account.');
        }

        if ($this->wouldRemoveLastAdmin($user)) {
            return back()->with('status', 'You cannot demote the last admin.');
        }

        $user->forceFill(['is_admin' => false])->save();

        return back()->with('status', 'User demoted.');
    }

    public function block(Request $request, User $user): RedirectResponse
    {
        if ($request->user()->is($user)) {
            return back()->with('status', 'You cannot block your own account.');
        }

        if ($this->wouldRemoveLastAdmin($user)) {
            return back()->with('status', 'You cannot block the last admin.');
        }

        $user->forceFill(['is_blocked' => true])->save();

        return back()->with('status', 'User blocked.');
    }

    public function unblock(User $user): RedirectResponse
    {
        $user->forceFill(['is_blocked' => false])->save();

        return back()->with('status', 'User unblocked.');
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        if ($request->user()->is($user)) {
            return back()->with('status', 'You cannot delete your own account.');
        }

        if ($this->wouldRemoveLastAdmin($user)) {
            return back()->with('status', 'You cannot delete the last admin.');
        }

        $user->delete();

        return redirect()
            ->route('admin.users.index')
            ->with('status', 'User deleted.');
    }

    private function wouldRemoveLastAdmin(User $user): bool
    {
        return $user->is_admin && User::where('is_admin', true)->count() <= 1;
    }
}
