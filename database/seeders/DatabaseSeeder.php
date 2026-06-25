<?php

namespace Database\Seeders;

use App\Models\Answer;
use App\Models\GameParticipant;
use App\Models\GameSession;
use App\Models\Question;
use App\Models\Quiz;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Admin
        $admin = User::create([
            'name' => 'Администратор',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // Moderator
        $moderator = User::create([
            'name' => 'Модератор',
            'email' => 'moder@example.com',
            'password' => Hash::make('password'),
            'role' => 'moderator',
        ]);

        // Players
        $players = [];
        for ($i = 1; $i <= 5; $i++) {
            $players[] = User::create([
                'name' => "Игрок $i",
                'email' => "player$i@example.com",
                'password' => Hash::make('password'),
                'role' => 'player',
            ]);
        }

        // Sample quiz
        $quiz = Quiz::create([
            'user_id' => $admin->id,
            'title' => 'Общие знания',
            'description' => 'Викторина на проверку общих знаний.',
            'rules' => 'За каждый правильный ответ начисляются очки. Чем быстрее отвечаете — тем больше очков.',
            'rounds' => 1,
            'status' => 'active',
        ]);

        $questionsData = [
            [
                'body' => 'Какая планета является четвёртой по счёту от Солнца?',
                'timer' => 30,
                'answers' => ['Земля', 'Марс', 'Юпитер', 'Венера'],
                'correct' => 1,
            ],
            [
                'body' => 'Сколько сторон у гексагона?',
                'timer' => 20,
                'answers' => ['5', '6', '7', '8'],
                'correct' => 1,
            ],
            [
                'body' => 'В каком году произошла высадка первого человека на Луну?',
                'timer' => 40,
                'answers' => ['1965', '1967', '1969', '1971'],
                'correct' => 2,
            ],
            [
                'body' => 'Как называется столица Австралии?',
                'timer' => 30,
                'answers' => ['Сидней', 'Мельбурн', 'Канберра', 'Брисбен'],
                'correct' => 2,
            ],
            [
                'body' => 'Какой химический элемент обозначается символом Fe?',
                'timer' => 25,
                'answers' => ['Медь', 'Железо', 'Золото', 'Серебро'],
                'correct' => 1,
            ],
        ];

        foreach ($questionsData as $i => $qData) {
            $question = Question::create([
                'quiz_id' => $quiz->id,
                'body' => $qData['body'],
                'timer_seconds' => $qData['timer'],
                'order' => $i,
            ]);

            foreach ($qData['answers'] as $j => $answerText) {
                Answer::create([
                    'question_id' => $question->id,
                    'body' => $answerText,
                    'is_correct' => $j === $qData['correct'],
                    'order' => $j,
                ]);
            }
        }

        // Finished session with results
        $session = GameSession::create([
            'quiz_id' => $quiz->id,
            'host_id' => $admin->id,
            'status' => 'finished',
            'current_question_index' => 4,
            'started_at' => now()->subHour(),
            'finished_at' => now()->subMinutes(10),
        ]);

        $scores = [120, 95, 80, 60, 40];
        foreach ($players as $i => $player) {
            GameParticipant::create([
                'game_session_id' => $session->id,
                'user_id' => $player->id,
                'total_score' => $scores[$i],
                'correct_answers' => rand(2, 5),
                'wrong_answers' => rand(0, 2),
            ]);
        }

        $this->command->info('Seeding complete.');
        $this->command->info('Admin: admin@example.com / password');
        $this->command->info('Player: player1@example.com / password');
    }
}
