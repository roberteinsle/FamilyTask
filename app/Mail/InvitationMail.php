<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class InvitationMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public string $url, public string $inviterName, public string $familyName) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: __(':name invited you to :family on :app', ['name' => $this->inviterName, 'family' => $this->familyName, 'app' => config('app.name')]),
        );
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'mail.invitation',
            with: ['days' => (int) config('familytask.invitation_ttl_days')],
        );
    }
}
