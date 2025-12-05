<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class VerificationEmail extends Mailable
{
    use Queueable, SerializesModels;

    public $user;
    public $verificationCode;

    public function __construct($user)
    {
        $this->user = $user;
        $this->verificationCode = $user->verification_code;
    }

    public function build()
    {
        return $this->subject('Vérification de votre email - NOREVIA')
                    ->view('emails.verification')
                    ->with([
                        'user' => $this->user,
                        'code' => $this->verificationCode
                    ]);
    }
}