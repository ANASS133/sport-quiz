<?php

use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\QuestionController as AdminQuestionController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\QuizController;
use App\Support\SportCategoryThemes;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $categories = \App\Models\Category::withCount('questions')
        ->orderBy('name')
        ->get();

    $categoryThemes = SportCategoryThemes::all();

    return view('welcome', compact('categories', 'categoryThemes'));
});

Route::get('/dashboard', DashboardController::class)
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Quiz
    Route::get('/quizzes', [QuizController::class, 'quizIndex'])->name('quiz.index');
    Route::get('/quiz/{category:slug}', [QuizController::class, 'showQuiz'])->name('quiz.show');
    Route::post('/quiz/{category:slug}', [QuizController::class, 'processQuiz'])->name('quiz.process');
});

Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::resource('categories', AdminCategoryController::class)
            ->except(['show']);

        Route::resource('categories.questions', AdminQuestionController::class)
            ->except(['show'])
            ->shallow();
    });

require __DIR__.'/auth.php';
