<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GameParticipant extends Model
{
    use HasFactory;

    protected $fillable = [
        'game_session_id',
        'user_id',
        'total_score',
        'correct_answers',
        'wrong_answers',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function gameSession()
    {
        return $this->belongsTo(GameSession::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function addScore(int $points): void
    {
        $this->increment('total_score', $points);
    }

    public function incrementCorrect(): void
    {
        $this->increment('correct_answers');
    }

    public function incrementWrong(): void
    {
        $this->increment('wrong_answers');
    }
}
