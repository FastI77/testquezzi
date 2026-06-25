<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Quiz extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'title',
        'description',
        'rules',
        'rounds',
        'status',
        'cover_image',
        'join_code',
    ];

    protected static function boot(): void
    {
        parent::boot();

        static::creating(function (Quiz $quiz) {
            $quiz->join_code = strtoupper(Str::random(6));
        });
    }

    public function author()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function questions()
    {
        return $this->hasMany(Question::class)->orderBy('order');
    }

    public function gameSessions()
    {
        return $this->hasMany(GameSession::class);
    }

    public function isDraft(): bool
    {
        return $this->status === 'draft';
    }

    public function isLive(): bool
    {
        return $this->status === 'live';
    }

    public function questionsCount(): int
    {
        return $this->questions()->count();
    }
}
