<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\QuizController;

Route::prefix('quiz')->group(function (): void {
    Route::get('/questions', [QuizController::class, 'fetchQuestions']);
    Route::post('/submit', [QuizController::class, 'submitQuiz']);
});
