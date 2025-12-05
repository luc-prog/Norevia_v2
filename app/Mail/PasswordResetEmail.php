<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class PasswordResetEmail extends Mailable
{
    use Queueable, SerializesModels;

    public $user;
    public $resetCode;

    public function __construct($user, $resetCode)
    {
        $this->user = $user;
        $this->resetCode = $resetCode;
    }

    public function build()
    {
        return $this->subject('Réinitialisation de votre mot de passe - NOREVIA')
                    ->view('emails.password-reset')
                    ->with([
                        'user' => $this->user,
                        'code' => $this->resetCode
                    ]);
    }
}