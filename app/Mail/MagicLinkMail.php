<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class MagicLinkMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public string $url, public bool $isRegistration) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: $this->isRegistration
                ? __('Complete your registration at :app', ['app' => config('app.name')])
                : __('Your sign-in link for :app', ['app' => config('app.name')]),
        );
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'mail.magic-link',
            with: ['minutes' => (int) config('familytask.magic_link_ttl')],
        );
    }
}
