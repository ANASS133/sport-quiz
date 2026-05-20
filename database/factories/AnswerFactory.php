<?php

namespace Database\Factories;

use App\Models\Answer;
use App\Models\Question;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Answer>
 */
class AnswerFactory extends Factory
{
    public function definition(): array
    {
        return [
            'question_id' => Question::factory(),
            'answer_text' => fake()->sentence(5),
            'is_correct'  => false,
        ];
    }

    /**
     * Mark this answer as correct.
     */
    public function correct(): static
    {
        return $this->state(fn (): array => ['is_correct' => true]);
    }

    /**
     * Attach to an existing question.
     */
    public function forQuestion(Question|int $question): static
    {
        return $this->state(fn (): array => [
            'question_id' => $question instanceof Question ? $question->id : $question,
        ]);
    }
}
