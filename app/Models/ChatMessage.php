<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ChatMessage extends Model
{
    use HasFactory;

    protected $fillable = [
        'game_session_id',
        'user_id',
        'recipient_id',
        'message',
        'is_private',
        'is_deleted',
        'sent_at',
    ];

    protected $casts = [
        'is_private' => 'boolean',
        'is_deleted' => 'boolean',
        'sent_at' => 'datetime',
    ];

    protected static array $bannedWords = [
        'badword1', 'badword2',
    ];

    public function gameSession()
    {
        return $this->belongsTo(GameSession::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function recipient()
    {
        return $this->belongsTo(User::class, 'recipient_id');
    }

    public static function filterMessage(string $message): string
    {
        foreach (self::$bannedWords as $word) {
            $replacement = str_repeat('*', strlen($word));
            $message = str_ireplace($word, $replacement, $message);
        }
        return $message;
    }

    public function getDisplayMessageAttribute(): string
    {
        if ($this->is_deleted) {
            return '[сообщение удалено]';
        }
        return $this->message;
    }
}
