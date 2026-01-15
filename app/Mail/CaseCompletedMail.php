<?php
namespace App\Mail;
use Carbon\Carbon;
use App\Models\User;
use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Queue\SerializesModels;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Contracts\Queue\ShouldQueue;

class CaseCompletedMail extends Mailable implements ShouldQueue {
  use Queueable, SerializesModels;

  protected $user;

  protected $order;

  /**
   * Create a new message instance.
   */
  public function __construct(User $user, Order $order) {
    $this->user = $user;

    $this->order = $order;
  }

  /**
   * Get the message envelope.
   */
  public function envelope(): Envelope {
    return new Envelope(
      subject: 'Pharmacy Order Shipped',
    );
  }

  /**
   * Get the message content definition.
   */
  public function content(): Content {
    return new Content(
      view: 'vendor.notifications.shopping-details',
      with: [
        'name' => (empty($this->user->first_name) && empty($this->user->last_name)) ? 'Patient' : $this->user->name,
        'trackingNumber' => $this->order->tracking_number
      ]
    );
  }

  /**
   * Get the attachments for the message.
   *
   * @return array<int, \Illuminate\Mail\Mailables\Attachment>
   */
  public function attachments(): array {
    return [];
  }
}