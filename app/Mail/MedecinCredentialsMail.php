<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class MedecinCredentialsMail extends Mailable
{
    use Queueable, SerializesModels;

    public $name;
    public $password;

    public function __construct($name, $password)
    {
        $this->name = $name;
        $this->password = $password;
    }

    public function build()
    {
        return $this->subject('Vos identifiants de connexion - Clinique')
                    ->markdown('emails.medecin_credentials');
    }
}