<?php

namespace App\Http\Controllers;

use App\Models\Message;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    /**
     * Display about us page
     */
    public function about()
    {
        return view('about');
    }

    /**
     * Display contact page
     */
    public function contact()
    {
        return view('contact');
    }

    /**
     * Store contact message
     */
    public function sendMessage(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'subject' => 'required|string|max:255',
            'message' => 'required|string|max:1000',
        ]);

        // Map 'message' to 'content' for database
        Message::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'subject' => $validated['subject'],
            'content' => $validated['message'],
            'user_id' => auth()->check() ? auth()->id() : null,
            'sender_type' => 'user',
        ]);

        return redirect()->back()->with('success', 'Pesan Anda berhasil dikirim! Kami akan segera merespon.');
    }

    /**
     * Display messages for admin
     */
    public function messages()
    {
        $messages = Message::with('user')
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('admin.messages.index', compact('messages'));
    }
}
