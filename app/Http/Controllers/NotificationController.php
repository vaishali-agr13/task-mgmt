<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class NotificationController extends Controller
{

    public function index()
    {
        $user = auth()->user();
        $notifications = $user->notifications;
        // unread notifications ko read mark karo
        // $user->unreadNotifications->markAsRead();
        $user->unreadNotifications()->update(['read_at' => now()]);

        return view('notifications.index', compact('notifications'));
    }

    public function getUserNotification(){
        $user = auth()->user();
        $notifications = $user->notifications;
        // unread notifications ko read mark karo
        $user->unreadNotifications()->update(['read_at' => now()]);


        return view('notifications.user_notification', compact('notifications'));
    }
    
}