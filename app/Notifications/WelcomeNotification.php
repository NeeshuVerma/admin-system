<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class WelcomeNotification extends Notification
{
    use Queueable;

    /**
     * Notification kis channel se bhejni hai
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * Database mein kya save hoga
     */
    public function toDatabase(object $notifiable): array
    {
        return [
            'title' => 'Welcome',
            'message' => 'Your account has been created successfully.',
        ];
    }
}
