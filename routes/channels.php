<?php

use Illuminate\Support\Facades\Broadcast;

Broadcast::channel('App.Models.User.{id}', function ($user, $id) {
    return (int) $user->id === (int) $id;
});



Broadcast::channel('chat.{userId}', function ($user, $userId) {
    return (int) $user->id === (int) $userId;
});
Broadcast::channel('typing.{receiverId}', function ($user, $receiverId) {
    return (int) $user->id === (int) $receiverId;
});
Broadcast::channel('chatseen.{senderId}', function ($user, $senderId) {
    return (int) $user->id === (int) $senderId;
});
Broadcast::channel('unread-messages.{currentUserId}', function ($user, $currentUserId) {
    return (int) $user->id === (int) $currentUserId;
});