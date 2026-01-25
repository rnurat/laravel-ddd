<?php

namespace App\Auth\Application\Events;

use App\Shared\Application\Events\UserSignedUpInterface;
use App\Shared\Domain\VO\EmailVO;

class UserSignedUp implements UserSignedUpInterface
{
    public function __construct(
        public EmailVO $email,
    ) {}

    public function email(): EmailVO
    {
        return $this->email;
    }
}
