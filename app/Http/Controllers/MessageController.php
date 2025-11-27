<?php

namespace App\Http\Controllers;

use App\Models\Conversation;
use App\Models\Message;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class MessageController extends Controller
{
    // Show inbox (list of conversations)
    public function index()
    {
        $conversations = Conversation::forUser(Auth::id())
            ->with(['userOne', 'userTwo', 'lastMessage'])
            ->orderBy('last_message_at', 'desc')
            ->paginate(20);

        return view('messages.index', compact('conversations'));
    }

    // Show conversation with specific user
    public function show($userId)
    {
        $otherUser = User::findOrFail($userId);

        // Prevent viewing/starting message threads with suspended users
        if ($otherUser->is_banned) {
            return redirect()->route('messages.index')->with('error', 'That account has been suspended and cannot be messaged.');
        }
        
        // Find or create conversation
        $conversation = $this->findOrCreateConversation(Auth::id(), $userId);
        
        // Get messages
        $messages = $conversation->messages()
            ->with('sender')
            ->orderBy('created_at', 'asc')
            ->get();
        
        // Mark messages as read
        $conversation->messages()
            ->where('sender_id', $userId)
            ->where('is_read', false)
            ->update(['is_read' => true]);

        return view('messages.show', compact('conversation', 'messages', 'otherUser'));
    }

    // Send message
    public function store(Request $request, $userId)
    {
        $request->validate([
            'message' => 'required|string|max:2000'
        ]);

        $otherUser = User::findOrFail($userId);

        // Prevent sending messages to suspended users
        if ($otherUser->is_banned) {
            return back()->with('error', 'That account has been suspended and cannot receive messages.');
        }

        $conversation = $this->findOrCreateConversation(Auth::id(), $userId);

        $message = Message::create([
            'conversation_id' => $conversation->id,
            'sender_id' => Auth::id(),
            'message' => $request->message
        ]);

        // Update conversation last_message_at
        $conversation->update([
            'last_message_at' => now()
        ]);

        return back()->with('success', 'Message sent!');
    }

    // Helper: Find or create conversation between two users
    private function findOrCreateConversation($userOneId, $userTwoId)
    {
        // Ensure user_one_id is always smaller for consistency
        $ids = [$userOneId, $userTwoId];
        sort($ids);

        return Conversation::firstOrCreate([
            'user_one_id' => $ids[0],
            'user_two_id' => $ids[1]
        ], [
            'last_message_at' => now()
        ]);
    }

    // Get unread messages count for navbar badge
    public function unreadCount()
    {
        $count = Message::whereHas('conversation', function($query) {
                $query->forUser(Auth::id());
            })
            ->where('sender_id', '!=', Auth::id())
            ->where('is_read', false)
            ->count();

        return response()->json(['count' => $count]);
    }
}
