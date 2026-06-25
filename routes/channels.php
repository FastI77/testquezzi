<?php

use App\Models\GameSession;
use Illuminate\Support\Facades\Broadcast;

/*
|--------------------------------------------------------------------------
| Broadcast Channels
|--------------------------------------------------------------------------
*/

Broadcast::channel('game.{sessionId}', function ($user, int $sessionId) {
    $session = GameSession::find($sessionId);

    if (!$session) {
        return false;
    }

    // Host or participant can join the presence channel
    $isHost = $user->id === $session->host_id;
    $isParticipant = $session->participants()->where('user_id', $user->id)->exists();

    if ($isHost || $isParticipant) {
        return [
            'id' => $user->id,
            'name' => $user->name,
            'is_host' => $isHost,
        ];
    }

    return false;
});

Broadcast::channel('App.Models.User.{id}', function ($user, int $id) {
    return (int) $user->id === $id;
});
