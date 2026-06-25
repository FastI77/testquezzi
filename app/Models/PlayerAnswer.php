<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PlayerAnswer extends Model
{
    use HasFactory;

    protected $fillable = [
        'game_session_id',
        'user_id',
        'question_id',
        'answer_id',
        'is_correct',
        'time_taken_ms',
        'score_earned',
        'is_fastest',
        'answered_at',
    ];

    protected $casts = [
        'is_correct' => 'boolean',
        'is_fastest' => 'boolean',
        'answered_at' => 'datetime',
    ];

    public function gameSession()
    {
        return $this->belongsTo(GameSession::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function question()
    {
        return $this->belongsTo(Question::class);
    }

    public function answer()
    {
        return $this->belongsTo(Answer::class);
    }

    public static function calculateScore(int $remainingSeconds, bool $isCorrect, bool $isFastest): int
    {
        if (!$isCorrect) {
            return -5;
        }

        $baseScore = $remainingSeconds;
        $bonus = $isFastest ? 20 : 0;

        return $baseScore + $bonus;
    }
}
