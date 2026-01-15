<?php

namespace App\Notifications;

use App\Mail\CaseCreateMail;
use App\Models\User;
use App\Models\Cases;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;

class CaseCreateNotification extends Notification implements ShouldQueue
{
    use Queueable;

    protected $user;
    protected $case;

    /**
     * Create a new notification instance.
     */
    public function __construct(User $user, Cases $case)
    {
        $this->user = $user;
        $this->case = $case;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable)
    {
        return (new CaseCreateMail($this->user, $this->case))->to($this->user->email);
    }
}
