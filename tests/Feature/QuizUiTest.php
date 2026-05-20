<?php

namespace Tests\Feature;

use App\Models\Answer;
use App\Models\Category;
use App\Models\Question;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class QuizUiTest extends TestCase
{
    use RefreshDatabase;

    public function test_quiz_page_renders_one_question_flow_controls(): void
    {
        $user = User::factory()->create();
        $category = Category::factory()->slug('football')->create();
        $question = Question::factory()->forCategory($category)->create([
            'question_text' => 'Who won the most World Cup titles?',
            'difficulty' => 'easy',
        ]);

        Answer::factory()->correct()->forQuestion($question)->create(['answer_text' => 'Brazil']);
        Answer::factory()->count(3)->forQuestion($question)->create();

        $response = $this->actingAs($user)->get(route('quiz.show', $category));

        $response
            ->assertOk()
            ->assertSee('Question <span id="current-question-number">1</span> of 1', false)
            ->assertSee('data-answer-index="1"', false)
            ->assertSee('Next question')
            ->assertSee('Submit Quiz');
    }

    public function test_result_page_renders_score_ring_and_breakdown_cards(): void
    {
        $user = User::factory()->create();
        $category = Category::factory()->slug('football')->create();
        $question = Question::factory()->forCategory($category)->create();
        $correctAnswer = Answer::factory()->correct()->forQuestion($question)->create(['answer_text' => 'Brazil']);
        Answer::factory()->count(3)->forQuestion($question)->create();

        $response = $this->actingAs($user)->post(route('quiz.process', $category), [
            'answers' => [
                $question->id => $correctAnswer->id,
            ],
            'time_taken_seconds' => 65,
        ]);

        $response
            ->assertOk()
            ->assertSee('data-score-ring', false)
            ->assertSee('Legend')
            ->assertSee('Correct answers')
            ->assertSee('Wrong answers')
            ->assertSee('Time taken')
            ->assertSee('Accuracy');
    }
}
