<?php

namespace App\Shared\Domain\VO;

class PasswordVO extends StringVO
{
    protected static function validate(string $value): bool
    {
        $length = strlen($value);

        if ($length < 8 || $length > 64) {
            return false;
        }

        if (!preg_match('/[A-Za-z]/', $value)) {
            return false;
        }

        if (!preg_match('/\d/', $value)) {
            return false;
        }

        if (!preg_match('/^[A-Za-z\d!@#$%^&*()_+\-=\[\]{};:\'",.<>\/?]+$/', $value)) {
            return false;
        }

        return true;
    }
}
