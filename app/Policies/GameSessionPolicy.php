<?php

namespace App\Policies;

use App\Models\GameSession;
use App\Models\User;

class GameSessionPolicy
{
    public function view(User $user, GameSession $session): bool
    {
        return $user->id === $session->host_id
            || $session->participants()->where('user_id', $user->id)->exists()
            || $user->isAdmin();
    }

    public function host(User $user, GameSession $session): bool
    {
        return $user->id === $session->host_id || $user->isAdmin();
    }

    public function moderate(User $user, GameSession $session): bool
    {
        return $user->id === $session->host_id || $user->isModerator();
    }
}
