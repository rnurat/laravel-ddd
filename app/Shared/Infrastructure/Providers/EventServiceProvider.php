<?php

namespace App\Shared\Infrastructure\Providers;

use App\Auth\Application\Events\UserSignedUp;
use App\Mail\Application\Listeners\SendWelcomeMail;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;

class EventServiceProvider extends ServiceProvider
{
    protected $listen = [
        UserSignedUp::class => [
            SendWelcomeMail::class,
        ],
    ];
}
