<?php

namespace App\Shared\Infrastructure;

use App\Shared\Domain\Contracts\EventBus;
use Illuminate\Support\Facades\Event;

class LaravelEventBus implements EventBus
{
    public function publish(object $event): void
    {
        Event::dispatch($event);
    }
}
