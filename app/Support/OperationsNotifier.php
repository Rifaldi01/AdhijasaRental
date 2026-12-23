<?php

namespace App\Support;

use App\Models\User;
use App\Notifications\OperationsNotification;
use Illuminate\Support\Facades\Notification;

class OperationsNotifier
{
    public static function roles(array $roles, string $title, string $message, string $url, string $level = 'info'): void
    {
        $users = User::role($roles)->get();
        Notification::send($users, new OperationsNotification($title, $message, $url, $level));
    }

    public static function user(?User $user, string $title, string $message, string $url, string $level = 'info'): void
    {
        if ($user) $user->notify(new OperationsNotification($title, $message, $url, $level));
    }
}
