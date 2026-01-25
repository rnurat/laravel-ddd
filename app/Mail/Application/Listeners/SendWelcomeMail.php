<?php

namespace App\Mail\Application\Listeners;

use App\Mail\Application\Mails\WelcomeMail;
use App\Mail\Domain\Contracts\MailSender;
use App\Shared\Application\Events\UserSignedUpInterface;

readonly class SendWelcomeMail
{
    public function __construct(
        private MailSender $mailSender,
    ) {}

    public function handle(UserSignedUpInterface $event): void
    {
        $this->mailSender->send(
            new WelcomeMail(
                to: $event->email()->value(),
                subject: 'Добро пожаловать',
            ),
        );
    }
}
