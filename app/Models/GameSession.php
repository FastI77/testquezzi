<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GameSession extends Model
{
    use HasFactory;

    protected $fillable = [
        'quiz_id',
        'host_id',
        'status',
        'current_question_index',
        'question_started_at',
        'started_at',
        'finished_at',
    ];

    protected $casts = [
        'question_started_at' => 'datetime',
        'started_at' => 'datetime',
        'finished_at' => 'datetime',
    ];

    public function quiz()
    {
        return $this->belongsTo(Quiz::class);
    }

    public function host()
    {
        return $this->belongsTo(User::class, 'host_id');
    }

    public function participants()
    {
        return $this->hasMany(GameParticipant::class)->orderByDesc('total_score');
    }

    public function playerAnswers()
    {
        return $this->hasMany(PlayerAnswer::class);
    }

    public function chatMessages()
    {
        return $this->hasMany(ChatMessage::class);
    }

    public function currentQuestion(): ?Question
    {
        return $this->quiz->questions->get($this->current_question_index);
    }

    public function isWaiting(): bool
    {
        return $this->status === 'waiting';
    }

    public function isActive(): bool
    {
        return $this->status === 'active';
    }

    public function isFinished(): bool
    {
        return $this->status === 'finished';
    }

    public function getRemainingTimeSeconds(): int
    {
        if (!$this->question_started_at || !$this->currentQuestion()) {
            return 0;
        }

        $elapsed = now()->diffInSeconds($this->question_started_at);
        $total = $this->currentQuestion()->timer_seconds;

        return max(0, $total - $elapsed);
    }

    public function getLeaderboard(): \Illuminate\Database\Eloquent\Collection
    {
        return $this->participants()
            ->with('user')
            ->orderByDesc('total_score')
            ->limit(10)
            ->get();
    }
}
