<?php

use App\Auth\Infrastructure\AuthServiceProvider;
use App\Shared\Infrastructure\Providers\AppServiceProvider;

return [
    AuthServiceProvider::class,
    AppServiceProvider::class,
];
