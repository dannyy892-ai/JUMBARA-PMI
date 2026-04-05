<?php

namespace App\Mail;

use App\Models\Team;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class TeamRegisteredMail extends Mailable
{
    use Queueable, SerializesModels;

    public Team $team;

    public function __construct(Team $team)
    {
        $this->team = $team;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Pendaftaran JUMBARA Berhasil'
        );
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'emails.team_registered',
            with: [
                'team' => $this->team,
            ],
        );
    }

    public function attachments(): array
    {
        return []; // 🔥 QR dihapus total
    }
}