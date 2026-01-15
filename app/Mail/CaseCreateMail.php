<?php

namespace App\Mail;

use App\Models\User;
use App\Models\Cases;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Queue\SerializesModels;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Contracts\Queue\ShouldQueue;

class CaseCreateMail extends Mailable
{
    use Queueable, SerializesModels;

    protected $user;
    protected $case;

    /**
     * Create a new message instance.
     */
    public function __construct(User $user, Cases $case)
    {
        $this->user = $user;
        $this->case = $case;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Case Registration Confirmation',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'vendor.notifications.templates.case.create',
            with: [
                'name' => $this->user->name,
                'caseNo' => $this->case->case_no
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
