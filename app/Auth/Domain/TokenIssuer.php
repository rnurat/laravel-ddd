<?php

namespace App\Auth\Domain;

use App\Auth\Domain\Entities\User;

interface TokenIssuer
{
    public function issue(User $user): string;
}
