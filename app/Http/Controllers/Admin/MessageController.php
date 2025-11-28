<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Message;
use Illuminate\Http\Request;

class MessageController extends Controller
{
    /**
     * Display all messages from users
     */
    public function index()
    {
        $messages = Message::mainMessages()
            ->with(['user', 'replies'])
            ->orderBy('is_read', 'asc')
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        $unreadCount = Message::mainMessages()->unread()->count();

        return view('admin.messages.index', compact('messages', 'unreadCount'));
    }

    /**
     * Show message detail with conversation
     */
    public function show(Message $message)
    {
        // Mark as read
        if (!$message->is_read) {
            $message->update(['is_read' => true]);
        }

        // Mark all user replies as read
        $message->replies()->where('sender_type', 'user')->update(['is_read' => true]);

        $message->load(['user', 'replies']);

        // Get conversation (all replies)
        $conversation = $message->replies()->orderBy('created_at', 'asc')->get();

        return view('admin.messages.show', compact('message', 'conversation'));
    }

    /**
     * Reply to user's message
     */
    public function reply(Request $request, Message $message)
    {
        $validated = $request->validate([
            'content' => 'required|string|max:2000',
        ]);

        // Create reply
        Message::create([
            'user_id' => $message->user_id,
            'parent_id' => $message->id,
            'sender_type' => 'admin',
            'subject' => 'Re: ' . $message->subject,
            'content' => $validated['content'],
            'is_read' => false,
        ]);

        // Update parent message
        $message->update([
            'replied_at' => now(),
        ]);

        return redirect()->route('admin.messages.show', $message)->with('success', 'Balasan berhasil dikirim ke pelanggan!');
    }

    /**
     * Delete message
     */
    public function destroy(Message $message)
    {
        $message->delete();

        return redirect()->route('admin.messages.index')->with('success', 'Pesan berhasil dihapus!');
    }
}
