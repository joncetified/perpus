<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ActivationEmail extends Mailable
{
    use Queueable, SerializesModels;

    public $name;

    public $token;

    public function __construct($name, $token)
    {
        $this->name = $name;
        $this->token = $token;
    }

    public function build()
    {
        return $this->subject('Aktivasi Akun - Aplikasi Perpustakaan')
            ->view('emails.activation')
            ->with([
                'name' => $this->name,
                'token' => $this->token,
            ]);
    }
}
