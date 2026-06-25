<?php

namespace App\Events;

use App\Models\GameSession;
use App\Models\Question;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class NextQuestion implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(
        public GameSession $session,
        public Question $question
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
            'question_index' => $this->session->current_question_index,
            'question' => [
                'id' => $this->question->id,
                'body' => $this->question->body,
                'timer_seconds' => $this->question->timer_seconds,
                'answers' => $this->question->answers->map(fn($a) => [
                    'id' => $a->id,
                    'body' => $a->body,
                ]),
                'media_type' => $this->question->media_type,
                'media_url' => $this->question->media_url,
            ],
            'started_at' => now()->toISOString(),
        ];
    }
}
