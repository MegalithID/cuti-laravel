<?php

namespace App\Mail;

use App\Models\Cuti;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class CutiNotificationMail extends Mailable
{
    use Queueable, SerializesModels;

    public $cuti;

    public function __construct(Cuti $cuti)
    {
        $this->cuti = $cuti;
    }

    public function build()
    {
        return $this->subject('Pemberitahuan: Ada Pengajuan Cuti Menunggu Persetujuan Anda')
                    ->view('emails.cuti_notification');
    }
}