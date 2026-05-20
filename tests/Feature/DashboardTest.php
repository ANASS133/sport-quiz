<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\QuizResult;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_receives_current_user_quiz_stats(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();
        $football = Category::factory()->slug('football')->create();
        $tennis = Category::factory()->slug('tennis')->create();

        QuizResult::factory()
            ->forUser($user)
            ->forCategory($football)
            ->create([
                'score_percentage' => 50,
                'created_at' => now()->subDays(3),
                'completed_at' => now()->subDays(3),
            ]);

        QuizResult::factory()
            ->forUser($user)
            ->forCategory($football)
            ->create([
                'score_percentage' => 65,
                'created_at' => now()->subDays(2),
                'completed_at' => now()->subDays(2),
            ]);

        $highest = QuizResult::factory()
            ->forUser($user)
            ->forCategory($tennis)
            ->create([
                'score_percentage' => 90,
                'created_at' => now()->subDay(),
                'completed_at' => now()->subDay(),
            ]);

        QuizResult::factory()
            ->forUser($otherUser)
            ->forCategory($tennis)
            ->create([
                'score_percentage' => 100,
                'created_at' => now(),
                'completed_at' => now(),
            ]);

        $response = $this->actingAs($user)->get('/dashboard');

        $response
            ->assertOk()
            ->assertViewHas('total_quizzes', 3)
            ->assertViewHas('average_score', 68)
            ->assertViewHas('highest_score_record', function (QuizResult $record) use ($highest): bool {
                return $record->is($highest)
                    && $record->relationLoaded('category')
                    && $record->category->name === 'Tennis';
            })
            ->assertViewHas('recent_attempts', function ($attempts) use ($highest): bool {
                return $attempts->count() === 3
                    && $attempts->first()->is($highest)
                    && $attempts->every(fn (QuizResult $attempt): bool => $attempt->relationLoaded('category'));
            });
    }

    public function test_dashboard_handles_new_user_without_quiz_results(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/dashboard');

        $response
            ->assertOk()
            ->assertSee('No recent activity found')
            ->assertViewHas('total_quizzes', 0)
            ->assertViewHas('average_score', 0)
            ->assertViewHas('highest_score_record', null)
            ->assertViewHas('recent_attempts', fn ($attempts): bool => $attempts->isEmpty());
    }

    public function test_dashboard_limits_recent_attempts_to_five(): void
    {
        $user = User::factory()->create();
        $category = Category::factory()->slug('football')->create();

        foreach (range(1, 6) as $daysAgo) {
            QuizResult::factory()
                ->forUser($user)
                ->forCategory($category)
                ->create([
                    'created_at' => now()->subDays($daysAgo),
                    'completed_at' => now()->subDays($daysAgo),
                ]);
        }

        $response = $this->actingAs($user)->get('/dashboard');

        $response->assertViewHas('recent_attempts', fn ($attempts): bool => $attempts->count() === 5);
    }
}
