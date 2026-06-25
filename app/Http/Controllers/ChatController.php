<?php

namespace App\Http\Controllers;

use App\Events\MessageSent;
use App\Models\ChatMessage;
use App\Models\GameSession;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ChatController extends Controller
{
    public function index(GameSession $session)
    {
        $messages = $session->chatMessages()
            ->with(['user', 'recipient'])
            ->where(function ($q) {
                $q->where('is_private', false)
                    ->orWhere('user_id', Auth::id())
                    ->orWhere('recipient_id', Auth::id());
            })
            ->latest()
            ->limit(50)
            ->get()
            ->reverse()
            ->values();

        return response()->json($messages);
    }

    public function store(Request $request, GameSession $session)
    {
        $data = $request->validate([
            'message' => ['required', 'string', 'max:500'],
            'recipient_id' => ['nullable', 'integer', 'exists:users,id'],
        ]);

        $filteredMessage = ChatMessage::filterMessage($data['message']);

        $chatMessage = ChatMessage::create([
            'game_session_id' => $session->id,
            'user_id' => Auth::id(),
            'recipient_id' => $data['recipient_id'] ?? null,
            'message' => $filteredMessage,
            'is_private' => isset($data['recipient_id']),
            'sent_at' => now(),
        ]);

        $chatMessage->load(['user', 'recipient']);

        broadcast(new MessageSent($chatMessage))->toOthers();

        return response()->json($chatMessage, 201);
    }

    public function destroy(GameSession $session, ChatMessage $message)
    {
        $this->authorize('moderate', $session);

        $message->update(['is_deleted' => true]);

        return response()->json(['success' => true]);
    }
}
