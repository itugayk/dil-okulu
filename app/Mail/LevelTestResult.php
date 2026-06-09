<?php

namespace App\Mail;

use App\Models\Application;
use App\Models\Package;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class LevelTestResult extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public Application $application,
        public array $result,
        public ?Package $package = null,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Seviye Testi Sonucun: ' . $this->result['code'] . ' — Lingua Dil Akademisi',
        );
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'emails.level-test-result',
        );
    }
}
