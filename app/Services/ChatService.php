<?php

namespace App\Services;

use App\Models\Conversation;
use App\Models\Message;
use Illuminate\Support\Facades\Auth;

class ChatService
{
    public function sendMessage($receiverId, $messageText)
    {
        $userId = Auth::id();

        $conversation = Conversation::where('type', 'private')
            ->whereHas('participants', function ($q) use ($userId) {
                $q->where('user_id', $userId);
            })
            ->whereHas('participants', function ($q) use ($receiverId) {
                $q->where('user_id', $receiverId);
            })
            ->first();

        if (!$conversation) {
            $conversation = Conversation::create([
                'type' => 'private',
            ]);

            $conversation->participants()->createMany([
                ['user_id' => $userId],
                ['user_id' => $receiverId],
            ]);
        }

        return Message::create([
            'conversation_id' => $conversation->id,
            'sender_id' => $userId,
            'message' => $messageText,
        ]);
    }
}