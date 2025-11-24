<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Message;
use App\Events\MessageSent;

class ChatController extends Controller
{
    public function index()
    {
        // Load last 50 messages with user info
        $messages = \App\Models\Message::with('user')->latest()->take(50)->get()->reverse();

        return view('chat', compact('messages'));
    }

    public function send(Request $request)
    {
        try {
            $message = Message::create([
                'user_id' => auth()->id(),
                'message' => $request->message,
            ]);

            $messageData = [
                'user' => auth()->user()->name,
                'text' => $message->message,
                'time' => $message->created_at->format('H:i'),
            ];

            \Log::info('Broadcasting message:', $messageData); // Check logs
            broadcast(new MessageSent($messageData));

            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            \Log::error('Send message error:', ['error' => $e->getMessage()]);
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function authPresence(Request $request)
    {
        return \App\Events\UserActivity::auth($request);
    }

    public function onlineUsers()
    {
        $onlineUsers = \App\Models\User::online()
            ->where('id', '!=', auth()->id())
            ->get(['id', 'name', 'last_activity']);

        return response()->json($onlineUsers);
    }

}

