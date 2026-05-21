<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class QuizResult extends Model
{
    /** @use HasFactory<\Database\Factories\QuizResultFactory> */
    use HasFactory;

    protected $fillable = [
        'user_id',
        'category_id',
        'total_questions',
        'correct_answers',
        'score_percentage',
        'time_taken_seconds',
        'completed_at',
    ];

    protected function casts(): array
    {
        return [
            'completed_at' => 'datetime',
            'score_percentage' => 'decimal:2',
        ];
    }

    /**
     * The user who took this quiz.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * The category the quiz was in (nullable for mixed quizzes).
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function quizAnswers(): HasMany
    {
        return $this->hasMany(QuizAnswer::class);
    }
}
