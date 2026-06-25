<?php

namespace App\Http\Controllers;

use App\Events\AnswerSubmitted;
use App\Events\GameFinished;
use App\Events\GameStarted;
use App\Events\NextQuestion;
use App\Jobs\AdvanceQuestion;
use App\Models\ActivityLog;
use App\Models\GameParticipant;
use App\Models\GameSession;
use App\Models\PlayerAnswer;
use App\Models\Quiz;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class GameController extends Controller
{
    public function lobby(Quiz $quiz)
    {
        $this->authorize('view', $quiz);

        $activeSession = $quiz->gameSessions()
            ->where('status', 'waiting')
            ->latest()
            ->first();

        return view('game.lobby', compact('quiz', 'activeSession'));
    }

    public function startSession(Quiz $quiz)
    {
        $this->authorize('update', $quiz);

        if ($quiz->questions()->count() === 0) {
            return back()->with('error', 'Добавьте хотя бы один вопрос перед запуском.');
        }

        $session = GameSession::create([
            'quiz_id' => $quiz->id,
            'host_id' => Auth::id(),
            'status' => 'waiting',
        ]);

        $quiz->update(['status' => 'live']);

        ActivityLog::record('game_started', Auth::id(), GameSession::class, $session->id);

        return redirect()->route('game.host', $session);
    }

    public function host(GameSession $session)
    {
        $this->authorize('host', $session);
        $session->load(['quiz.questions.answers', 'participants.user']);
        $questions = $session->quiz->questions->map(fn($q) => [
            'id' => $q->id,
            'body' => $q->body,
            'timer_seconds' => $q->timer_seconds,
            'media_type' => $q->media_type,
            'media_url' => $q->media_path ? '/storage/' . $q->media_path : null,
            'answers' => $q->answers->map(fn($a) => [
                'id' => $a->id,
                'body' => $a->body,
                'is_correct' => $a->is_correct,
            ])->values(),
        ])->values();
        return view('game.host', compact('session', 'questions'));
    }

    public function join(Request $request)
    {
        $data = $request->validate([
            'join_code' => ['required', 'string', 'size:6'],
        ]);

        $quiz = Quiz::where('join_code', strtoupper($data['join_code']))->firstOrFail();

        $session = $quiz->gameSessions()
            ->whereIn('status', ['waiting', 'active'])
            ->latest()
            ->first();

        if (!$session) {
            return back()->with('error', 'Игровая сессия не найдена или уже завершена.');
        }

        GameParticipant::firstOrCreate([
            'game_session_id' => $session->id,
            'user_id' => Auth::id(),
        ]);

        return redirect()->route('game.play', $session);
    }

    public function play(GameSession $session)
    {
        $participant = $session->participants()->where('user_id', Auth::id())->first();

        if (!$participant) {
            return redirect()->route('dashboard')->with('error', 'Вы не участник этой игры.');
        }

        $session->load(['quiz.questions.answers', 'participants.user']);
        return view('game.play', compact('session', 'participant'));
    }

    public function advance(GameSession $session)
    {
        $this->authorize('host', $session);

        // Reload to get the latest index (job may have already advanced it)
        $session->refresh();

        $questions = $session->quiz->questions;
        $nextIndex = $session->current_question_index + 1;

        if ($nextIndex >= $questions->count()) {
            $session->update([
                'status' => 'finished',
                'finished_at' => now(),
            ]);

            $session->quiz->update(['status' => 'finished']);

            broadcast(new GameFinished($session))->toOthers();

            return response()->json([
                'finished' => true,
                'redirect' => route('game.results', $session),
            ]);
        }

        $nextQuestion = $questions->get($nextIndex);

        $session->update([
            'current_question_index' => $nextIndex,
            'question_started_at' => now(),
        ]);

        broadcast(new NextQuestion($session, $nextQuestion))->toOthers();

        // Re-schedule auto-advance for the new question
        AdvanceQuestion::dispatch($session->id, $nextIndex)
            ->delay(now()->addSeconds($nextQuestion->timer_seconds + 2));

        return response()->json(['success' => true, 'question_index' => $nextIndex]);
    }

    public function beginGame(GameSession $session)
    {
        $this->authorize('host', $session);

        $session->update([
            'status' => 'active',
            'started_at' => now(),
            'current_question_index' => 0,
            'question_started_at' => now(),
        ]);

        $firstQuestion = $session->quiz->questions->first();

        broadcast(new GameStarted($session, $firstQuestion))->toOthers();

        // Schedule auto-advance when the first question timer expires
        AdvanceQuestion::dispatch($session->id, 0)
            ->delay(now()->addSeconds($firstQuestion->timer_seconds + 2));

        return response()->json(['success' => true]);
    }

    public function submitAnswer(Request $request, GameSession $session)
    {
        if (!$session->isActive()) {
            return response()->json(['error' => 'Игра не активна.'], 422);
        }

        $data = $request->validate([
            'answer_id' => ['required', 'integer', 'exists:answers,id'],
            'question_id' => ['required', 'integer', 'exists:questions,id'],
            'time_taken_ms' => ['required', 'integer', 'min:0'],
        ]);

        $existing = PlayerAnswer::where([
            'game_session_id' => $session->id,
            'user_id' => Auth::id(),
            'question_id' => $data['question_id'],
        ])->first();

        if ($existing) {
            return response()->json(['error' => 'Ответ уже дан.'], 422);
        }

        $currentQuestion = $session->currentQuestion();

        if ((int) $data['question_id'] !== $currentQuestion->id) {
            return response()->json(['error' => 'Неверный вопрос.'], 422);
        }

        $answer = $currentQuestion->answers()->findOrFail($data['answer_id']);
        $isCorrect = $answer->is_correct;

        $isFastest = PlayerAnswer::where([
            'game_session_id' => $session->id,
            'question_id' => $data['question_id'],
            'is_correct' => true,
        ])->doesntExist();

        $remainingSeconds = $session->getRemainingTimeSeconds();
        $score = PlayerAnswer::calculateScore($remainingSeconds, $isCorrect, $isFastest && $isCorrect);

        $playerAnswer = PlayerAnswer::create([
            'game_session_id' => $session->id,
            'user_id' => Auth::id(),
            'question_id' => $data['question_id'],
            'answer_id' => $data['answer_id'],
            'is_correct' => $isCorrect,
            'time_taken_ms' => $data['time_taken_ms'],
            'score_earned' => $score,
            'is_fastest' => $isFastest && $isCorrect,
            'answered_at' => now(),
        ]);

        $participant = $session->participants()->where('user_id', Auth::id())->first();

        if ($participant) {
            if ($score > 0) {
                $participant->addScore($score);
                $participant->incrementCorrect();
            } else {
                $participant->incrementWrong();
                if ($score < 0) {
                    $participant->addScore($score);
                }
            }
        }

        broadcast(new AnswerSubmitted($session, Auth::user(), $isCorrect, $score))->toOthers();

        return response()->json([
            'is_correct' => $isCorrect,
            'score_earned' => $score,
            'is_fastest' => $isFastest && $isCorrect,
            'correct_answer_id' => $currentQuestion->correctAnswer->id,
        ]);
    }

    public function results(GameSession $session)
    {
        $session->load(['quiz', 'participants.user']);

        $leaderboard = $session->getLeaderboard();

        $questionStats = [];
        foreach ($session->quiz->questions as $question) {
            $questionStats[] = [
                'question' => $question,
                'stats' => $question->getAnswerStats($session->id),
                'correct_count' => PlayerAnswer::where([
                    'game_session_id' => $session->id,
                    'question_id' => $question->id,
                    'is_correct' => true,
                ])->count(),
                'total_answers' => PlayerAnswer::where([
                    'game_session_id' => $session->id,
                    'question_id' => $question->id,
                ])->count(),
            ];
        }

        return view('game.results', compact('session', 'leaderboard', 'questionStats'));
    }
}
