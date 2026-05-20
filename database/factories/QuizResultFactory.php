<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\QuizResult;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<QuizResult>
 */
class QuizResultFactory extends Factory
{
    public function definition(): array
    {
        $total   = fake()->numberBetween(5, 20);
        $correct = fake()->numberBetween(0, $total);

        return [
            'user_id'            => User::factory(),
            'category_id'        => Category::factory(),
            'total_questions'    => $total,
            'correct_answers'    => $correct,
            'score_percentage'   => round(($correct / $total) * 100, 2),
            'time_taken_seconds' => fake()->numberBetween(30, 600),
            'completed_at'       => now()->subMinutes(fake()->numberBetween(1, 1440)),
        ];
    }

    /**
     * Attach to a specific user.
     */
    public function forUser(User|int $user): static
    {
        return $this->state(fn (): array => [
            'user_id' => $user instanceof User ? $user->id : $user,
        ]);
    }

    /**
     * Attach to a specific category.
     */
    public function forCategory(Category|int $category): static
    {
        return $this->state(fn (): array => [
            'category_id' => $category instanceof Category ? $category->id : $category,
        ]);
    }
}
