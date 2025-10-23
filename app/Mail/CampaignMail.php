<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Mail\Mailables\Content;

class CampaignMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public array $data, public string $template) {}

    public function envelope(): Envelope
    {
        $campaign = $this->data['campaign'] ?? null;

        return new Envelope(
            subject: $campaign?->subject ?? 'Campaign',
            from: new Address(
                $campaign?->from_email ?? config('mail.from.address'),
                config('mail.from.name')
            ),
        );
    }

    public function content(): Content
    {
        $view = view()->exists('emails.'.$this->template)
            ? 'emails.'.$this->template
            : 'emails.default';

        return new Content(
            view: $view,
            with: $this->data
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
