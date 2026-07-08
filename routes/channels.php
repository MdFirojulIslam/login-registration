<?php

use Illuminate\Support\Facades\Broadcast;

// 👉 Real-time event broadcasting (WebSocket)
// 👉 Private chat system
// 👉 Notification system
// 👉 Live update (like: typing indicator, online users)
// 👉 User authorization for channels

Broadcast::channel('App.Models.User.{id}', function ($user, $id) {
    return (int) $user->id === (int) $id;
});
