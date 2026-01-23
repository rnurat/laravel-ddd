<?php

namespace App\Auth\Application\UseCases\SignIn;

class SignInInput
{
    public function __construct(
        public string $email,
        public string $password,
    )
    {
    }
}
