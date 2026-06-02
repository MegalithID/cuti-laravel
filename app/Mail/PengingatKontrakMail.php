<?php

namespace App\Mail;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class PengingatKontrakMail extends Mailable
{
    use Queueable, SerializesModels;

    public $user;
    public $sisahari;
    

    public function __construct(User $user, $sisahari)
    {
        $this->user = $user;
        $this->sisahari = $sisahari;
    }

    public function build()
    {
        return $this->subject("Pemberitahuan: Masa kontrak tinggal $this->sisahari hari lagi")
                    ->view('emails,pengingat_kontrak');
    }

 
}
