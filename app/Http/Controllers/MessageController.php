<?php

namespace App\Http\Controllers;

use App\Models\Message;
use App\Models\Property;
use App\Models\User;
use Illuminate\Http\Request;

class MessageController extends Controller
{
    // Agent — grouped conversations dekhe
    public function index()
    {
        $conversations = Message::with(['property', 'sender'])
            ->whereNull('parent_id')
            ->where('receiver_id', auth()->id())
            ->select('property_id', 'sender_id')
            ->selectRaw('MAX(id) as last_message_id')
            ->selectRaw('COUNT(*) as message_count')
            ->groupBy('property_id', 'sender_id')
            ->latest('last_message_id')
            ->get()
            ->map(function ($item) {
                $item->last_message = Message::with(['property', 'sender'])
                    ->find($item->last_message_id);
                return $item;
            });

        return view('messages.index', compact('conversations'));
    }

    // User message bheje
    public function store(Request $request, $id)
    {
        $request->validate([
            'message' => 'required|string|max:1000',
        ]);

        $property = Property::findOrFail($id);

        Message::create([
            'parent_id'   => null,
            'property_id' => $property->id,
            'sender_id'   => auth()->id(),
            'receiver_id' => $property->user_id,
            'message'     => $request->message,
            'is_read'     => false,
        ]);

        return redirect()
            ->route('conversation', [$property->id, auth()->id()])
            ->with('success', 'Message sent!');
    }

    // Conversation — property_id + user_id
    public function conversation($property_id, $user_id)
    {
        $property = Property::with('user')->findOrFail($property_id);
        $user     = User::findOrFail($user_id);

        $messages = Message::with(['sender', 'receiver', 'replies.sender'])
            ->where('property_id', $property_id)
            ->whereNull('parent_id')
            ->where(function ($q) use ($user_id) {
                $q->where('sender_id', $user_id)
                    ->orWhere('receiver_id', $user_id);
            })
            ->oldest()
            ->get();

        // Mark as read
        Message::where('property_id', $property_id)
            ->where('receiver_id', auth()->id())
            ->where('is_read', false)
            ->update(['is_read' => true]);

        // Agent ya User — alag view
        if (auth()->user()->isAdmin() || auth()->user()->isAgent()) {
            return view(
                'messages.conversationagent',
                compact('property', 'user', 'messages')
            );
        }

        return view(
            'messages.conversationuser',
            compact('property', 'user', 'messages')
        );
    }

    // Reply
    public function reply(Request $request, $property_id, $user_id)
    {
        $request->validate([
            'message' => 'required|string|max:1000',
        ]);

        $property = Property::findOrFail($property_id);

        $receiverId = auth()->user()->isAgent() || auth()->user()->isAdmin()
            ? $user_id
            : $property->user_id;

        $parentMessage = Message::where('property_id', $property_id)
            ->whereNull('parent_id')
            ->where(function ($q) use ($user_id) {
                $q->where('sender_id', $user_id)
                    ->orWhere('receiver_id', $user_id);
            })
            ->latest()
            ->first();

        Message::create([
            'parent_id'   => $parentMessage ? $parentMessage->id : null,
            'property_id' => $property_id,
            'sender_id'   => auth()->id(),
            'receiver_id' => $receiverId,
            'message'     => $request->message,
            'is_read'     => false,
        ]);

        return back()->with('success', 'Message sent!');
    }
}