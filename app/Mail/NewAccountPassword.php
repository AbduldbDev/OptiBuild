<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class NewAccountPassword extends Mailable
{
    use Queueable, SerializesModels;
    public function __construct(public string $password, public $user) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'New Account Created');
    }

    public function content(): Content
    {
        return new Content(view: 'emails.new-account-password');
    }

    public function attachments(): array
    {
        return [];
    }
}
