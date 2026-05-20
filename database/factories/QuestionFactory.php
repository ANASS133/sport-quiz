<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Question;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Question>
 */
class QuestionFactory extends Factory
{
    public function definition(): array
    {
        return [
            'category_id'   => Category::factory(),
            'question_text' => $this->randomSportsQuestion(),
            'difficulty'    => fake()->randomElement(['easy', 'medium', 'hard']),
        ];
    }

    /**
     * Attach to an existing category.
     */
    public function forCategory(Category|int $category): static
    {
        return $this->state(fn (): array => [
            'category_id' => $category instanceof Category ? $category->id : $category,
        ]);
    }

    /**
     * Generate a random sports trivia question.
     */
    private function randomSportsQuestion(): string
    {
        $questions = [
            'Which country has won the most FIFA World Cup titles?',
            'In which year did Michael Jordan win his first NBA championship?',
            'How many Grand Slam singles titles has Serena Williams won?',
            'Which city hosted the 2016 Summer Olympics?',
            'Who holds the record for most Formula 1 World Drivers\' Championships?',
            'What is the maximum score in a single frame of ten-pin bowling?',
            'Which tennis player is known as "The King of Clay"?',
            'How long is an Olympic swimming pool in meters?',
            'In basketball, how many players from each team are on the court at once?',
            'Which country won the 2019 Cricket World Cup?',
            'What sport is played at Wimbledon?',
            'How many rings are on the Olympic flag?',
            'Which NFL team has won the most Super Bowls?',
            'In which sport would you perform a "slam dunk"?',
            'What is the diameter of a basketball hoop in inches?',
            'Which boxer was known as "The Greatest" and "The Louisville Lip"?',
            'How many minutes is a standard rugby union match?',
            'Which country invented the sport of golf as we know it today?',
            'What is the highest possible break in snooker (without fouls)?',
            'In Formula 1, what colour flag indicates the race winner has crossed the finish line?',
        ];

        return fake()->randomElement($questions);
    }
}
