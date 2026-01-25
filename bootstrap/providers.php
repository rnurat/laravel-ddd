<?php

use App\Auth\Infrastructure\AuthServiceProvider;
use App\Mail\Infrastructure\MailServiceProvider;
use App\Shared\Infrastructure\Providers\AppServiceProvider;
use App\Shared\Infrastructure\Providers\EventServiceProvider;

return [
    AuthServiceProvider::class,
    AppServiceProvider::class,
    EventServiceProvider::class,
    MailServiceProvider::class,
];
