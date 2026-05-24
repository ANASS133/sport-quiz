<?php

namespace Tests\Feature;

use App\Models\Answer;
use App\Models\Category;
use App\Models\Question;
use App\Models\QuizResult;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class AdminManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_management_pages_render(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $user = User::factory()->create();
        $category = Category::factory()->slug('football')->create();
        $question = Question::factory()->forCategory($category)->create();

        Answer::factory()->correct()->forQuestion($question)->create();
        Answer::factory()->count(3)->forQuestion($question)->create();
        QuizResult::factory()->forUser($user)->forCategory($category)->create();

        $this->actingAs($admin);

        foreach ([
            route('admin.dashboard'),
            route('admin.users.index'),
            route('admin.users.show', $user),
            route('admin.results.index'),
            route('admin.analytics.index'),
            route('admin.activity.index'),
            route('admin.settings.edit'),
            route('admin.categories.index'),
            route('admin.categories.questions.index', $category),
        ] as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_admin_can_import_and_filter_questions(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $category = Category::factory()->slug('football')->create();

        $file = UploadedFile::fake()->createWithContent(
            'questions.csv',
            "question_text,difficulty,answer_1,answer_2,answer_3,answer_4,correct_answer\nWho won the final?,easy,A,B,C,D,1\n",
        );

        $this->actingAs($admin)
            ->post(route('admin.categories.questions.import', $category), [
                'import_file' => $file,
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('questions', [
            'category_id' => $category->id,
            'question_text' => 'Who won the final?',
            'difficulty' => 'easy',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.categories.questions.index', [
                'category' => $category,
                'search' => 'final',
                'difficulty' => 'easy',
            ]))
            ->assertOk()
            ->assertSee('Who won the final?');
    }
}
