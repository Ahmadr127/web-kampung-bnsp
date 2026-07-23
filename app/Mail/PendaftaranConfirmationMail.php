<?php

namespace App\Mail;

use App\Models\Pendaftaran;
use App\Models\Setting;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class PendaftaranConfirmationMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public Pendaftaran $pendaftaran,
        public Setting $setting,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Konfirmasi Pendaftaran Lomba - '.$this->setting->nama_kampung,
        );
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'emails.pendaftaran-confirmation',
        );
    }
}
