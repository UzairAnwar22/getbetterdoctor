<?php
namespace App\Notifications;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use App\Mail\PackageDeliveredMail;
use App\Models\User;
use App\Models\Order;

class PackageDeliveredNotification extends Notification implements ShouldQueue {
  use Queueable;

  protected $user;

  protected $order;

  /**
   * Create a new notification instance.
   */
  public function __construct(User $user, Order $order) {
    $this->user = $user;

    $this->order = $order;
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
    return (new PackageDeliveredMail($this->user, $this->order))->to($this->user->email);
  }
}