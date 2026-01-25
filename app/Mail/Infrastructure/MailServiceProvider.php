<?php

namespace App\Mail\Infrastructure;

use App\Mail\Domain\Contracts\MailSender;
use Illuminate\Support\ServiceProvider;

class MailServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(MailSender::class, LaravelMailSender::class);
    }
}
