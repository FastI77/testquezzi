<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Question extends Model
{
    use HasFactory;

    protected $fillable = [
        'quiz_id',
        'body',
        'timer_seconds',
        'order',
        'media_path',
        'media_type',
    ];

    public function quiz()
    {
        return $this->belongsTo(Quiz::class);
    }

    public function answers()
    {
        return $this->hasMany(Answer::class)->orderBy('order');
    }

    public function correctAnswer()
    {
        return $this->hasOne(Answer::class)->where('is_correct', true);
    }

    public function playerAnswers()
    {
        return $this->hasMany(PlayerAnswer::class);
    }

    public function getMediaUrlAttribute(): ?string
    {
        if (!$this->media_path) {
            return null;
        }
        return asset('storage/' . $this->media_path);
    }

    public function getAnswerStats(int $gameSessionId): array
    {
        $total = PlayerAnswer::where('game_session_id', $gameSessionId)
            ->where('question_id', $this->id)
            ->count();

        $stats = [];
        foreach ($this->answers as $answer) {
            $count = PlayerAnswer::where('game_session_id', $gameSessionId)
                ->where('question_id', $this->id)
                ->where('answer_id', $answer->id)
                ->count();

            $stats[] = [
                'answer_id' => $answer->id,
                'body' => $answer->body,
                'is_correct' => $answer->is_correct,
                'count' => $count,
                'percent' => $total > 0 ? round($count / $total * 100) : 0,
            ];
        }

        return $stats;
    }
}
