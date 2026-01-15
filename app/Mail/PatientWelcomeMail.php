<?php

namespace App\Mail;

use Carbon\Carbon;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Queue\SerializesModels;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Contracts\Queue\ShouldQueue;

class PatientWelcomeMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    protected $user;

    /**
     * Create a new message instance.
     */
    public function __construct(User $user)
    {
        $this->user = $user;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Welcome to ' . config('app.name'),
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        $token = null;

        $actionText = 'Login';
        $actionUrl = route('login');

        if ($this->user->is_complete == 0) {
            $tokenData = [
                'uid' => $this->user->id,
                'exp' => Carbon::now()->addDays(7)->timestamp, // Set expiration to 7 days from now
            ];
            $token = Crypt::encrypt(json_encode($tokenData));
            $actionUrl = route('patient.complete-profile', ['token' => $token, 'action' => 'update-password']);
            $actionText = 'Login';
        }

        return new Content(
            view: 'vendor.notifications.templates.patient.welcome',
            with: [
                'name' => (empty($this->user->first_name) && empty($this->user->last_name)) ? 'Patient' : $this->user->name,
                'email' => $this->user->email,
                // 'actionUrl' => $actionUrl,
                // 'actionText' => $actionText,
            ]
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}
