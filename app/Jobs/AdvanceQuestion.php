<?php

namespace App\Jobs;

use App\Events\GameFinished;
use App\Events\NextQuestion;
use App\Models\GameSession;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class AdvanceQuestion implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 1;

    public function __construct(
        public int $sessionId,
        public int $expectedQuestionIndex,
    ) {}

    public function handle(): void
    {
        $session = GameSession::with('quiz.questions')->find($this->sessionId);

        if (!$session || !$session->isActive()) {
            return;
        }

        // Guard: if host already advanced manually, do nothing
        if ($session->current_question_index !== $this->expectedQuestionIndex) {
            return;
        }

        $questions = $session->quiz->questions;
        $nextIndex = $session->current_question_index + 1;

        if ($nextIndex >= $questions->count()) {
            $session->update([
                'status' => 'finished',
                'finished_at' => now(),
            ]);

            $session->quiz->update(['status' => 'finished']);

            broadcast(new GameFinished($session));
            return;
        }

        $session->update([
            'current_question_index' => $nextIndex,
            'question_started_at' => now(),
        ]);

        $nextQuestion = $questions->get($nextIndex);

        broadcast(new NextQuestion($session, $nextQuestion));

        // Schedule the next auto-advance
        self::dispatch($session->id, $nextIndex)
            ->delay(now()->addSeconds($nextQuestion->timer_seconds + 2));
    }
}
