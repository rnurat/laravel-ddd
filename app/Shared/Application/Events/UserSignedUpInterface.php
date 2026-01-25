<?php

namespace App\Shared\Application\Events;

use App\Shared\Domain\VO\EmailVO;

interface UserSignedUpInterface
{
    public function email(): EmailVO;
}
