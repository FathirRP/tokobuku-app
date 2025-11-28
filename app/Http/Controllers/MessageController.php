<?php

namespace App\Http\Controllers;

use App\Models\Message;
use Illuminate\Http\Request;

class MessageController extends Controller
{
    /**
     * Display user's messages
     */
    public function index()
    {
        $messages = Message::where('user_id', auth()->id())
            ->mainMessages()
            ->with(['replies'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('messages.index', compact('messages'));
    }

    /**
     * Show create message form
     */
    public function create()
    {
        return view('messages.create');
    }

    /**
     * Store new message
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'subject' => 'required|string|max:255',
            'content' => 'required|string|max:2000',
        ]);

        Message::create([
            'user_id' => auth()->id(),
            'sender_type' => 'user',
            'subject' => $validated['subject'],
            'content' => $validated['content'],
            'is_read' => false,
        ]);

        return redirect()->route('messages.index')->with('success', 'Pesan berhasil dikirim! Admin akan segera membalas.');
    }

    /**
     * Show message detail with conversation
     */
    public function show(Message $message)
    {
        // Check ownership
        if ($message->user_id !== auth()->id()) {
            abort(403);
        }

        // Mark admin replies as read
        $message->replies()->where('sender_type', 'admin')->update(['is_read' => true]);

        $message->load(['replies.user']);

        // Get conversation (all replies)
        $conversation = $message->replies()->orderBy('created_at', 'asc')->get();

        return view('messages.show', compact('message', 'conversation'));
    }

    /**
     * Reply to admin's message
     */
    public function reply(Request $request, Message $message)
    {
        // Check ownership
        if ($message->user_id !== auth()->id()) {
            abort(403);
        }

        $validated = $request->validate([
            'content' => 'required|string|max:2000',
        ]);

        Message::create([
            'user_id' => auth()->id(),
            'parent_id' => $message->id,
            'sender_type' => 'user',
            'subject' => 'Re: ' . $message->subject,
            'content' => $validated['content'],
            'is_read' => false,
        ]);

        return redirect()->route('messages.show', $message)->with('success', 'Balasan berhasil dikirim!');
    }
}
