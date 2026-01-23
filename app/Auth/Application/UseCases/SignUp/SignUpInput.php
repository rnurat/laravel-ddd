<?php

namespace App\Auth\Application\UseCases\SignUp;

class SignUpInput
{
    public function __construct(
        public string $name,
        public string $email,
        public string $password,
    )
    {
    }
}
