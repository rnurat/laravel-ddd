<?php

namespace App\Shared\Infrastructure\Providers;

use App\Shared\Domain\Contracts\EventBus;
use App\Shared\Domain\Contracts\HasherInterface;
use App\Shared\Infrastructure\LaravelEventBus;
use App\Shared\Infrastructure\LaravelHasher;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(HasherInterface::class, LaravelHasher::class);

        $this->app->bind(EventBus::class, LaravelEventBus::class);
    }
}
