<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Mail\Mailables\Attachment;

class DokumenBaruMail extends Mailable
{
    use Queueable, SerializesModels;

    public $user;
    public $dokumen;
    public $filePath;

    /**
     * Create a new message instance.
     */
    public function __construct($user, $dokumen, $filePath)
    {
        $this->user = $user;
        $this->dokumen = $dokumen;
        $this->filePath = $filePath;
    }

    /**
     * Get the message envelope (Subjek Email).
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Dokumen Baru: ' . $this->dokumen->tipe_dokumen,
        );
    }

    /**
     * Get the message content definition (Tampilan Email).
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.dokumen_baru',
        );
    }

    /**
     * Get the attachments for the message (Lampiran File).
     */
    public function attachments(): array
    {
        // Mengambil file langsung dari disk 'dokumen_rahasia' yang kita buat sebelumnya
        return [
            Attachment::fromStorageDisk('dokumen_rahasia', $this->filePath)
                ->as($this->dokumen->file_name)
        ];
    }
}