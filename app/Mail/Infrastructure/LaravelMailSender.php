<?php

namespace App\Mail\Infrastructure;

use App\Mail\Domain\Contracts\Mailable;
use App\Mail\Domain\Contracts\MailSender;
use Illuminate\Support\Facades\Mail;

class LaravelMailSender implements MailSender
{
    public function send(Mailable $mailable): void
    {
        Mail::to($mailable->to())
            ->send(
                (new \Illuminate\Mail\Mailable())
                    ->html($mailable->body())
                    ->subject($mailable->subject()),
            )
        ;
    }
}
