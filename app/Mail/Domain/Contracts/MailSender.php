<?php

namespace App\Mail\Domain\Contracts;

interface MailSender
{
    public function send(Mailable $mailable);
}
