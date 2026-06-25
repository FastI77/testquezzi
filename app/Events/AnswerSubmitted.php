<?php

namespace App\Events;

use App\Models\GameSession;
use App\Models\User;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class AnswerSubmitted implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(
        public GameSession $session,
        public User $user,
        public bool $isCorrect,
        public int $scoreEarned
    ) {}

    public function broadcastOn(): array
    {
        return [
            new PresenceChannel('game.' . $this->session->id),
        ];
    }

    public function broadcastWith(): array
    {
        return [
            'user_id' => $this->user->id,
            'user_name' => $this->user->name,
            'is_correct' => $this->isCorrect,
            'score_earned' => $this->scoreEarned,
            'leaderboard' => $this->session->getLeaderboard()->map(fn($p) => [
                'user_id' => $p->user_id,
                'name' => $p->user->name,
                'total_score' => $p->total_score,
                'correct_answers' => $p->correct_answers,
            ]),
        ];
    }
}
