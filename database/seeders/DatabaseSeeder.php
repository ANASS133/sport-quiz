<?php

namespace Database\Seeders;

use App\Models\Answer;
use App\Models\Category;
use App\Models\Question;
use App\Models\QuizResult;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application with realistic sports quiz data.
     */
    public function run(): void
    {
        // --- Test user ---
        $user = User::factory()->create([
            'name'  => 'Demo User',
            'email' => 'demo@sport-quiz.test',
        ]);

        // --- Admin user ---
        $admin = User::factory()->create([
            'name'  => 'Admin',
            'email' => 'admin@sport-quiz.test',
        ]);
        $admin->is_admin = true;
        $admin->save();

        // ---------------------------------------------------------------
        // Categories
        // ---------------------------------------------------------------
        $football   = Category::factory()->slug('football')->create();
        $basketball = Category::factory()->slug('basketball')->create();
        $tennis     = Category::factory()->slug('tennis')->create();
        $olympics   = Category::factory()->slug('olympics')->create();
        $formula1   = Category::factory()->slug('formula-1')->create();

        // ---------------------------------------------------------------
        // Seed realistic questions + answers per category
        // ---------------------------------------------------------------
        $this->seedFootball($football);
        $this->seedBasketball($basketball);
        $this->seedTennis($tennis);
        $this->seedOlympics($olympics);
        $this->seedFormula1($formula1);

        // --- Sample quiz results for the demo user ---
        $categories = [$football, $basketball, $tennis, $olympics, $formula1];
        foreach ($categories as $cat) {
            QuizResult::factory()
                ->forUser($user)
                ->forCategory($cat)
                ->count(2)
                ->create();
        }
    }

    // ---------------------------------------------------------------
    // Per-category question + answer definitions
    // ---------------------------------------------------------------

    private function seedFootball(Category $category): void
    {
        $questions = [
            [
                'text'      => 'Which country has won the most FIFA World Cup titles?',
                'difficulty' => 'medium',
                'answers'   => [
                    ['text' => 'Brazil',        'correct' => true],
                    ['text' => 'Germany',       'correct' => false],
                    ['text' => 'Argentina',     'correct' => false],
                    ['text' => 'Italy',         'correct' => false],
                ],
            ],
            [
                'text'      => 'How many players are on a football (soccer) team on the field at the start of a match?',
                'difficulty' => 'easy',
                'answers'   => [
                    ['text' => '11',       'correct' => true],
                    ['text' => '10',       'correct' => false],
                    ['text' => '9',        'correct' => false],
                    ['text' => '12',       'correct' => false],
                ],
            ],
            [
                'text'      => 'Which club has won the most UEFA Champions League titles?',
                'difficulty' => 'medium',
                'answers'   => [
                    ['text' => 'Real Madrid',         'correct' => true],
                    ['text' => 'AC Milan',            'correct' => false],
                    ['text' => 'Liverpool',           'correct' => false],
                    ['text' => 'Bayern Munich',       'correct' => false],
                ],
            ],
            [
                'text'      => 'In which year was the first FIFA World Cup held?',
                'difficulty' => 'medium',
                'answers'   => [
                    ['text' => '1930',         'correct' => true],
                    ['text' => '1928',         'correct' => false],
                    ['text' => '1934',         'correct' => false],
                    ['text' => '1926',         'correct' => false],
                ],
            ],
            [
                'text'      => 'Who is the all-time top scorer in men\'s international football?',
                'difficulty' => 'hard',
                'answers'   => [
                    ['text' => 'Cristiano Ronaldo',      'correct' => true],
                    ['text' => 'Lionel Messi',           'correct' => false],
                    ['text' => 'Ali Daei',               'correct' => false],
                    ['text' => 'Pele',                   'correct' => false],
                ],
            ],
        ];

        $this->createQuestionSet($category, $questions);
    }

    private function seedBasketball(Category $category): void
    {
        $questions = [
            [
                'text'       => 'How many players from each team are on a basketball court at once?',
                'difficulty' => 'easy',
                'answers'    => [
                    ['text' => '5',        'correct' => true],
                    ['text' => '6',        'correct' => false],
                    ['text' => '7',        'correct' => false],
                    ['text' => '4',        'correct' => false],
                ],
            ],
            [
                'text'       => 'Which player is known as "His Airness"?',
                'difficulty' => 'easy',
                'answers'    => [
                    ['text' => 'Michael Jordan',      'correct' => true],
                    ['text' => 'LeBron James',        'correct' => false],
                    ['text' => 'Kobe Bryant',         'correct' => false],
                    ['text' => 'Magic Johnson',       'correct' => false],
                ],
            ],
            [
                'text'       => 'Which NBA team has won the most championships?',
                'difficulty' => 'medium',
                'answers'    => [
                    ['text' => 'Boston Celtics',        'correct' => true],
                    ['text' => 'Los Angeles Lakers',    'correct' => false],
                    ['text' => 'Golden State Warriors', 'correct' => false],
                    ['text' => 'Chicago Bulls',         'correct' => false],
                ],
            ],
            [
                'text'       => 'What is the regulation height of an NBA basketball hoop in feet?',
                'difficulty' => 'medium',
                'answers'    => [
                    ['text' => '10 feet',         'correct' => true],
                    ['text' => '11 feet',         'correct' => false],
                    ['text' => '9.5 feet',        'correct' => false],
                    ['text' => '12 feet',         'correct' => false],
                ],
            ],
            [
                'text'       => 'Which country won the first-ever FIBA Basketball World Cup in 1950?',
                'difficulty' => 'hard',
                'answers'    => [
                    ['text' => 'Argentina',          'correct' => true],
                    ['text' => 'United States',      'correct' => false],
                    ['text' => 'Brazil',             'correct' => false],
                    ['text' => 'Soviet Union',       'correct' => false],
                ],
            ],
        ];

        $this->createQuestionSet($category, $questions);
    }

    private function seedTennis(Category $category): void
    {
        $questions = [
            [
                'text'       => 'How many Grand Slam tournaments are held each year?',
                'difficulty' => 'easy',
                'answers'    => [
                    ['text' => '4',            'correct' => true],
                    ['text' => '3',            'correct' => false],
                    ['text' => '5',            'correct' => false],
                    ['text' => '6',            'correct' => false],
                ],
            ],
            [
                'text'       => 'Which surface is the French Open played on?',
                'difficulty' => 'easy',
                'answers'    => [
                    ['text' => 'Clay',         'correct' => true],
                    ['text' => 'Grass',        'correct' => false],
                    ['text' => 'Hard court',   'correct' => false],
                    ['text' => 'Carpet',       'correct' => false],
                ],
            ],
            [
                'text'       => 'Who holds the record for most men\'s Grand Slam singles titles?',
                'difficulty' => 'medium',
                'answers'    => [
                    ['text' => 'Novak Djokovic',       'correct' => true],
                    ['text' => 'Rafael Nadal',         'correct' => false],
                    ['text' => 'Roger Federer',        'correct' => false],
                    ['text' => 'Pete Sampras',         'correct' => false],
                ],
            ],
            [
                'text'       => 'In tennis, what does "love" mean?',
                'difficulty' => 'easy',
                'answers'    => [
                    ['text' => 'Zero',            'correct' => true],
                    ['text' => 'One point',       'correct' => false],
                    ['text' => 'Game point',      'correct' => false],
                    ['text' => 'Deuce',           'correct' => false],
                ],
            ],
            [
                'text'       => 'Which female player has won the most Grand Slam singles titles in the Open Era?',
                'difficulty' => 'hard',
                'answers'    => [
                    ['text' => 'Serena Williams',      'correct' => true],
                    ['text' => 'Steffi Graf',          'correct' => false],
                    ['text' => 'Margaret Court',       'correct' => false],
                    ['text' => 'Martina Navratilova',  'correct' => false],
                ],
            ],
        ];

        $this->createQuestionSet($category, $questions);
    }

    private function seedOlympics(Category $category): void
    {
        $questions = [
            [
                'text'       => 'How often are the Summer Olympic Games held?',
                'difficulty' => 'easy',
                'answers'    => [
                    ['text' => 'Every 4 years',          'correct' => true],
                    ['text' => 'Every 2 years',          'correct' => false],
                    ['text' => 'Every year',             'correct' => false],
                    ['text' => 'Every 5 years',          'correct' => false],
                ],
            ],
            [
                'text'       => 'Which country has won the most Olympic medals overall?',
                'difficulty' => 'medium',
                'answers'    => [
                    ['text' => 'United States',          'correct' => true],
                    ['text' => 'Russia / USSR',          'correct' => false],
                    ['text' => 'China',                  'correct' => false],
                    ['text' => 'Great Britain',          'correct' => false],
                ],
            ],
            [
                'text'       => 'How many rings are on the Olympic flag?',
                'difficulty' => 'easy',
                'answers'    => [
                    ['text' => '5',            'correct' => true],
                    ['text' => '4',            'correct' => false],
                    ['text' => '6',            'correct' => false],
                    ['text' => '7',            'correct' => false],
                ],
            ],
            [
                'text'       => 'Which city hosted the first modern Olympic Games in 1896?',
                'difficulty' => 'medium',
                'answers'    => [
                    ['text' => 'Athens',             'correct' => true],
                    ['text' => 'Paris',              'correct' => false],
                    ['text' => 'Rome',               'correct' => false],
                    ['text' => 'London',             'correct' => false],
                ],
            ],
            [
                'text'       => 'Which athlete holds the record for the most Olympic gold medals?',
                'difficulty' => 'hard',
                'answers'    => [
                    ['text' => 'Michael Phelps',       'correct' => true],
                    ['text' => 'Usain Bolt',           'correct' => false],
                    ['text' => 'Larisa Latynina',      'correct' => false],
                    ['text' => 'Carl Lewis',           'correct' => false],
                ],
            ],
        ];

        $this->createQuestionSet($category, $questions);
    }

    private function seedFormula1(Category $category): void
    {
        $questions = [
            [
                'text'       => 'Which driver holds the record for most F1 World Drivers\' Championships?',
                'difficulty' => 'hard',
                'answers'    => [
                    ['text' => 'Lewis Hamilton / Michael Schumacher (7 each)', 'correct' => true],
                    ['text' => 'Michael Schumacher only (7)',                  'correct' => false],
                    ['text' => 'Lewis Hamilton only (8)',                      'correct' => false],
                    ['text' => 'Sebastian Vettel (6)',                         'correct' => false],
                ],
            ],
            [
                'text'       => 'What colour flag is waved to signal the end of a Formula 1 race?',
                'difficulty' => 'easy',
                'answers'    => [
                    ['text' => 'Chequered flag',        'correct' => true],
                    ['text' => 'Yellow flag',           'correct' => false],
                    ['text' => 'Red flag',              'correct' => false],
                    ['text' => 'Green flag',            'correct' => false],
                ],
            ],
            [
                'text'       => 'Which team has won the most Formula 1 Constructors\' Championships?',
                'difficulty' => 'medium',
                'answers'    => [
                    ['text' => 'Ferrari',              'correct' => true],
                    ['text' => 'Mercedes',             'correct' => false],
                    ['text' => 'Red Bull Racing',      'correct' => false],
                    ['text' => 'McLaren',              'correct' => false],
                ],
            ],
            [
                'text'       => 'In which country is the Monaco Grand Prix held?',
                'difficulty' => 'easy',
                'answers'    => [
                    ['text' => 'Monaco',               'correct' => true],
                    ['text' => 'France',               'correct' => false],
                    ['text' => 'Italy',                'correct' => false],
                    ['text' => 'Belgium',              'correct' => false],
                ],
            ],
            [
                'text'       => 'What does DRS stand for in Formula 1?',
                'difficulty' => 'medium',
                'answers'    => [
                    ['text' => 'Drag Reduction System',        'correct' => true],
                    ['text' => 'Driver Response System',       'correct' => false],
                    ['text' => 'Dynamic Racing Strategy',      'correct' => false],
                    ['text' => 'Downforce Regulation System', 'correct' => false],
                ],
            ],
        ];

        $this->createQuestionSet($category, $questions);
    }

    // ---------------------------------------------------------------
    // Helper: create a question with its answers in one DB transaction
    // ---------------------------------------------------------------

    private function createQuestionSet(Category $category, array $questions): void
    {
        foreach ($questions as $q) {
            DB::transaction(function () use ($category, $q): void {
                $question = Question::create([
                    'category_id'   => $category->id,
                    'question_text' => $q['text'],
                    'difficulty'    => $q['difficulty'] ?? 'medium',
                ]);

                foreach ($q['answers'] as $a) {
                    Answer::create([
                        'question_id' => $question->id,
                        'answer_text' => $a['text'],
                        'is_correct'  => $a['correct'],
                    ]);
                }
            });
        }
    }
}
