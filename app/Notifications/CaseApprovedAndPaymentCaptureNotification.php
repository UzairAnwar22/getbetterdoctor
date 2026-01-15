<?php

namespace App\Notifications;

use App\Models\User;
use App\Models\Cases;
use Illuminate\Bus\Queueable;
use App\Mail\CaseApprovedAndPaymentCaptureMail;
use App\Models\Order;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;

class CaseApprovedAndPaymentCaptureNotification extends Notification implements ShouldQueue
{
    use Queueable;

    protected $user;
    protected $case;
    protected $order;

    /**
     * Create a new notification instance.
     */
    public function __construct(User $user, Cases $case, Order $order)
    {
        $this->user = $user;
        $this->case = $case;
        $this->order = $order;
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
        return (new CaseApprovedAndPaymentCaptureMail($this->user, $this->case, $this->order))->to($this->user->email);
    }
}
