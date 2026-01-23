<?php

namespace App\Auth\Domain;

use App\Auth\Domain\Entities\User;
use App\Shared\Domain\VO\EmailVO;
use App\Shared\Domain\VO\PasswordVO;

interface Authenticator
{
    public function attempt(EmailVO $email, PasswordVO $password): ?User;
}
