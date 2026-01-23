<?php

namespace App\Auth\Application\UseCases\SignIn;

class SignInOutput
{
    public function __construct(
        public string $token
    )
    {
    }
}
