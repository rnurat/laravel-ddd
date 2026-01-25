<?php

namespace App\Mail\Application\Mails;

use App\Mail\Domain\Contracts\Mailable;

class WelcomeMail implements Mailable
{
    public function __construct(
        public string $to,
        public string $subject,
    ) {}

    public function to(): string
    {
        return $this->to;
    }

    public function subject(): string
    {
        return $this->subject;
    }

    public function body(): string
    {
        return "<div>Добро пожаловать {$this->to}!</div>";
    }
}
