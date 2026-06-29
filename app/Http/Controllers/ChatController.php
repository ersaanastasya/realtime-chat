<?php

namespace App\Http\Controllers;

use App\Models\Message;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ChatController extends Controller
{
    /**
     * Halaman utama chat
     */
    public function index()
    {
        $users = User::where('id', '!=', Auth::id())->get();

        return view('chat.index', [
            'users' => $users,
            'selectedUser' => null,
            'messages' => collect(),
        ]);
    }

    /**
     * Membuka percakapan dengan user tertentu
     */
    public function show(User $user)
    {
        $users = User::where('id', '!=', Auth::id())->get();

        $messages = Message::where(function ($query) use ($user) {
            $query->where('sender_id', Auth::id())
                  ->where('receiver_id', $user->id);
        })
        ->orWhere(function ($query) use ($user) {
            $query->where('sender_id', $user->id)
                  ->where('receiver_id', Auth::id());
        })
        ->orderBy('created_at')
        ->get();

        return view('chat.index', [
            'users' => $users,
            'selectedUser' => $user,
            'messages' => $messages,
        ]);
    }

    /**
     * Mengirim pesan
     */
    public function send(Request $request, User $user)
    {
        $request->validate([
            'message' => 'required|string|max:1000',
        ]);

        Message::create([
            'sender_id' => Auth::id(),
            'receiver_id' => $user->id,
            'message' => $request->message,
            'is_read' => false,
        ]);

        return redirect()->route('chat.show', $user->id);
    }
}