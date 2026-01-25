<?php

namespace App\Shared\Domain\Contracts;

interface EventBus
{
    public function publish(object $event): void;
}
