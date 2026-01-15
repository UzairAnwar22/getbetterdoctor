<?php
namespace App\Notifications;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use App\Mail\CaseApprovedMail;
use App\Models\User;

class CaseApprovedNotification extends Notification implements ShouldQueue {
  use Queueable;

  protected $user;

  /**
   * Create a new notification instance.
   */
  public function __construct(User $user) {
    $this->user = $user;
  }

  /**
   * Get the notification's delivery channels.
   *
   * @return array<int, string>
   */
  public function via(object $notifiable): array {
    return ['mail'];
  }

  /**
   * Get the mail representation of the notification.
   */
  public function toMail(object $notifiable) {
    return (new CaseApprovedMail($this->user))->to($this->user->email);
  }
}