<?php

namespace App\Auth\Domain\Entities;

use App\Shared\Domain\VO\EmailVO;
use App\Shared\Domain\VO\PasswordVO;
use App\Shared\Domain\VO\StringVO;
use App\Shared\Domain\VO\UUID;

class User
{
    public function __construct(
        public UUID $id,
        public StringVO $name,
        public EmailVO $email,
        public ?PasswordVO $password
    )
    {
    }
}
