<?php

use App\Http\Controllers\Admin\AnalyticsController as AdminAnalyticsController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\QuestionController as AdminQuestionController;
use App\Http\Controllers\Admin\QuizResultController as AdminQuizResultController;
use App\Http\Controllers\Admin\SettingController as AdminSettingController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\QuizController;
use App\Models\AppSetting;
use App\Models\Category;
use App\Support\SportCategoryThemes;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $categories = Category::withCount('questions')
        ->orderBy('name')
        ->get();

    $categoryThemes = SportCategoryThemes::all();
    $settings = AppSetting::allValues();

    return view('welcome', compact('categories', 'categoryThemes', 'settings'));
});

Route::get('/dashboard', DashboardController::class)
    ->middleware(['auth', 'verified', 'not_blocked'])
    ->name('dashboard');

Route::middleware(['auth', 'not_blocked'])->group(function () {
    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Quiz
    Route::get('/quizzes', [QuizController::class, 'quizIndex'])->name('quiz.index');
    Route::get('/quiz/{category:slug}', [QuizController::class, 'showQuiz'])->name('quiz.show');
    Route::post('/quiz/{category:slug}', [QuizController::class, 'processQuiz'])->name('quiz.process');
});

Route::middleware(['auth', 'not_blocked', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/', AdminDashboardController::class)->name('dashboard');
        Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
        Route::get('/users/{user}', [AdminUserController::class, 'show'])->name('users.show');
        Route::patch('/users/{user}/promote', [AdminUserController::class, 'promote'])->name('users.promote');
        Route::patch('/users/{user}/demote', [AdminUserController::class, 'demote'])->name('users.demote');
        Route::patch('/users/{user}/block', [AdminUserController::class, 'block'])->name('users.block');
        Route::patch('/users/{user}/unblock', [AdminUserController::class, 'unblock'])->name('users.unblock');
        Route::delete('/users/{user}', [AdminUserController::class, 'destroy'])->name('users.destroy');

        Route::get('/results', [AdminQuizResultController::class, 'index'])->name('results.index');
        Route::get('/analytics', AdminAnalyticsController::class)->name('analytics.index');
        Route::get('/settings', [AdminSettingController::class, 'edit'])->name('settings.edit');
        Route::patch('/settings', [AdminSettingController::class, 'update'])->name('settings.update');

        Route::post('/categories/{category}/questions/import', [AdminQuestionController::class, 'import'])->name('categories.questions.import');
        Route::get('/categories/{category}/questions/export', [AdminQuestionController::class, 'export'])->name('categories.questions.export');
        Route::delete('/categories/{category}/questions/bulk', [AdminQuestionController::class, 'bulkDestroy'])->name('categories.questions.bulk-destroy');

        Route::resource('categories', AdminCategoryController::class)
            ->except(['show']);

        Route::resource('categories.questions', AdminQuestionController::class)
            ->except(['show'])
            ->shallow();
    });

require __DIR__.'/auth.php';
