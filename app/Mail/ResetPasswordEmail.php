<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ResetPasswordEmail extends Mailable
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
        return $this->subject('Reset Password - Aplikasi Perpustakaan')
            ->view('emails.reset')
            ->with([
                'name' => $this->name,
                'link' => url('/reset-password/' . $this->token),
            ]);
    }
}
