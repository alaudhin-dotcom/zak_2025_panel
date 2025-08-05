<?php

namespace App\Http\Controllers\chat;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Events\MessageSent;
use App\Events\ChatEvent;
use App\Events\MessageSeen;
use App\Events\UnreadMessageCountUpdated;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use App\Models\ChatMessage;
use App\Models\UserUnreadCount;
use App\Models\Attachment;

use App\Jobs\StoreChatMessage;

class ChatController extends Controller
{
    public function index()
    {
        $auth_id = Auth::id();
        $users = User::leftJoin('user_unread_counts', function ($join) use ($auth_id) {
            $join->on('users.id', '=', 'user_unread_counts.sender_id')
                ->where('user_unread_counts.receiver_id', $auth_id);
        })
            ->where('users.id', '!=', $auth_id)->select(
                'users.id',
                'users.name',
                'users.email',
                'users.profile_photo_path',
                'user_unread_counts.unread_count'
            )->get();
        // echo '<pre>';
        // print_r($users);
        return view('chat.app-chat', compact('users'));
    }

    public function sendMessage(Request $request)
    {
        $from = Auth::id();
        $to = $request->to;
        $message = $request->message;

        $request->validate([
            'attachments.*' => 'file|mimes:jpg,jpeg,png,gif,mp4,avi,pdf,doc,docx,zip|max:10240', // Max 10MB per file
        ], [
            'attachments.*.mimes' => 'Only JPG, PNG, GIF, MP4, AVI, PDF, DOC, DOCX, and ZIP files are allowed.',
            'attachments.*.max' => 'Each file must be less than 10MB.',
        ]);
        $userUnreadCount = UserUnreadCount::firstOrCreate(
            ['receiver_id' => $to, 'sender_id' => $from],
            ['unread_count' => 0]
        );
        $userUnreadCount->increment('unread_count');

        $attachments = [];
        if ($request->hasFile('attachments')) {
            foreach ($request->file('attachments') as $file) {
                $filePath = $file->store('attachments', 'public');
                $fileType = $file->getClientMimeType();
                $fileName = $file->getClientOriginalName();

                $attachments[] = [
                    'file_name' => $fileName,
                    'file_path' => asset("storage/$filePath"),
                    'file_type' => $fileType
                ];
            }
        }


        StoreChatMessage::dispatch($from, $to, $message, $attachments); // save the messages job
        // Broadcast message
        broadcast(new ChatEvent($message, $from, $to, $attachments))->toOthers(); //send the message to receiver
        broadcast(new UnreadMessageCountUpdated($from, $to))->toOthers(); // message count update
        return response()->json(['message' => $message, 'from' => $from, 'to' => $to, 'attachments' => $attachments]);
    }
    public function getMessages($receiverId)
    {
        $currentUserId = Auth::id();

        // Fetch messages between the logged-in user and the receiver
        $messages = ChatMessage::where(function ($query) use ($currentUserId, $receiverId) {
            $query->where('sender_id', $currentUserId)->where('receiver_id', $receiverId);
        })
            ->orWhere(function ($query) use ($currentUserId, $receiverId) {
                $query->where('sender_id', $receiverId)->where('receiver_id', $currentUserId);
            })
            ->orderBy('created_at', 'desc')->limit(15)
            ->with('attachments')
            ->get();

        return response()->json($messages);
    }

    public function markAsSeen(Request $request)
    {
        $receiverId = Auth::id();
        ChatMessage::where('sender_id', $request->sender_id)
            ->where('receiver_id', $receiverId)
            ->where('seen', false)
            ->update(['seen' => true]);

        UserUnreadCount::where('receiver_id', $receiverId)
            ->where('sender_id', $request->sender_id)
            ->update(['unread_count' => 0]);

        // Notify sender that messages were seen
        broadcast(new MessageSeen($request->sender_id, $receiverId))->toOthers();

        broadcast(new UnreadMessageCountUpdated($request->sender_id, $receiverId))->toOthers();

        return response()->json(['success' => true]);
    }
}
